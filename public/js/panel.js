/* ==========================================================
   Panel "Jejak di Atas Langit"
   Semua data di panel dibaca (GET), ditambah (POST), diubah (PUT/PATCH)
   dan dihapus (DELETE) lewat REST API /api/... memakai token Bearer.
   ========================================================== */
(function () {
    'use strict';

    // ---------- Utilitas ----------
    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
    const meta = (name) => document.querySelector(`meta[name="${name}"]`)?.content || '';
    const API_BASE = (meta('api-base') || '/api').replace(/\/$/, '');
    const TOKEN = meta('api-token');

    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    }[c]));

    const fmtDate = (iso) => {
        if (!iso) return '—';
        const d = new Date(iso);
        return d.toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    };

    const stars = (n) => (n ? '★'.repeat(n) + '☆'.repeat(5 - n) : '—');

    // ---------- Panggil REST API ----------
    async function api(method, path, data) {
        const opts = { method, headers: { Accept: 'application/json' } };
        if (TOKEN) opts.headers.Authorization = 'Bearer ' + TOKEN;

        if (data instanceof FormData) {
            // PHP tidak membaca form-data pada PUT/PATCH -> kirim POST + _method
            if (method !== 'GET' && method !== 'POST') {
                data.append('_method', method);
                opts.method = 'POST';
            }
            opts.body = data;
        } else if (data !== undefined) {
            opts.headers['Content-Type'] = 'application/json';
            opts.body = JSON.stringify(data);
        }

        let res;
        try {
            res = await fetch(API_BASE + path, opts);
        } catch (e) {
            throw { status: 0, message: 'Tidak bisa terhubung ke server.' };
        }

        let body = null;
        try { body = await res.json(); } catch (e) { /* bukan JSON */ }

        if (!res.ok || (body && body.success === false)) {
            const err = {
                status: res.status,
                message: body?.message || `Terjadi kesalahan (${res.status}).`,
                errors: body?.errors || {},
            };
            if (res.status === 401) {
                err.message = 'Sesi login sudah habis. Silakan keluar lalu masuk lagi.';
            }
            throw err;
        }
        return body;
    }

    // ---------- Notifikasi ----------
    function toast(message, type = 'success') {
        let box = $('.toasts');
        if (!box) {
            box = document.createElement('div');
            box.className = 'toasts';
            document.body.appendChild(box);
        }
        const el = document.createElement('div');
        el.className = `toast toast--${type}`;
        el.textContent = message;
        box.appendChild(el);
        setTimeout(() => el.classList.add('toast--hide'), 3200);
        setTimeout(() => el.remove(), 3800);
    }

    // pesan yang dibawa ke halaman berikutnya (setelah simpan -> kembali ke tabel)
    function flashNext(message) {
        try { sessionStorage.setItem('panel-flash', message); } catch (e) { /* abaikan */ }
    }
    function showFlash() {
        try {
            const m = sessionStorage.getItem('panel-flash');
            if (m) { sessionStorage.removeItem('panel-flash'); toast(m); }
        } catch (e) { /* abaikan */ }
    }

    // ---------- Tabel ----------
    const rowMsg = (cols, text, cls = 'muted') => `<tr><td colspan="${cols}" class="center ${cls} table-msg">${esc(text)}</td></tr>`;
    const loadingRow = (cols) => rowMsg(cols, 'Memuat data dari API…');

    function pager(el, m, go) {
        if (!el) return;
        if (!m || m.last_page <= 1) { el.innerHTML = ''; return; }
        const cur = m.current_page, last = m.last_page;
        let html = `<button type="button" data-go="${cur - 1}" ${cur === 1 ? 'disabled' : ''}>&laquo;</button>`;
        for (let p = 1; p <= last; p++) {
            if (p === 1 || p === last || Math.abs(p - cur) <= 2) {
                html += p === cur ? `<span class="current">${p}</span>` : `<button type="button" data-go="${p}">${p}</button>`;
            } else if (Math.abs(p - cur) === 3) {
                html += '<span class="disabled">…</span>';
            }
        }
        html += `<button type="button" data-go="${cur + 1}" ${cur === last ? 'disabled' : ''}>&raquo;</button>`;
        el.innerHTML = html;
        el.onclick = (e) => {
            const b = e.target.closest('[data-go]');
            if (b && !b.disabled) go(Number(b.dataset.go));
        };
    }

    // Tombol hapus: <button data-delete="/cards/5" data-name="..." data-redirect="...">
    function bindDelete(root, onDone) {
        root.addEventListener('click', async (e) => {
            const btn = e.target.closest('[data-delete]');
            if (!btn) return;
            e.preventDefault();
            const name = btn.dataset.name ? ` "${btn.dataset.name}"` : '';
            if (!confirm(`Hapus data${name}? Tindakan ini tidak bisa dibatalkan.`)) return;
            btn.disabled = true;
            try {
                const r = await api('DELETE', btn.dataset.delete);
                if (btn.dataset.redirect) {
                    flashNext(r.message);
                    location.href = btn.dataset.redirect;
                } else {
                    toast(r.message);
                    onDone && onDone();
                }
            } catch (err) {
                toast(err.message, 'error');
                btn.disabled = false;
            }
        });
    }

    // Filter di atas tabel
    function bindFilter(root, state, load) {
        const form = $('[data-filter]', root);
        if (!form) return;
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            new FormData(form).forEach((v, k) => { state[k] = String(v).trim(); });
            state.page = 1;
            load();
        });
        $$('select', form).forEach((s) => s.addEventListener('change', () => form.requestSubmit()));
    }

    const query = (state, extra = {}) => {
        const q = new URLSearchParams();
        Object.entries({ ...state, ...extra }).forEach(([k, v]) => { if (v !== '' && v != null) q.set(k, v); });
        return q.toString();
    };

    // ---------- Form ----------
    function clearErrors(form) {
        $$('[data-error-for]', form).forEach((el) => { el.textContent = ''; });
        const alert = $('[data-form-alert]', form);
        if (alert) { alert.hidden = true; alert.textContent = ''; }
    }

    function showErrors(form, err) {
        let unplaced = [];
        Object.entries(err.errors || {}).forEach(([field, msgs]) => {
            const key = field.split('.')[0];
            const el = $(`[data-error-for="${key}"]`, form);
            if (el) el.textContent = msgs.join(' ');
            else unplaced.push(msgs.join(' '));
        });
        const alert = $('[data-form-alert]', form);
        if (alert) {
            alert.textContent = err.message + (unplaced.length ? ' ' + unplaced.join(' ') : '');
            alert.hidden = false;
            alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            toast(err.message, 'error');
        }
    }

    function fillForm(form, data) {
        Object.entries(data).forEach(([name, value]) => {
            const fields = $$(`[name="${name}"]`, form);
            fields.forEach((f) => {
                if (f.type === 'radio') f.checked = String(f.value) === String(value);
                else if (f.type === 'checkbox') f.checked = Boolean(value);
                else if (f.type !== 'file') f.value = value ?? '';
            });
        });
    }

    function busy(form, on) {
        const b = $('[data-submit]', form);
        if (!b) return;
        if (on) { b.dataset.label = b.textContent; b.textContent = 'Menyimpan…'; b.disabled = true; }
        else { b.textContent = b.dataset.label || b.textContent; b.disabled = false; }
    }

    // Isi <select data-options="..."> dari /api/options
    let optionsCache = null;
    async function loadOptions(root) {
        const selects = $$('select[data-options]', root);
        if (!selects.length) return null;
        optionsCache = optionsCache || (await api('GET', '/options')).data;
        selects.forEach((sel) => {
            const key = sel.dataset.options;
            let html = sel.dataset.empty !== undefined ? `<option value="">${esc(sel.dataset.empty)}</option>` : '';
            if (key === 'cards') {
                const groups = {};
                optionsCache.cards.forEach((c) => { (groups[c.type] = groups[c.type] || []).push(c); });
                Object.entries(groups).forEach(([type, list]) => {
                    html += `<optgroup label="${esc(type.charAt(0).toUpperCase() + type.slice(1))}">`
                        + list.map((c) => `<option value="${c.id}">${esc(c.name)}</option>`).join('')
                        + '</optgroup>';
                });
            } else {
                html += (optionsCache[key] || []).map((o) => `<option value="${esc(o.value)}">${esc(o.label)}</option>`).join('');
            }
            sel.innerHTML = html;
        });
        return optionsCache;
    }

    // ---------- Badge ----------
    const BADGE = {
        status: { berjalan: 'place', selesai: 'item', gagal: 'action', berhasil: 'item', dilewati: 'muted' },
        ending: { good: 'item', neutral: 'gold', bad: 'action' },
        category: { gunung: 'character', puzzle: 'place', misteri: 'mystery' },
    };
    const badge = (kind, value, label) => (value
        ? `<span class="badge badge--${BADGE[kind]?.[value] || 'muted'}">${esc(label || value)}</span>`
        : '<span class="muted">—</span>');

    // ==========================================================
    //  Halaman
    // ==========================================================
    const pages = {};

    // ---------- Dashboard ----------
    pages.dashboard = async (root) => {
        try {
            const { data } = await api('GET', '/dashboard');
            Object.entries(data.totals).forEach(([k, v]) => {
                const el = $(`[data-stat="${k}"]`, root);
                if (el) el.textContent = v ?? '—';
            });

            const labels = {
                sessions_by_status: { berjalan: 'Berjalan', selesai: 'Selesai', gagal: 'Gagal' },
                sessions_by_ending: { good: 'Good Ending', neutral: 'Neutral Ending', bad: 'Bad Ending' },
                missions_by_category: { gunung: 'Gunung', puzzle: 'Puzzle STEAM', misteri: 'Misteri' },
                cards_by_type: { character: 'Character', item: 'Item', place: 'Place', action: 'Action', special: 'Special', clue: 'Story/Clue' },
            };
            const colors = {
                sessions_by_status: { berjalan: 'place', selesai: 'item', gagal: 'action' },
                sessions_by_ending: { good: 'item', neutral: 'gold', bad: 'action' },
                missions_by_category: { gunung: 'character', puzzle: 'place', misteri: 'mystery' },
                cards_by_type: { character: 'character', item: 'item', place: 'place', action: 'action', special: 'special', clue: 'clue' },
            };
            $$('[data-bars]', root).forEach((box) => {
                const key = box.dataset.bars;
                const values = data[key] || {};
                const max = Math.max(1, ...Object.values(values));
                box.innerHTML = Object.entries(values).map(([k, v]) => `
                    <div class="bar">
                        <span class="bar__label">${esc(labels[key]?.[k] || k)}</span>
                        <span class="bar__track"><span class="bar__fill bar__fill--${colors[key]?.[k] || 'gold'}" style="width:${(v / max) * 100}%"></span></span>
                        <span class="bar__num">${v}</span>
                    </div>`).join('') || '<p class="muted small">Belum ada data.</p>';
            });

            const tbody = $('[data-rows]', root);
            const showUrl = (id) => `${root.dataset.showUrl}/${id}`;
            tbody.innerHTML = data.latest_sessions.length
                ? data.latest_sessions.map((s) => `
                    <tr>
                        <td><a href="${showUrl(s.id)}"><strong>${esc(s.code)}</strong></a></td>
                        <td>${esc(s.team_name || '—')}</td>
                        <td>${badge('status', s.status, s.status_label)}</td>
                        <td>${badge('ending', s.ending, s.ending_label)}</td>
                        <td>${s.current_pos}</td>
                        <td>${s.clues_collected}/3</td>
                        <td class="nowrap">${fmtDate(s.started_at)}</td>
                    </tr>`).join('')
                : rowMsg(7, 'Belum ada sesi permainan dari aplikasi mobile.');
        } catch (err) {
            $('[data-rows]', root).innerHTML = rowMsg(7, err.message, 'error');
            toast(err.message, 'error');
        }
    };

    // ---------- Kartu: tabel ----------
    pages['cards-index'] = (root) => {
        const state = { page: 1, type: '', q: '' };
        const tbody = $('[data-rows]', root);
        const editUrl = root.dataset.editUrl;
        const publicUrl = root.dataset.publicUrl;

        const load = async () => {
            tbody.innerHTML = loadingRow(7);
            try {
                const r = await api('GET', '/cards?' + query(state, { per_page: 10 }));
                $('[data-info]', root).textContent = `${r.meta.total} kartu · GET /api/cards`;
                tbody.innerHTML = r.data.length ? r.data.map((c) => `
                    <tr>
                        <td><img src="${esc(c.image_url || '')}" alt="" class="thumb" onerror="this.style.visibility='hidden'"></td>
                        <td><strong>${esc(c.name)}</strong><br><span class="muted small">${esc((c.description || '').slice(0, 70))}${(c.description || '').length > 70 ? '…' : ''}</span></td>
                        <td><span class="badge badge--${esc(c.type)}">${esc(c.type)}</span></td>
                        <td class="stars nowrap">${c.type === 'clue' ? `<span class="clue-tag">Clue ${c.clue_number ?? '?'} / 3</span>` : (c.rarity ? stars(c.rarity) : '—')}</td>
                        <td>${c.stamina_cost ?? '—'}</td>
                        <td class="nowrap">${fmtDate(c.updated_at)}</td>
                        <td class="right nowrap">
                            <a href="${publicUrl}/${c.id}" class="btn btn--ghost btn--sm" target="_blank" rel="noopener">Lihat</a>
                            <a href="${editUrl}/${c.id}/edit" class="btn btn--gold btn--sm">Edit</a>
                            <button type="button" class="btn btn--red btn--sm" data-delete="/cards/${c.id}" data-name="${esc(c.name)}">Hapus</button>
                        </td>
                    </tr>`).join('') : rowMsg(7, 'Tidak ada kartu yang cocok.');
                pager($('[data-pager]', root), r.meta, (p) => { state.page = p; load(); });
            } catch (err) {
                tbody.innerHTML = rowMsg(7, err.message, 'error');
            }
        };

        bindFilter(root, state, load);
        bindDelete(root, load);
        load();
    };

    // ---------- Kartu: form tambah / edit ----------
    pages['card-form'] = async (root) => {
        const id = root.dataset.id;
        const form = $('form', root);
        const preview = $('[data-preview]', form);
        const fileInput = $('input[name="image"]', form);

        const currentType = () => $('input[name="type"]:checked', form)?.value || 'item';
        const refreshType = () => {
            const type = currentType();
            $$('[data-show]', form).forEach((el) => { el.style.display = el.dataset.show.split(' ').includes(type) ? '' : 'none'; });
            $$('[data-label-default]', form).forEach((el) => {
                const key = 'label' + type.charAt(0).toUpperCase() + type.slice(1);
                el.textContent = el.dataset[key] || el.dataset.labelDefault;
            });
        };
        $$('input[name="type"]', form).forEach((r) => r.addEventListener('change', refreshType));
        fileInput.addEventListener('change', () => { if (fileInput.files[0]) preview.src = URL.createObjectURL(fileInput.files[0]); });

        if (id) {
            try {
                const { data } = await api('GET', `/cards/${id}`);
                fillForm(form, data);
                if (data.image_url) {
                    preview.src = data.image_url;
                    $('[data-remove-image]', form).hidden = false;
                }
            } catch (err) {
                showErrors(form, err);
                return;
            }
        }
        refreshType();
        bindDelete(root);

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors(form);
            // kosongkan field yang tidak dipakai jenis kartu ini
            $$('[data-show]', form).forEach((el) => {
                if (el.style.display === 'none') $$('input, select, textarea', el).forEach((f) => { f.value = ''; });
            });
            const fd = new FormData(form);
            const file = fd.get('image');
            if (!file || !file.size) fd.delete('image');

            busy(form, true);
            try {
                const r = id ? await api('PUT', `/cards/${id}`, fd) : await api('POST', '/cards', fd);
                flashNext(r.message);
                location.href = root.dataset.back;
            } catch (err) {
                showErrors(form, err);
                busy(form, false);
            }
        });
    };

    // ---------- Misi: tabel ----------
    pages['missions-index'] = (root) => {
        const state = { page: 1, category: '', q: '' };
        const tbody = $('[data-rows]', root);
        const editUrl = root.dataset.editUrl;

        const load = async () => {
            tbody.innerHTML = loadingRow(9);
            try {
                const r = await api('GET', '/missions?' + query(state, { per_page: 15 }));
                $('[data-info]', root).textContent = `${r.meta.total} misi · GET /api/missions`;
                tbody.innerHTML = r.data.length ? r.data.map((m) => `
                    <tr class="${m.is_active ? '' : 'row--inactive'}">
                        <td><span class="pos">${m.pos}</span></td>
                        <td><strong>${esc(m.title)}</strong><br><span class="muted small">${esc((m.description || '').slice(0, 80))}${(m.description || '').length > 80 ? '…' : ''}</span></td>
                        <td>${badge('category', m.category, m.category_label)}</td>
                        <td>${esc(m.ar_type_label || '—')}</td>
                        <td>${m.stamina_cost ?? '—'}</td>
                        <td>${m.clue_card ? `<span class="badge badge--clue" title="Story/Clue Card">🗝️ ${esc(m.clue_card.name)}</span>` : (m.gives_clue ? '<span title="Memberi clue (belum dipilih kartunya)">🗝️</span>' : '—')}</td>
                        <td>${m.card ? esc(m.card.name) : '—'}</td>
                        <td>${m.is_active ? '<span class="badge badge--item">Aktif</span>' : '<span class="badge badge--muted">Nonaktif</span>'}</td>
                        <td class="right nowrap">
                            <a href="${editUrl}/${m.id}/edit" class="btn btn--gold btn--sm">Edit</a>
                            <button type="button" class="btn btn--red btn--sm" data-delete="/missions/${m.id}" data-name="${esc(m.title)}">Hapus</button>
                        </td>
                    </tr>`).join('') : rowMsg(9, 'Tidak ada misi yang cocok.');
                pager($('[data-pager]', root), r.meta, (p) => { state.page = p; load(); });
            } catch (err) {
                tbody.innerHTML = rowMsg(9, err.message, 'error');
            }
        };

        bindFilter(root, state, load);
        bindDelete(root, load);
        load();
    };

    // ---------- Misi: form tambah / edit ----------
    pages['mission-form'] = async (root) => {
        const id = root.dataset.id;
        const form = $('form', root);

        try {
            await loadOptions(form);
            if (id) {
                const { data } = await api('GET', `/missions/${id}`);
                fillForm(form, data);
            }
        } catch (err) {
            showErrors(form, err);
            return;
        }
        bindDelete(root);

        // memilih Clue Card otomatis mencentang "Memberi Story/Clue Card"
        form.clue_card_id.addEventListener('change', () => {
            if (form.clue_card_id.value) form.gives_clue.checked = true;
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors(form);
            const num = (v) => (v === '' || v == null ? null : Number(v));
            const payload = {
                pos: num(form.pos.value),
                title: form.title.value.trim(),
                category: form.category.value,
                ar_type: form.ar_type.value || null,
                description: form.description.value.trim(),
                objective: form.objective.value.trim() || null,
                reward: form.reward.value.trim() || null,
                stamina_cost: num(form.stamina_cost.value),
                card_id: num(form.card_id.value),
                clue_card_id: num(form.clue_card_id.value),
                gives_clue: form.gives_clue.checked,
                is_active: form.is_active.checked,
            };
            busy(form, true);
            try {
                const r = id ? await api('PUT', `/missions/${id}`, payload) : await api('POST', '/missions', payload);
                flashNext(r.message);
                location.href = root.dataset.back;
            } catch (err) {
                showErrors(form, err);
                busy(form, false);
            }
        });
    };

    // ---------- Sesi: tabel ----------
    pages['sessions-index'] = (root) => {
        const isAdmin = root.dataset.admin === '1';
        const cols = isAdmin ? 11 : 10;
        const state = { page: 1, status: '', q: '' };
        const tbody = $('[data-rows]', root);
        const showUrl = root.dataset.showUrl;

        const load = async () => {
            tbody.innerHTML = loadingRow(cols);
            try {
                const r = await api('GET', '/sessions?' + query(state, { per_page: 15 }));
                $('[data-info]', root).textContent = `${r.meta.total} sesi · GET /api/sessions`;
                tbody.innerHTML = r.data.length ? r.data.map((s) => `
                    <tr>
                        <td><a href="${showUrl}/${s.id}"><strong>${esc(s.code)}</strong></a></td>
                        <td>${esc(s.team_name || '—')}</td>
                        ${isAdmin ? `<td>${esc(s.user?.name || '—')}</td>` : ''}
                        <td>${badge('status', s.status, s.status_label)}</td>
                        <td>${badge('ending', s.ending, s.ending_label)}</td>
                        <td>${s.current_pos}</td>
                        <td>${s.stamina}</td>
                        <td>${s.clues_collected}/3</td>
                        <td>${s.results_count ?? 0}</td>
                        <td class="nowrap">${fmtDate(s.started_at)}</td>
                        <td class="right nowrap">
                            <a href="${showUrl}/${s.id}" class="btn btn--ghost btn--sm">Detail</a>
                            ${isAdmin ? `<button type="button" class="btn btn--red btn--sm" data-delete="/sessions/${s.id}" data-name="${esc(s.code)}">Hapus</button>` : ''}
                        </td>
                    </tr>`).join('') : rowMsg(cols, 'Belum ada sesi permainan.');
                pager($('[data-pager]', root), r.meta, (p) => { state.page = p; load(); });
            } catch (err) {
                tbody.innerHTML = rowMsg(cols, err.message, 'error');
            }
        };

        bindFilter(root, state, load);
        bindDelete(root, load);
        load();
    };

    // ---------- Sesi: detail + hasil misi ----------
    pages['session-show'] = async (root) => {
        const id = root.dataset.id;
        const isAdmin = root.dataset.admin === '1';
        const form = $('[data-session-form]', root);
        const tbody = $('[data-rows]', root);
        const cols = isAdmin ? 8 : 7;

        const render = (s) => {
            $('[data-crumb]', root).textContent = s.code;
            $('[data-summary]', root).innerHTML = `
                <div class="session-head__main">
                    <p class="eyebrow">Sesi Permainan</p>
                    <h1>${esc(s.code)} ${s.team_name ? `<span class="muted">· ${esc(s.team_name)}</span>` : ''}</h1>
                    <p>${badge('status', s.status, s.status_label)} ${badge('ending', s.ending, s.ending_label)}</p>
                    <div class="chips">${(s.players || []).map((p) => `<span class="chip"><strong>${esc(p.name)}</strong>${p.role_label ? ` · ${esc(p.role_label)}` : ''}</span>`).join('') || '<span class="muted small">Pemain tidak dicatat</span>'}</div>
                </div>
                <dl class="facts">
                    <div><dt>Pos terakhir</dt><dd>${s.current_pos}</dd></div>
                    <div><dt>Stamina</dt><dd>${s.stamina}</dd></div>
                    <div><dt>Clue</dt><dd>${s.clues_collected}/3</dd></div>
                    <div><dt>Akun</dt><dd>${esc(s.user?.name || '—')}</dd></div>
                    <div><dt>Mulai</dt><dd>${fmtDate(s.started_at)}</dd></div>
                    <div><dt>Selesai</dt><dd>${fmtDate(s.finished_at)}</dd></div>
                </dl>
                ${(() => {
                    const found = (s.results || []).filter((r) => r.clue_found && r.mission?.clue_card)
                        .map((r) => r.mission.clue_card)
                        .sort((a, b) => (a.clue_number ?? 9) - (b.clue_number ?? 9));
                    return found.length
                        ? `<div class="session-head__notes"><strong>Clue Card terkumpul:</strong> <div class="chips">${found.map((c) => `<span class="chip clue-chip">🗝️ Clue ${c.clue_number ?? '?'} · ${esc(c.name)}</span>`).join('')}</div></div>`
                        : '';
                })()}
                ${s.notes ? `<p class="session-head__notes"><strong>Catatan:</strong> ${esc(s.notes)}</p>` : ''}`;

            const results = (s.results || []).slice().sort((a, b) => (a.mission?.pos ?? 99) - (b.mission?.pos ?? 99));
            $('[data-results-info]', root).textContent = `${results.length} misi dimainkan`;
            tbody.innerHTML = results.length ? results.map((r) => `
                <tr>
                    <td>${r.mission ? `<span class="pos">${r.mission.pos}</span>` : '—'}</td>
                    <td>${esc(r.mission?.title || '(misi sudah dihapus)')}</td>
                    <td>${badge('status', r.status, r.status_label)}</td>
                    <td>${r.score ?? '—'}</td>
                    <td class="${r.stamina_change < 0 ? 'neg' : r.stamina_change > 0 ? 'pos-num' : ''}">${r.stamina_change > 0 ? '+' : ''}${r.stamina_change}</td>
                    <td>${r.clue_found ? (r.mission?.clue_card ? `<span class="badge badge--clue">🗝️ ${esc(r.mission.clue_card.name)}</span>` : '🗝️') : '—'}</td>
                    <td class="nowrap">${fmtDate(r.created_at)}</td>
                    ${isAdmin ? `<td class="right"><button type="button" class="btn btn--red btn--sm" data-delete="/results/${r.id}" data-name="hasil misi ini">Hapus</button></td>` : ''}
                </tr>`).join('') : rowMsg(cols, 'Belum ada hasil misi yang dikirim.');

            if (form) fillForm(form, s);
        };

        const load = async () => {
            try {
                const { data } = await api('GET', `/sessions/${id}`);
                render(data);
            } catch (err) {
                $('[data-summary]', root).innerHTML = `<p class="error">${esc(err.message)}</p>`;
                tbody.innerHTML = rowMsg(cols, err.message, 'error');
            }
        };

        if (form) {
            await loadOptions(form).catch((err) => toast(err.message, 'error'));
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearErrors(form);
                const num = (v) => (v === '' ? undefined : Number(v));
                const payload = {
                    status: form.status.value,
                    ending: form.ending.value || null,
                    current_pos: num(form.current_pos.value),
                    stamina: num(form.stamina.value),
                    clues_collected: num(form.clues_collected.value),
                    notes: form.notes.value.trim() || null,
                };
                busy(form, true);
                try {
                    const r = await api('PATCH', `/sessions/${id}`, payload);
                    toast(r.message);
                    render(r.data);
                } catch (err) {
                    showErrors(form, err);
                }
                busy(form, false);
            });
        }

        bindDelete(root, load);
        await load();
    };

    // ---------- Jalankan halaman yang sesuai ----------
    document.addEventListener('DOMContentLoaded', () => {
        showFlash();
        $$('[data-page]').forEach((root) => {
            const fn = pages[root.dataset.page];
            if (!fn) return;
            if (!TOKEN) {
                toast('Token API tidak ditemukan. Silakan keluar lalu masuk lagi.', 'error');
                return;
            }
            fn(root);
        });
    });
})();
