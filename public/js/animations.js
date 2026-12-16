/* ==========================================================
   Animasi "Jejak di Atas Langit"
   - elemen muncul saat di-scroll
   - kartu miring 3D mengikuti mouse
   - angka statistik menghitung naik
   - awan & kilauan di halaman depan, garis progres scroll, riak tombol
   Tidak butuh library. Mati otomatis jika pengguna memilih "kurangi gerakan".
   ========================================================== */
(function () {
    'use strict';

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

    document.documentElement.classList.add('js-anim');

    // ---------- Muncul saat di-scroll ----------
    const REVEAL = [
        ['.section__title', ''], ['.type-box', ''], ['.card-grid .tile', 'reveal--zoom'],
        ['.panel', ''], ['.stat', ''], ['.page-head', ''], ['.tabs', ''], ['.filters', ''],
        ['.steps > li', 'reveal--left'], ['.member', ''], ['.team-logo', 'reveal--zoom'], ['.crumbs', ''],
    ];

    let io = null;
    if (!reduce && 'IntersectionObserver' in window) {
        io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    }

    function reveal(root = document) {
        REVEAL.forEach(([sel, extra]) => {
            $$(sel, root).forEach((el) => {
                if (el.classList.contains('reveal') || el.closest('.auth, .detail, .profile-hero')) return;
                // nomor urut di antara saudaranya -> muncul bergantian
                const sibs = Array.from(el.parentElement ? el.parentElement.children : []);
                el.style.setProperty('--i', Math.min(sibs.indexOf(el), 10));
                el.classList.add('reveal');
                if (extra) el.classList.add(extra);
                if (io) io.observe(el); else el.classList.add('is-in');
            });
        });
    }

    // ---------- Kartu miring 3D ----------
    function tilt(el, max = 10) {
        if (!fine || reduce || el.dataset.tilt) return;
        el.dataset.tilt = '1';
        let raf = 0;
        el.addEventListener('pointermove', (e) => {
            const r = el.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
            cancelAnimationFrame(raf);
            raf = requestAnimationFrame(() => {
                el.style.setProperty('--ry', `${(x - 0.5) * max * 2}deg`);
                el.style.setProperty('--rx', `${(0.5 - y) * max * 2}deg`);
                el.style.setProperty('--mx', `${x * 100}%`);
                el.style.setProperty('--my', `${y * 100}%`);
                el.classList.add('is-tilting');
            });
        });
        el.addEventListener('pointerleave', () => {
            cancelAnimationFrame(raf);
            el.classList.remove('is-tilting');
            el.style.setProperty('--rx', '0deg');
            el.style.setProperty('--ry', '0deg');
        });
    }

    function tiles(root = document) {
        $$('.tile', root).forEach((t) => {
            const stars = t.querySelector('.stars');
            if (stars && (stars.textContent.match(/★/g) || []).length >= 4) t.classList.add('tile--rare');
            tilt(t, 9);
        });
    }

    // ---------- Angka menghitung naik ----------
    function countUp(el) {
        if (el.classList.contains('is-counting') || el.dataset.counted === el.textContent) return;
        const m = String(el.textContent).trim().match(/^(\d+)(%?)$/);
        if (!m || reduce) { el.dataset.counted = el.textContent; return; }
        const target = Number(m[1]), suffix = m[2];
        const start = performance.now(), dur = Math.min(1400, 500 + target * 12);
        el.classList.add('is-counting');
        const step = (now) => {
            const p = Math.min(1, (now - start) / dur);
            const v = Math.round(target * (1 - Math.pow(1 - p, 3)));
            el.textContent = v + suffix;
            if (p < 1) requestAnimationFrame(step);
            else { el.dataset.counted = el.textContent; el.classList.remove('is-counting'); }
        };
        el.dataset.counted = target + suffix;
        requestAnimationFrame(step);
    }

    // angka di panel diisi oleh panel.js setelah data API datang -> pantau perubahannya
    function watchNumbers() {
        const nums = $$('.stat__num');
        nums.forEach((el) => countUp(el));
        if (!('MutationObserver' in window)) return;
        const mo = new MutationObserver((list) => {
            list.forEach((r) => {
                const el = r.target.nodeType === 3 ? r.target.parentElement : r.target;
                if (el && el.classList && el.classList.contains('stat__num')) countUp(el);
            });
        });
        nums.forEach((el) => mo.observe(el, { childList: true, characterData: true, subtree: true }));
    }

    // ---------- Halaman depan: awan, kilauan, papan miring ----------
    function hero() {
        const h = document.querySelector('.hero');
        if (!h) return;
        if (!h.querySelector('.sky')) {
            const sky = document.createElement('div');
            sky.className = 'sky';
            sky.setAttribute('aria-hidden', 'true');
            sky.innerHTML = '<span class="sky__sun"></span>'
                + '<span class="cloud cloud--1"></span><span class="cloud cloud--2"></span>'
                + '<span class="cloud cloud--3"></span><span class="cloud cloud--4"></span>';
            h.prepend(sky);
        }
        if (reduce) return;

        const title = h.querySelector('h1');
        if (title) {
            title.style.position = 'relative';
            [[8, 18], [62, -6], [92, 46], [30, 92], [78, 88]].forEach(([x, y], i) => {
                const s = document.createElement('i');
                s.className = 'sparkle';
                s.style.left = x + '%';
                s.style.top = y + '%';
                s.style.animationDelay = (i * 0.45) + 's';
                title.appendChild(s);
            });
        }

        const board = h.querySelector('.hero__board');
        if (board && fine) {
            board.addEventListener('pointermove', (e) => {
                const r = board.getBoundingClientRect();
                board.style.setProperty('--ry', `${((e.clientX - r.left) / r.width - 0.5) * 12}deg`);
                board.style.setProperty('--rx', `${(0.5 - (e.clientY - r.top) / r.height) * 12}deg`);
            });
            board.addEventListener('pointerleave', () => {
                board.style.setProperty('--rx', '0deg');
                board.style.setProperty('--ry', '0deg');
            });
        }

        // awan sedikit bergeser mengikuti mouse (parallax)
        const sky = h.querySelector('.sky');
        if (sky && fine) {
            window.addEventListener('pointermove', (e) => {
                const dx = (e.clientX / innerWidth - 0.5) * -18, dy = (e.clientY / innerHeight - 0.5) * -10;
                sky.style.transform = `translate(${dx}px, ${dy}px)`;
            }, { passive: true });
        }
    }

    // ---------- Garis progres scroll ----------
    function progress() {
        const bar = document.createElement('div');
        bar.className = 'scroll-progress';
        document.body.appendChild(bar);
        let ticking = false;
        const update = () => {
            const max = document.documentElement.scrollHeight - innerHeight;
            bar.style.transform = `scaleX(${max > 0 ? scrollY / max : 0})`;
            ticking = false;
        };
        addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
        update();
    }

    // ---------- Riak saat tombol diklik ----------
    function ripples() {
        document.addEventListener('pointerdown', (e) => {
            const b = e.target.closest('.btn');
            if (!b || reduce) return;
            const r = b.getBoundingClientRect(), size = Math.max(r.width, r.height);
            const s = document.createElement('span');
            s.className = 'ripple';
            s.style.width = s.style.height = size + 'px';
            s.style.left = (e.clientX - r.left - size / 2) + 'px';
            s.style.top = (e.clientY - r.top - size / 2) + 'px';
            b.appendChild(s);
            setTimeout(() => s.remove(), 700);
        });
    }

    // ---------- Jalankan ----------
    document.addEventListener('DOMContentLoaded', () => {
        hero();
        reveal();
        tiles();
        watchNumbers();
        progress();
        ripples();

        // kartu & panel yang ditambahkan belakangan oleh JavaScript lain
        if ('MutationObserver' in window) {
            const mo = new MutationObserver((list) => {
                list.forEach((r) => r.addedNodes.forEach((n) => {
                    if (n.nodeType !== 1) return;
                    if (n.matches('.tile') || n.querySelector('.tile')) tiles(n.parentElement || n);
                }));
            });
            const main = document.querySelector('.main');
            if (main) mo.observe(main, { childList: true, subtree: true });
        }
    });
})();
