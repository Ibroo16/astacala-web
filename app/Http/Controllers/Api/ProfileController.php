<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\GameSessionResource;
use App\Models\GameSession;
use App\Models\User;
use App\Support\PlayerProfile;
use Illuminate\Http\Request;

/**
 * GET /api/profile            — profil pemain yang sedang login
 * GET /api/users/{user}/profile — profil pemain lain (khusus admin)
 */
class ProfileController extends Controller
{
    use ApiResponse;

    public function me(Request $request)
    {
        return $this->ok($this->build($request->user()), 'Profil pemain.');
    }

    public function show(User $user)
    {
        return $this->ok($this->build($user), 'Profil pemain.');
    }

    private function build(User $user): array
    {
        $recent = GameSession::where('user_id', $user->id)
            ->with('user')->withCount('results')
            ->latest('started_at')->latest('id')->take(10)->get();

        return [
            'user' => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'is_admin'   => (bool) $user->is_admin,
                'role_label' => $user->role_label,
                'joined_at'  => $user->created_at?->toIso8601String(),
            ],
            ...PlayerProfile::for($user),
            'recent_sessions' => GameSessionResource::collection($recent)->resolve(),
        ];
    }
}
