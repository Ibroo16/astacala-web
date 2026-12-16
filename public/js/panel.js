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
    // kerangka (skeleton) baris tabel selama data API dimuat
    const loadingRow = (cols, rows = 5) => Array.from({ length: rows }, (_, r) => `<tr class="sk-row" aria-hidden="true">${
        Array.from({ length: cols }, (_, c) => `<td><span class="sk sk--line" style="width:${[70, 85, 55, 65, 45, 80][(r + c) % 6]}%"></span></td>`).join('')}</tr>`).join('');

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
    //  Grafik SVG (tanpa library tambahan)
    // ==========================================================
    const COLORS = { selesai: '#3f8f5e', gagal: '#c0392b', berjalan: '#2e4fb3', good: '#3f8f5e', neutral: '#c48f32', bad: '#c0392b' };

    function chartDays(box, days) {
        if (!box) return;
        const W = 640, H = 240, L = 34, R = 8, T = 12, B = 34;
        const max = Math.max(1, ...days.map((d) => d.total));
        const step = Math.max(1, Math.ceil(max / 4));
        const top = step * Math.ceil(max / step);
        const cw = (W - L - R) / days.length;
        const bw = Math.min(26, cw * 0.62);
        const y = (v) => T + (H - T - B) * (1 - v / top);
        let g = '';
        for (let v = 0; v <= top; v += step) {
            g += `<line x1="${L}" x2="${W - R}" y1="${y(v)}" y2="${y(v)}" class="chart__grid"/>`
               + `<text x="${L - 8}" y="${y(v) + 4}" class="chart__axis" text-anchor="end">${v}</text>`;
        }
        let bars = '';
        days.forEach((d, i) => {
            const x = L + i * cw + (cw - bw) / 2;
            let acc = 0;
            ['selesai', 'gagal', 'berjalan'].forEach((k) => {
                if (!d[k]) return;
                const y1 = y(acc + d[k]), y0 = y(acc);
                bars += `<rect x="${x}" y="${y1}" width="${bw}" height="${Math.max(0, y0 - y1)}" rx="3" fill="${COLORS[k]}"><title>${esc(d.label)} · ${k}: ${d[k]}</title></rect>`;
                acc += d[k];
            });
            if (d.total) bars += `<text x="${x + bw / 2}" y="${y(d.total) - 5}" class="chart__val" text-anchor="middle">${d.total}</text>`;
            if (i % 2 === (days.length - 1) % 2) bars += `<text x="${x + bw / 2}" y="${H - 12}" class="chart__axis" text-anchor="middle">${esc(d.label)}</text>`;
        });
        const sum = days.reduce((a, d) => a + d.total, 0);
        box.innerHTML = `<svg viewBox="0 0 ${W} ${H}" class="chart__svg" role="img" aria-label="Jumlah sesi per hari, total ${sum}">${g}${bars}</svg>`;
    }

    function chartDonut(box, values, labels) {
        if (!box) return;
        const entries = Object.entries(values);
        const total = entries.reduce((a, [, v]) => a + v, 0);
        const R = 70, r = 44, C = 90;
        let arcs = '', a0 = -Math.PI / 2;
        if (!total) {
            arcs = `<circle cx="${C}" cy="${C}" r="${(R + r) / 2}" fill="none" stroke="rgba(143,100,32,.18)" stroke-width="${R - r}"/>`;
        }
        entries.forEach(([k, v]) => {
            if (!v) return;
            const a1 = a0 + (v / total) * Math.PI * 2 - (v === total ? 0.0001 : 0);
            const large = a1 - a0 > Math.PI ? 1 : 0;
            const p = (ang, rad) => `${C + rad * Math.cos(ang)} ${C + rad * Math.sin(ang)}`;
            arcs += `<path d="M ${p(a0, R)} A ${R} ${R} 0 ${large} 1 ${p(a1, R)} L ${p(a1, r)} A ${r} ${r} 0 ${large} 0 ${p(a0, r)} Z" fill="${COLORS[k] || '#c48f32'}"><title>${esc(labels[k] || k)}: ${v}</title></path>`;
            a0 = a1;
        });
        const legend = entries.map(([k, v]) => `
            <li><i class="dot" style="background:${COLORS[k] || '#c48f32'}"></i>
                <span>${esc(labels[k] || k)}</span>
                <strong>${v}</strong><span class="muted small">${total ? Math.round(v / total * 100) : 0}%</span></li>`).join('');
        box.innerHTML = `
            <svg viewBox="0 0 180 180" class="donut__svg" role="img" aria-label="Sebaran ending">${arcs}
                <text x="${C}" y="${C - 2}" text-anchor="middle" class="donut__num">${total}</text>
                <text x="${C}" y="${C + 18}" text-anchor="middle" class="donut__label">sesi berakhir</text>
            </svg>
            <ul class="donut__legend">${legend}</ul>`;
    }

    function chartHardest(box, rows) {
        if (!box) return;
        if (!rows.length) { box.innerHTML = '<p class="muted small">Belum ada hasil misi yang dikirim dari aplikasi.</p>'; return; }
        box.innerHTML = rows.map((m) => `
            <div class="hbar">
                <span class="hbar__label"><span class="hbar__pos">Pos ${m.pos}</span> ${esc(m.title)}</span>
                <span class="hbar__track">
                    <span class="hbar__fill" style="width:${m.fail_rate}%"></span>
                </span>
                <span class="hbar__num">${m.fail_rate}%</span>
                <span class="hbar__meta muted small">${m.fails} gagal dari ${m.attempts} percobaan</span>
            </div>`).join('');
    }


    // ==========================================================
    //  Pantau langsung (live) — polling ringan dengan ETag
    //  Server menjawab 304 Not Modified kalau data belum berubah,
    //  jadi permintaan berulang hampir tidak memakan data.
    // ==========================================================
    function livePoll({ path, interval = 4000, onData, active = () => true }) {
        let etag = null, lastPath = null, timer = null, fails = 0, lastOk = Date.now(), stopped = false;
        const schedule = (ms) => { clearTimeout(timer); if (!stopped) timer = setTimeout(tick, ms ?? interval * Math.min(4, 1 + fails)); };
        async function tick() {
            if (document.hidden || !active()) return schedule();
            const p = path();
            if (p !== lastPath) { etag = null; lastPath = p; }
            try {
                const headers = { Accept: 'application/json', Authorization: 'Bearer ' + TOKEN };
                if (etag) headers['If-None-Match'] = etag;
                const res = await fetch(API_BASE + p, { headers, cache: 'no-store' });
                if (res.status === 304) { fails = 0; lastOk = Date.now(); }
                else if (res.ok) { etag = res.headers.get('ETag'); fails = 0; lastOk = Date.now(); onData(await res.json()); }
                else fails++;
            } catch (e) { fails++; }
            schedule();
        }
        document.addEventListener('visibilitychange', () => { if (!document.hidden && !stopped) schedule(150); });
        schedule();
        return { lastOk: () => lastOk, failing: () => fails > 1, stop: () => { stopped = true; clearTimeout(timer); }, now: () => schedule(0) };
    }

    // label "diperbarui x detik lalu" pada badge LIVE
    function liveClock(root, poller) {
        setInterval(() => {
            const el = $('[data-live-ago]', root);
            if (!el) return;
            const sec = Math.round((Date.now() - poller.lastOk()) / 1000);
            el.textContent = poller.failing() ? 'menyambung ulang…' : sec < 3 ? 'baru saja' : `${sec} dtk lalu`;
            el.closest('.live')?.classList.toggle('live--off', poller.failing());
        }, 1000);
    }
    const liveBadge = () => '<span class="live" title="Data diperbarui otomatis"><i></i>LIVE · <span data-live-ago>baru saja</span></span>';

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

            chartDays($('[data-chart="days"]', root), data.sessions_per_day || []);
            chartDonut($('[data-chart="endings"]', root), data.sessions_by_ending || {}, labels.sessions_by_ending);
            chartHardest($('[data-chart="hardest"]', root), data.hardest_missions || []);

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


    // ---------- Profil pemain ----------
    const BADGE_ICONS = {
        boot: '<path d="M14 6h12v18l14 8v8H12V30z"/><path d="M12 40h28" />',
        peak: '<path d="M6 40 20 14l7 11 5-7 10 22z"/><path d="M17 20l3-6 3 6" />',
        star: '<path d="M24 6l5.3 11.6 12.7 1.3-9.5 8.5 2.7 12.4L24 33.4 12.8 39.8l2.7-12.4L6 18.9l12.7-1.3z"/>',
        clue: '<circle cx="21" cy="21" r="11"/><path d="M29 29l11 11"/><path d="M21 15v8l4 3" />',
        target: '<circle cx="24" cy="24" r="17"/><circle cx="24" cy="24" r="10"/><circle cx="24" cy="24" r="3"/>',
        heart: '<path d="M24 40S7 30 7 18a8.5 8.5 0 0 1 17-2 8.5 8.5 0 0 1 17 2c0 12-17 22-17 22z"/>',
        bolt: '<path d="M27 4 11 27h11l-3 17 18-24H26z"/>',
        tent: '<path d="M4 40 24 8l20 32z"/><path d="M24 8v32M18 40l6-12 6 12" />',
        flag: '<path d="M12 44V6"/><path d="M12 8h24l-6 8 6 8H12" />',
    };
    const badgeIcon = (k) => `<svg viewBox="0 0 48 48" aria-hidden="true">${BADGE_ICONS[k] || BADGE_ICONS.star}</svg>`;

    pages.profile = async (root) => {
        const tbody = $('[data-rows]', root);
        tbody.innerHTML = loadingRow(8);
        try {
            const { data } = await api('GET', '/profile');
            const st = data.stats;

            $('[data-profile="joined"]', root).textContent = data.user.joined_at
                ? new Date(data.user.joined_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '—';
            $('[data-profile="rank"]', root).textContent = data.rank.title;
            const nextAt = data.rank.next_at;
            $('[data-profile="rank-bar"]', root).style.width = nextAt ? `${Math.round(data.rank.earned / nextAt * 100)}%` : '100%';
            $('[data-profile="rank-next"]', root).textContent = nextAt
                ? `${nextAt - data.rank.earned} badge lagi menuju ${data.rank.next_title}`
                : 'Gelar tertinggi sudah diraih!';
            $('[data-profile="badge-count"]', root).textContent = `${data.rank.earned} dari ${data.rank.total} terbuka`;

            const fmt = { success_rate: (v) => `${v}%` };
            $$('[data-pstat]', root).forEach((el) => {
                const k = el.dataset.pstat;
                el.textContent = fmt[k] ? fmt[k](st[k]) : (st[k] ?? '—');
            });

            $('[data-badges]', root).innerHTML = data.badges.map((b) => `
                <div class="pbadge ${b.earned ? 'pbadge--earned' : ''}" title="${esc(b.description)}">
                    <div class="pbadge__icon">${badgeIcon(b.icon)}</div>
                    <strong class="pbadge__name">${esc(b.name)}</strong>
                    <span class="pbadge__desc">${esc(b.description)}</span>
                    ${b.earned
                        ? '<span class="pbadge__done">Terbuka</span>'
                        : `<span class="progress progress--sm"><span class="progress__fill" style="width:${Math.round(b.progress / b.target * 100)}%"></span></span>
                           <span class="pbadge__prog">${b.progress} / ${b.target}</span>`}
                </div>`).join('');

            const mins = (m) => (m == null ? '—' : (m >= 60 ? `${Math.floor(m / 60)} jam ${m % 60} menit` : `${m} menit`));
            const items = [
                ['Sesi selesai', st.sessions_finished],
                ['Sesi gagal', st.sessions_failed],
                ['True / Good Ending', st.good_endings],
                ['Clue terbanyak dalam satu sesi', `${st.best_clues} / 3`],
                ['Misi berhasil', st.missions_success],
                ['Misi gagal', st.missions_failed],
                ['Sisa stamina terbaik', st.best_stamina || '—'],
                ['Pendakian tercepat', mins(st.fastest_minutes)],
                ['Total waktu bermain', mins(st.play_minutes)],
            ];
            $('[data-pstats]', root).innerHTML = items.map(([k, v]) => `<dt>${esc(k)}</dt><dd>${esc(v)}</dd>`).join('');

            const showUrl = (id) => `${root.dataset.showUrl}/${id}`;
            tbody.innerHTML = data.recent_sessions.length
                ? data.recent_sessions.map((s) => `
                    <tr>
                        <td><a href="${showUrl(s.id)}"><strong>${esc(s.code)}</strong></a></td>
                        <td>${esc(s.team_name || '—')}</td>
                        <td>${badge('status', s.status, s.status_label)}</td>
                        <td>${badge('ending', s.ending, s.ending_label)}</td>
                        <td>${s.stamina}</td>
                        <td>${s.clues_collected}/3</td>
                        <td>${s.results_count ?? '—'}</td>
                        <td class="nowrap">${fmtDate(s.started_at)}</td>
                    </tr>`).join('')
                : rowMsg(8, 'Belum ada sesi. Mainkan Jejak di Atas Langit lewat aplikasi mobile untuk mulai mengumpulkan badge!');
        } catch (err) {
            tbody.innerHTML = rowMsg(8, err.message, 'error');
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

        const known = new Set();
        let first = true;
        const listPath = () => '/sessions?' + query(state, { per_page: 15 });
        const draw = (r) => {
            const fresh = first ? [] : r.data.filter((x) => !known.has(x.id));
            r.data.forEach((x) => known.add(x.id));
            $('[data-info]', root).innerHTML = `${r.meta.total} sesi · GET /api/sessions ${liveBadge()}`;
            tbody.innerHTML = r.data.length ? r.data.map((s) => `
                    <tr class="${fresh.some((f) => f.id === s.id) ? 'row-new' : ''}">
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
            fresh.forEach((f) => toast(`Sesi baru dari aplikasi: ${f.code}${f.team_name ? ' · ' + f.team_name : ''}`));
            first = false;
        };

        const load = async () => {
            tbody.innerHTML = loadingRow(cols);
            first = true; known.clear();
            try {
                draw(await api('GET', listPath()));
            } catch (err) {
                tbody.innerHTML = rowMsg(cols, err.message, 'error');
            }
        };

        // sesi baru & perubahan dari aplikasi mobile muncul sendiri
        const poller = livePoll({ path: listPath, interval: 6000, onData: draw });
        liveClock(root, poller);

        bindFilter(root, state, load);
        bindDelete(root, load);
        load();
    };


    // ---------- Log aktivitas (admin) ----------
    pages['activity-index'] = (root) => {
        const state = { page: 1, action: '', subject: '', q: '' };
        const tbody = $('[data-rows]', root);
        const ACTION_CLASS = { created: 'item', updated: 'gold', deleted: 'action', login: 'place' };
        const fmtVal = (v) => (v === null || v === undefined || v === '' ? '∅' : typeof v === 'boolean' ? (v ? 'ya' : 'tidak') : String(v));
        const diff = (l) => {
            if (!l.changes) return '<span class="muted">—</span>';
            return `<ul class="diff">${Object.entries(l.changes).map(([k, c]) => c && typeof c === 'object' && 'new' in c
                ? `<li><code>${esc(k)}</code> ${c.old === null || c.old === undefined ? '' : `<del>${esc(fmtVal(c.old))}</del> → `}<ins>${esc(fmtVal(c.new))}</ins></li>`
                : `<li><code>${esc(k)}</code> ${esc(JSON.stringify(c))}</li>`).join('')}</ul>`;
        };
        const load = async () => {
            tbody.innerHTML = loadingRow(6);
            try {
                const r = await api('GET', '/activity?' + query(state, { per_page: 20 }));
                $('[data-info]', root).textContent = `${r.meta.total} aktivitas tercatat · GET /api/activity`;
                tbody.innerHTML = r.data.length ? r.data.map((l) => `
                    <tr>
                        <td class="nowrap">${fmtDate(l.created_at)}</td>
                        <td>${l.user ? `<strong>${esc(l.user.name)}</strong>${l.user.is_admin ? ' <span class="badge badge--gold">admin</span>' : ''}` : '<span class="muted">sistem</span>'}</td>
                        <td><span class="badge badge--${ACTION_CLASS[l.action] || 'muted'}">${esc(l.action_label)}</span></td>
                        <td>${l.subject_type ? `<span class="muted small">${esc(l.subject_label)}</span><br><strong>${esc(l.subject_name || '#' + l.subject_id)}</strong>` : '—'}</td>
                        <td>${diff(l)}</td>
                        <td class="nowrap muted small">${esc(l.ip || '—')}</td>
                    </tr>`).join('') : rowMsg(6, 'Belum ada aktivitas tercatat.');
                pager($('[data-pager]', root), r.meta, (p) => { state.page = p; load(); });
            } catch (err) {
                tbody.innerHTML = rowMsg(6, err.message, 'error');
            }
        };
        bindFilter(root, state, load);
        load();
    };

    // ---------- Sesi: detail + hasil misi ----------
    pages['session-show'] = async (root) => {
        const id = root.dataset.id;
        const isAdmin = root.dataset.admin === '1';
        const form = $('[data-session-form]', root);
        const tbody = $('[data-rows]', root);
        const cols = isAdmin ? 8 : 7;

        let prev = null;
        const render = (s, live = false) => {
            $('[data-crumb]', root).textContent = s.code;
            $('[data-summary]', root).innerHTML = `
                <div class="session-head__main">
                    <p class="eyebrow">Sesi Permainan ${s.status === 'berjalan' ? liveBadge() : ''}</p>
                    <h1>${esc(s.code)} ${s.team_name ? `<span class="muted">· ${esc(s.team_name)}</span>` : ''}</h1>
                    <p>${badge('status', s.status, s.status_label)} ${badge('ending', s.ending, s.ending_label)}</p>
                    <div class="chips">${(s.players || []).map((p) => `<span class="chip"><strong>${esc(p.name)}</strong>${p.role_label ? ` · ${esc(p.role_label)}` : ''}</span>`).join('') || '<span class="muted small">Pemain tidak dicatat</span>'}</div>
                </div>
                <dl class="facts">
                    <div><dt>Pos terakhir</dt><dd data-fact="current_pos">${s.current_pos}</dd></div>
                    <div><dt>Stamina</dt><dd data-fact="stamina">${s.stamina}</dd></div>
                    <div><dt>Clue</dt><dd data-fact="clues_collected">${s.clues_collected}/3</dd></div>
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
            const oldIds = new Set((prev?.results || []).map((r) => r.id));
            tbody.innerHTML = results.length ? results.map((r) => `
                <tr class="${live && !oldIds.has(r.id) ? 'row-new' : ''}">
                    <td>${r.mission ? `<span class="pos">${r.mission.pos}</span>` : '—'}</td>
                    <td>${esc(r.mission?.title || '(misi sudah dihapus)')}</td>
                    <td>${badge('status', r.status, r.status_label)}</td>
                    <td>${r.score ?? '—'}</td>
                    <td class="${r.stamina_change < 0 ? 'neg' : r.stamina_change > 0 ? 'pos-num' : ''}">${r.stamina_change > 0 ? '+' : ''}${r.stamina_change}</td>
                    <td>${r.clue_found ? (r.mission?.clue_card ? `<span class="badge badge--clue">🗝️ ${esc(r.mission.clue_card.name)}</span>` : '🗝️') : '—'}</td>
                    <td class="nowrap">${fmtDate(r.created_at)}</td>
                    ${isAdmin ? `<td class="right"><button type="button" class="btn btn--red btn--sm" data-delete="/results/${r.id}" data-name="hasil misi ini">Hapus</button></td>` : ''}
                </tr>`).join('') : rowMsg(cols, 'Belum ada hasil misi yang dikirim.');

            // jangan timpa form yang sedang diisi admin
            if (form && !form.dataset.dirty) fillForm(form, s);

            if (live && prev) {
                ['current_pos', 'stamina', 'clues_collected'].forEach((k) => {
                    if (prev[k] !== s[k]) $(`[data-fact="${k}"]`, root)?.classList.add('is-changed');
                });
                results.filter((r) => !oldIds.has(r.id)).forEach((r) =>
                    toast(`Hasil baru dari aplikasi · Pos ${r.mission?.pos ?? '?'} ${r.mission?.title || ''}: ${r.status_label || r.status}`));
                if (prev.status !== s.status) toast(`Status sesi: ${s.status_label}${s.ending_label ? ' · ' + s.ending_label : ''}`);
            }
            // peta hanya digambar ulang kalau posisi atau hasil berubah
            if (!live || !prev || prev.current_pos !== s.current_pos || (prev.results || []).length !== results.length) drawTrail(s);
            prev = s;
        };

        // peta jejak perjalanan regu (pakai public/js/trailmap.js)
        let missionsCache = null;
        const drawTrail = async (s) => {
            const box = $('[data-trail]', root);
            if (!box || !window.JejakMap) return;
            try {
                if (!missionsCache) missionsCache = (await api('GET', '/missions?active=1&per_page=50')).data;
                const order = { berhasil: 3, gagal: 2, dilewati: 1 };
                const results = {};
                (s.results || []).forEach((r) => {
                    const p = r.mission?.pos;
                    if (p == null) return;
                    if (!results[p] || order[r.status] > order[results[p]]) results[p] = r.status;
                });
                JejakMap.render(box, {
                    image: root.dataset.board,
                    missions: missionsCache,
                    results,
                    currentPos: s.current_pos || 0,
                    compact: true,
                    onSelect: (pos, ms) => toast(`Pos ${pos}: ${ms.map((m) => m.title).join(' / ')}${results[pos] ? ' · ' + results[pos] : ''}`),
                });
            } catch (err) {
                box.innerHTML = `<p class="muted small">${esc(err.message)}</p>`;
            }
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
                    delete form.dataset.dirty;
                    render(r.data);
                } catch (err) {
                    showErrors(form, err);
                }
                busy(form, false);
            });
        }

        bindDelete(root, load);
        await load();

        // data baru dari aplikasi mobile muncul sendiri selama sesi berjalan
        if (form) form.addEventListener('input', () => { form.dataset.dirty = '1'; });
        const poller = livePoll({
            path: () => `/sessions/${id}`,
            interval: 4000,
            active: () => prev && prev.status === 'berjalan',
            onData: (body) => render(body.data, true),
        });
        liveClock(root, poller);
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
