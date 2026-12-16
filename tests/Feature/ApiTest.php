<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\GameSession;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    /** Setiap request memakai token di header-nya sendiri (jangan pakai user dari request sebelumnya) */
    public function call($method, $uri, $parameters = [], $cookies = [], $files = [], $server = [], $content = null)
    {
        $this->app['auth']->forgetGuards();

        return parent::call($method, $uri, $parameters, $cookies, $files, $server, $content);
    }

    private function token(string $email): string
    {
        return $this->postJson('/api/login', ['email' => $email, 'password' => 'password'])
            ->assertOk()->json('data.token');
    }

    private function admin(): array
    {
        return ['Authorization' => 'Bearer ' . $this->token('admin@astacala.test')];
    }

    private function player(): array
    {
        return ['Authorization' => 'Bearer ' . $this->token('pemain@astacala.test')];
    }

    public function test_login_returns_uniform_json_and_token(): void
    {
        $this->postJson('/api/login', ['email' => 'admin@astacala.test', 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['success', 'message', 'data' => ['user' => ['id', 'is_admin', 'role'], 'token', 'token_type']])
            ->assertJson(['success' => true, 'data' => ['user' => ['is_admin' => true]]]);
    }

    public function test_wrong_login_gives_422(): void
    {
        $this->postJson('/api/login', ['email' => 'admin@astacala.test', 'password' => 'salah'])
            ->assertStatus(422)
            ->assertJson(['success' => false])
            ->assertJsonStructure(['errors' => ['email']]);
    }

    public function test_register_creates_player_201(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Fandi', 'email' => 'fandi@example.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertCreated()->assertJson(['success' => true, 'data' => ['user' => ['is_admin' => false, 'role' => 'pemain']]]);
    }

    public function test_without_token_gives_401(): void
    {
        $this->getJson('/api/me')->assertStatus(401)->assertJson(['success' => false]);
        $this->getJson('/api/sessions')->assertStatus(401);
    }

    public function test_not_found_gives_404(): void
    {
        $this->getJson('/api/cards/99999')->assertStatus(404)
            ->assertJson(['success' => false, 'message' => 'Data tidak ditemukan.']);
        $this->getJson('/api/missions/99999')->assertStatus(404);
    }

    public function test_public_lists_are_paginated(): void
    {
        $this->getJson('/api/cards?type=item&per_page=2')->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.total', 5)
            ->assertJsonPath('data.0.type', 'item');
        $this->getJson('/api/missions?category=misteri')->assertOk()
            ->assertJsonPath('meta.total', 2);
        $this->getJson('/api/options')->assertOk()->assertJsonStructure(['data' => ['card_types', 'ar_types', 'endings', 'player_roles']]);
    }

    public function test_admin_mission_crud(): void
    {
        $h = $this->admin();
        $id = $this->postJson('/api/missions', [
            'pos' => 10, 'title' => 'Misi Uji', 'category' => 'puzzle', 'ar_type' => 'dunia_360',
            'description' => 'Tes', 'stamina_cost' => 2, 'gives_clue' => true,
        ], $h)->assertCreated()->assertJsonPath('data.ar_type_label', 'Dunia 360°')->json('data.id');

        $this->patchJson("/api/missions/$id", ['title' => 'Misi Uji 2'], $h)->assertOk()
            ->assertJsonPath('data.title', 'Misi Uji 2')->assertJsonPath('data.category', 'puzzle');
        $this->putJson("/api/missions/$id", ['title' => 'Kurang field'], $h)->assertStatus(422);
        $this->deleteJson("/api/missions/$id", [], $h)->assertOk()->assertJson(['success' => true, 'data' => null]);
        $this->assertDatabaseMissing('missions', ['id' => $id]);
    }

    public function test_player_cannot_change_master_data_403(): void
    {
        $h = $this->player();
        $mission = Mission::first();
        $this->deleteJson("/api/missions/{$mission->id}", [], $h)->assertStatus(403)
            ->assertJson(['success' => false, 'message' => 'Hanya admin yang boleh melakukan ini.']);
        $this->postJson('/api/cards', ['type' => 'item', 'name' => 'X', 'description' => 'Y'], $h)->assertStatus(403);
    }

    public function test_admin_card_crud_with_image(): void
    {
        $h = $this->admin();
        $id = $this->post('/api/cards', [
            'type' => 'item', 'name' => 'Headlamp', 'description' => 'Senter kepala', 'rarity' => 3,
            'image' => UploadedFile::fake()->image('h.jpg', 200, 300),
        ], $h + ['Accept' => 'application/json'])->assertCreated()->json('data.id');

        $card = Card::find($id);
        $this->assertFileExists(public_path($card->image));

        // update dengan file lewat POST + _method=PATCH
        $this->post("/api/cards/$id", ['_method' => 'PATCH', 'rarity' => 5,
            'image' => UploadedFile::fake()->image('h2.png', 200, 300)], $h + ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('data.rarity', 5)->assertJsonPath('data.name', 'Headlamp');
        $old = $card->image;
        $this->assertFileDoesNotExist(public_path($old));

        $newImage = Card::find($id)->image;
        $this->deleteJson("/api/cards/$id", [], $h)->assertOk();
        $this->assertFileDoesNotExist(public_path($newImage));
    }

    public function test_mobile_session_flow(): void
    {
        $h = $this->player();
        $sid = $this->postJson('/api/sessions', [
            'team_name' => 'Regu Uji',
            'players' => [['name' => 'A', 'role' => 'pathfinder'], ['name' => 'B', 'role' => 'chronicler']],
        ], $h)->assertCreated()->assertJsonPath('data.status', 'berjalan')->json('data.id');

        $code = GameSession::find($sid)->code;
        $this->assertMatchesRegularExpression('/^SES-[A-Z0-9]{6}$/', $code);

        $mission = Mission::where('gives_clue', true)->first();
        $this->postJson("/api/sessions/$sid/results", [
            'mission_id' => $mission->id, 'status' => 'berhasil', 'score' => 90, 'stamina_change' => -1, 'clue_found' => true,
        ], $h)->assertCreated()->assertJsonPath('data.mission.title', $mission->title);

        $this->patchJson("/api/sessions/$sid", ['status' => 'selesai', 'ending' => 'neutral', 'clues_collected' => 1, 'current_pos' => 9], $h)
            ->assertOk()->assertJsonPath('data.ending_label', 'Neutral Ending')
            ->assertJsonPath('data.results_count', 1);
        $this->assertNotNull(GameSession::find($sid)->finished_at);

        $this->postJson("/api/sessions/$sid/results", ['status' => 'menang'], $h)->assertStatus(422);

        // pemain hanya melihat sesinya sendiri; tidak boleh hapus
        $this->getJson('/api/sessions', $h)->assertOk()->assertJsonPath('meta.total', 4);
        $this->deleteJson("/api/sessions/$sid", [], $h)->assertStatus(403);

        // pemain lain tidak boleh melihat sesi ini
        $this->postJson('/api/register', ['name' => 'Lain', 'email' => 'lain@example.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123']);
        $other = ['Authorization' => 'Bearer ' . $this->token2('lain@example.com')];
        $this->getJson("/api/sessions/$sid", $other)->assertStatus(403);
        $this->getJson('/api/sessions', $other)->assertJsonPath('meta.total', 0);

        // admin melihat semua & boleh hapus
        $a = $this->admin();
        $this->getJson('/api/sessions?status=selesai', $a)->assertOk()->assertJsonPath('meta.total', 2);
        $this->deleteJson("/api/sessions/$sid", [], $a)->assertOk();
        $this->assertDatabaseMissing('mission_results', ['game_session_id' => $sid]);
    }

    private function token2(string $email): string
    {
        return $this->postJson('/api/login', ['email' => $email, 'password' => 'rahasia123'])->json('data.token');
    }

    public function test_dashboard_counts(): void
    {
        $this->getJson('/api/dashboard', $this->admin())->assertOk()
            ->assertJsonPath('data.totals.missions', 9)
            ->assertJsonPath('data.totals.cards', 26)
            ->assertJsonPath('data.cards_by_type.special', 5)
            ->assertJsonPath('data.cards_by_type.clue', 3)
            ->assertJsonPath('data.totals.sessions', 3)
            ->assertJsonPath('data.cards_by_type.item', 5)
            ->assertJsonPath('data.sessions_by_ending.good', 1)
            ->assertJsonCount(3, 'data.latest_sessions');
        $this->getJson('/api/dashboard', $this->player())->assertOk()->assertJsonPath('data.totals.users', null);
    }

    public function test_dashboard_has_chart_data(): void
    {
        $r = $this->getJson('/api/dashboard?days=7', $this->admin())->assertOk()
            ->assertJsonCount(7, 'data.sessions_per_day')
            ->assertJsonStructure(['data' => [
                'sessions_per_day' => [['date', 'label', 'berjalan', 'selesai', 'gagal', 'total']],
                'hardest_missions',
            ]]);
        $this->assertSame(now()->toDateString(), $r->json('data.sessions_per_day.6.date'));

        foreach ($r->json('data.hardest_missions') as $m) {
            $this->assertArrayHasKey('fail_rate', $m);
            $this->assertLessThanOrEqual($m['attempts'], $m['fails']);
        }
    }

    public function test_player_profile_has_stats_and_badges(): void
    {
        $r = $this->getJson('/api/profile', $this->player())->assertOk()
            ->assertJsonStructure(['data' => [
                'user' => ['id', 'name', 'email', 'is_admin', 'role_label', 'joined_at'],
                'stats' => ['sessions_total', 'summits', 'clues_total', 'success_rate', 'fastest_minutes'],
                'badges' => [['key', 'name', 'description', 'icon', 'progress', 'target', 'earned']],
                'rank' => ['title', 'earned', 'total'],
                'recent_sessions',
            ]])
            ->assertJsonCount(9, 'data.badges');

        $player = User::where('email', 'pemain@astacala.test')->first();
        $this->assertSame($player->gameSessions()->count(), $r->json('data.stats.sessions_total'));
        $first = collect($r->json('data.badges'))->firstWhere('key', 'langkah-pertama');
        $this->assertSame($r->json('data.stats.sessions_total') >= 1, $first['earned']);
    }

    public function test_badges_are_earned_from_game_results(): void
    {
        $user = User::factory()->create();
        $h = ['Authorization' => 'Bearer ' . $user->createToken('t')->plainTextToken];

        $this->getJson('/api/profile', $h)->assertOk()
            ->assertJsonPath('data.stats.sessions_total', 0)
            ->assertJsonPath('data.rank.earned', 0)
            ->assertJsonPath('data.rank.title', 'Pendaki Pemula');

        GameSession::create(['user_id' => $user->id, 'team_name' => 'A', 'status' => 'gagal', 'ending' => 'bad',
            'stamina' => 0, 'clues_collected' => 1, 'started_at' => now()->subHours(3), 'finished_at' => now()->subHours(2)]);
        GameSession::create(['user_id' => $user->id, 'team_name' => 'B', 'status' => 'selesai', 'ending' => 'good',
            'stamina' => 9, 'clues_collected' => 3, 'started_at' => now()->subMinutes(25), 'finished_at' => now()]);

        $badges = collect($this->getJson('/api/profile', $h)->assertOk()
            ->assertJsonPath('data.stats.good_endings', 1)
            ->assertJsonPath('data.stats.fastest_minutes', 25)
            ->json('data.badges'))->pluck('earned', 'key');

        foreach (['langkah-pertama', 'penakluk-puncak', 'pengungkap-misteri', 'pengumpul-clue', 'stamina-baja', 'pendaki-kilat', 'pantang-menyerah'] as $k) {
            $this->assertTrue($badges[$k], "badge $k");
        }
        $this->assertFalse($badges['ahli-misi']);
        $this->assertFalse($badges['pendaki-setia']);
    }

    public function test_only_admin_sees_other_profiles(): void
    {
        $player = User::where('email', 'pemain@astacala.test')->first();
        $this->getJson("/api/users/{$player->id}/profile", $this->admin())->assertOk()
            ->assertJsonPath('data.user.email', 'pemain@astacala.test');
        $this->getJson("/api/users/{$player->id}/profile", $this->player())->assertStatus(403);
    }

    public function test_profile_page_requires_login(): void
    {
        $this->get('/profil')->assertRedirect('/login');
        $this->post('/login', ['email' => 'pemain@astacala.test', 'password' => 'password'])->assertRedirect();
        $this->get('/profil')->assertOk()->assertSee('Badge Pencapaian')->assertSee('Profil Saya');
    }

    public function test_public_map_and_guide_pages(): void
    {
        $this->get('/peta')->assertOk()->assertSee('Peta Jalur Pendakian')->assertSee('js/trailmap.js', false);
        $this->get('/cara-bermain')->assertOk()
            ->assertSee('Cara Bermain')
            ->assertSee('downloads/Buku_Panduan_Jejak_di_Atas_Langit.pdf', false);
    }

    public function test_apk_link_comes_from_config(): void
    {
        config(['jejak.apk_url' => 'https://example.test/JejakDiAtasLangit.apk']);
        $this->get('/cara-bermain')->assertOk()->assertSee('https://example.test/JejakDiAtasLangit.apk', false);
    }

    public function test_pages_have_favicon_and_share_preview(): void
    {
        $html = $this->get('/cara-bermain')->assertOk()->getContent();
        $this->assertStringContainsString('rel="icon"', $html);
        $this->assertStringContainsString('rel="manifest"', $html);
        $this->assertStringContainsString('property="og:image" content="' . asset('images/og-image.jpg') . '"', $html);
        $this->assertStringContainsString('<meta property="og:title" content="Cara Bermain · Jejak di Atas Langit">', $html);
        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertFileExists(public_path('images/og-image.jpg'));
        $manifest = json_decode(file_get_contents(public_path('site.webmanifest')), true);
        $this->assertSame('Jejak di Atas Langit', $manifest['name']);
    }

    public function test_swagger_docs_page_and_spec(): void
    {
        $this->get('/api/docs')->assertOk()
            ->assertSee('vendor/swagger-ui/swagger-ui-bundle.js', false)
            ->assertSee('docs/openapi.yaml', false);
        $this->assertFileExists(public_path('vendor/swagger-ui/swagger-ui-bundle.js'));
        $this->getJson('/api')->assertOk()->assertJsonPath('data.documentation', url('/api/docs'));
    }

    /** Setiap endpoint di routes/api.php wajib ada di dokumentasi OpenAPI */
    public function test_every_api_route_is_documented(): void
    {
        $spec = file_get_contents(public_path('docs/openapi.yaml'));
        preg_match_all('/^  (\/[^:\s]*):\s*$/m', $spec, $m);
        $documented = array_map(fn ($p) => preg_replace('/\{[^}]+\}/', '{}', $p), $m[1]);

        $missing = [];
        foreach (app('router')->getRoutes() as $route) {
            $uri = $route->uri();
            if (! str_starts_with($uri, 'api') || $uri === 'api/docs' || str_starts_with($uri, 'api/sanctum')) {
                continue;
            }
            $path = '/' . ltrim(preg_replace('#^api(/v1)?#', '', $uri), '/');
            $path = preg_replace('/\{[^}]+\}/', '{}', $path);
            if (! in_array($path, $documented, true)) {
                $missing[] = $path;
            }
        }
        $this->assertSame([], array_values(array_unique($missing)), 'Endpoint belum didokumentasikan di public/docs/openapi.yaml');
    }

    public function test_command_palette_data_is_on_every_page(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('id="palette-data"', $html);
        $this->assertStringContainsString('data-cmdk-open', $html);
        preg_match('/<script type="application\/json" id="palette-data">(.*?)<\/script>/s', $html, $m);
        $data = json_decode($m[1], true);
        $this->assertSame(url('/api'), $data['api']);
        $titles = array_column($data['pages'], 'title');
        $this->assertContains('Peta Jalur', $titles);
        $this->assertContains('Masuk', $titles);
        $this->assertNotContains('Kelola Misi', $titles);
    }

    public function test_themed_error_pages_for_web_and_json_for_api(): void
    {
        $this->get('/jalur-yang-tidak-ada')->assertStatus(404)
            ->assertSee('Kamu tersesat di hutan berkabut')->assertSee('Kembali ke Perkemahan');
        $this->getJson('/api/jalur-yang-tidak-ada')->assertStatus(404)->assertJson(['success' => false]);

        // pemain membuka halaman admin -> 403 bertema
        $this->post('/login', ['email' => 'pemain@astacala.test', 'password' => 'password']);
        $this->get('/panel/activity')->assertStatus(403)->assertSee('Jalur ini tertutup untuk umum');
    }

    public function test_security_headers_on_pages_and_api(): void
    {
        foreach (['/', '/api'] as $url) {
            $r = $this->get($url)->assertOk();
            $r->assertHeader('X-Content-Type-Options', 'nosniff');
            $r->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $r->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $this->assertStringContainsString("frame-ancestors 'self'", $r->headers->get('Content-Security-Policy'));
            $this->assertStringContainsString("object-src 'none'", $r->headers->get('Content-Security-Policy'));
        }
    }

    public function test_health_check(): void
    {
        $this->getJson('/api/health')->assertOk()
            ->assertJsonPath('data.status', 'ok')
            ->assertJsonPath('data.checks.database.ok', true)
            ->assertJsonPath('data.app.api', 'v1')
            ->assertHeader('Cache-Control', 'no-store, private');
        $this->get('/up')->assertOk();
    }

    public function test_api_v1_is_an_alias_of_api(): void
    {
        $this->getJson('/api/v1/cards?per_page=5')->assertOk()->assertJsonPath('meta.per_page', 5);
        $this->getJson('/api/v1/missions/999999')->assertStatus(404)->assertJson(['success' => false]);
        $this->getJson('/api/v1/me')->assertStatus(401);
        $token = $this->postJson('/api/v1/login', ['email' => 'pemain@astacala.test', 'password' => 'password'])->assertOk()->json('data.token');
        $this->getJson('/api/v1/me', ['Authorization' => "Bearer $token"])->assertOk()->assertJsonPath('data.email', 'pemain@astacala.test');
    }

    public function test_session_detail_supports_etag_for_live_updates(): void
    {
        $h = $this->player();
        $id = $this->postJson('/api/sessions', ['team_name' => 'Regu Live'], $h)->assertCreated()->json('data.id');

        $first = $this->getJson("/api/sessions/$id", $h)->assertOk();
        $etag = $first->headers->get('ETag');
        $this->assertNotEmpty($etag);

        // belum berubah -> 304 tanpa isi
        $this->getJson("/api/sessions/$id", $h + ['If-None-Match' => $etag])->assertStatus(304);

        // ada hasil misi baru dari mobile -> ETag berubah -> 200
        $this->postJson("/api/sessions/$id/results", ['status' => 'berhasil', 'mission_id' => Mission::first()->id], $h)->assertCreated();
        $this->getJson("/api/sessions/$id", $h + ['If-None-Match' => $etag])->assertOk()->assertJsonCount(1, 'data.results');
    }

    public function test_activity_log_records_admin_changes(): void
    {
        $admin = $this->admin();
        $mission = Mission::first();
        $old = $mission->title;

        $this->patchJson("/api/missions/{$mission->id}", ['title' => 'Judul Baru Uji'], $admin)->assertOk();
        $this->deleteJson('/api/cards/' . Card::first()->id, [], $admin)->assertOk();

        $r = $this->getJson('/api/activity?subject=Mission', $admin)->assertOk();
        $log = collect($r->json('data'))->firstWhere('action', 'updated');
        $this->assertNotNull($log);
        $this->assertSame('Judul Baru Uji', $log['subject_name']);
        $this->assertSame(['old' => $old, 'new' => 'Judul Baru Uji'], $log['changes']['title']);
        $this->assertSame('admin@astacala.test', User::find($log['user']['id'])->email);

        $this->getJson('/api/activity?action=deleted', $admin)->assertOk()->assertJsonPath('data.0.subject_type', 'Card');
        $this->getJson('/api/activity?action=login', $admin)->assertOk()->assertJsonPath('data.0.action', 'login');

        // pemain tidak boleh melihat log
        $this->getJson('/api/activity', $this->player())->assertStatus(403);
    }

    public function test_routine_mobile_updates_are_not_logged(): void
    {
        $h = $this->player();
        $id = $this->postJson('/api/sessions', ['team_name' => 'Regu Sunyi'], $h)->json('data.id');
        $this->patchJson("/api/sessions/$id", ['stamina' => 7], $h)->assertOk();

        $this->assertSame(1, \App\Models\ActivityLog::where('subject_type', 'GameSession')->where('subject_id', $id)->count()); // hanya "created"
        $this->assertSame(0, \App\Models\ActivityLog::where('subject_type', 'GameSession')->where('action', 'updated')->count());
    }

    public function test_logout_revokes_token(): void
    {
        $t = $this->token('pemain@astacala.test');
        $this->postJson('/api/logout', [], ['Authorization' => "Bearer $t"])->assertOk();
        $this->getJson('/api/me', ['Authorization' => "Bearer $t"])->assertStatus(401);
    }

    public function test_seeding_again_keeps_changed_admin_password(): void
    {
        User::where('email', 'admin@astacala.test')->update(['password' => bcrypt('baru12345')]);
        Card::where('name', 'Push Up')->update(['effect' => 'Diedit admin']);
        Mission::where('pos', 1)->update(['reward' => 'Diedit admin']);
        $this->seed();
        $this->assertSame('Diedit admin', Card::where('name', 'Push Up')->value('effect'));
        $this->assertSame('Diedit admin', Mission::where('pos', 1)->value('reward'));
        $this->assertSame(26, Card::count());
        $this->postJson('/api/login', ['email' => 'admin@astacala.test', 'password' => 'baru12345'])->assertOk();
        $this->assertSame(3, GameSession::count());
    }

    public function test_clue_cards_are_listed_and_linked_to_missions(): void
    {
        $this->getJson('/api/cards?type=clue')->assertOk()
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('data.0.clue_number', 1)
            ->assertJsonPath('data.0.type_label', 'Story/Clue Card');

        $m = Mission::where('title', 'Film yang Tertinggal')->first();
        $this->getJson("/api/missions/{$m->id}")->assertOk()
            ->assertJsonPath('data.gives_clue', true)
            ->assertJsonPath('data.clue_card.name', 'Rol Film Tua')
            ->assertJsonPath('data.clue_card.clue_number', 1);

        $this->getJson('/api/options')->assertOk()->assertJsonCount(3, 'data.clue_cards');
    }

    public function test_admin_manages_clue_cards_and_mission_link(): void
    {
        $h = $this->admin();
        $clueId = $this->postJson('/api/cards', [
            'type' => 'clue', 'name' => 'Peta Robek', 'description' => 'Potongan peta lama.', 'clue_number' => 2,
        ], $h)->assertCreated()->assertJsonPath('data.clue_number', 2)->json('data.id');

        // clue_number di luar 1-3 ditolak
        $this->postJson('/api/cards', ['type' => 'clue', 'name' => 'X', 'description' => 'Y', 'clue_number' => 5], $h)
            ->assertStatus(422)->assertJsonStructure(['errors' => ['clue_number']]);

        // kartu bukan clue: clue_number diabaikan
        $this->postJson('/api/cards', ['type' => 'item', 'name' => 'Senter', 'description' => 'Y', 'clue_number' => 1], $h)
            ->assertCreated()->assertJsonPath('data.clue_number', null);

        // misi hanya boleh menautkan kartu berjenis clue
        $item = Card::where('type', 'item')->first();
        $this->postJson('/api/missions', ['pos' => 11, 'title' => 'Uji', 'category' => 'misteri', 'description' => 'D',
            'clue_card_id' => $item->id], $h)->assertStatus(422)->assertJsonStructure(['errors' => ['clue_card_id']]);

        $mid = $this->postJson('/api/missions', ['pos' => 11, 'title' => 'Uji', 'category' => 'misteri', 'description' => 'D',
            'clue_card_id' => $clueId], $h)->assertCreated()
            ->assertJsonPath('data.gives_clue', true)
            ->assertJsonPath('data.clue_card.name', 'Peta Robek')->json('data.id');

        // hapus clue card -> misi tetap ada, tautannya kosong
        $this->deleteJson("/api/cards/$clueId", [], $h)->assertOk();
        $this->getJson("/api/missions/$mid")->assertOk()->assertJsonPath('data.clue_card_id', null);
    }

    public function test_session_detail_shows_collected_clue_card(): void
    {
        $h = $this->player();
        $sid = $this->postJson('/api/sessions', ['team_name' => 'Regu Clue'], $h)->json('data.id');
        $m = Mission::where('title', 'Kode di Batu Tua')->first();
        $this->postJson("/api/sessions/$sid/results", ['mission_id' => $m->id, 'status' => 'berhasil', 'clue_found' => true], $h)
            ->assertCreated()->assertJsonPath('data.mission.clue_card.name', 'Simbol di Batu');
        $this->getJson("/api/sessions/$sid", $h)->assertOk()
            ->assertJsonPath('data.results.0.mission.clue_card.clue_number', 2);
    }

    public function test_special_cards_are_listed(): void
    {
        $this->getJson('/api/cards?type=special')->assertOk()
            ->assertJsonPath('meta.total', 5)
            ->assertJsonPath('data.0.type_label', 'Special Card');
        $this->getJson('/api/options')->assertOk()->assertJsonFragment(['value' => 'special', 'label' => 'Special Card']);

        $id = $this->postJson('/api/cards', ['type' => 'special', 'name' => 'Angin Baik', 'description' => 'D',
            'effect' => 'Maju 1 langkah.'], $this->admin())->assertCreated()->json('data.id');
        $this->getJson("/api/cards/$id")->assertJsonPath('data.type', 'special');
    }

    public function test_api_root_lists_endpoints(): void
    {
        $this->getJson('/api')->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'online')
            ->assertJsonFragment(['path' => '/api/missions']);
    }
}
