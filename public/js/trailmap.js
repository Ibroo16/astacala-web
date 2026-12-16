/* ==========================================================
   Peta Jalur interaktif "Jejak di Atas Langit"
   Menggambar jalur pendakian + titik Pos di atas gambar papan.
   Dipakai di halaman /peta (publik) dan detail sesi (jejak regu).

   JejakMap.render(el, {
       image: '/images/board.jpg',
       missions: [...],              // dari GET /api/missions
       results: { pos: 'berhasil' }, // opsional: hasil regu per pos
       currentPos: 3,                // opsional: posisi regu sekarang
       onSelect: (pos, missions) => {}
   })
   ========================================================== */
(function () {
    'use strict';

    // Koordinat di gambar papan (1400 x 1008): dari gerbang perkemahan ke kawah puncak.
    const TRAIL = [
        [700, 925], [770, 860], [840, 822], [920, 842], [1005, 868], [1093, 868], [1170, 825], [1225, 740],
        [1175, 657], [1095, 632], [995, 655], [908, 640], [830, 620], [748, 620], [663, 625], [583, 620],
        [500, 578], [560, 535], [620, 520], [697, 508], [772, 485], [840, 435], [712, 408], [625, 420],
        [545, 423], [465, 418], [390, 397], [335, 350], [430, 297], [520, 318], [597, 293], [642, 248], [700, 175],
    ];
    // Lima titik penting di papan: gerbang, bintang kanan, bintang kiri, bintang atas, kawah.
    const LANDMARKS = [0, 10, 16, 21, 32];

    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    // panjang jalur kumulatif untuk membagi titik secara merata
    const cum = [0];
    for (let i = 1; i < TRAIL.length; i++) {
        const [x0, y0] = TRAIL[i - 1], [x1, y1] = TRAIL[i];
        cum.push(cum[i - 1] + Math.hypot(x1 - x0, y1 - y0));
    }
    const TOTAL = cum[cum.length - 1];

    function pointAt(dist) {
        for (let i = 1; i < TRAIL.length; i++) {
            if (dist <= cum[i]) {
                const t = (dist - cum[i - 1]) / (cum[i] - cum[i - 1] || 1);
                return [TRAIL[i - 1][0] + (TRAIL[i][0] - TRAIL[i - 1][0]) * t, TRAIL[i - 1][1] + (TRAIL[i][1] - TRAIL[i - 1][1]) * t, dist];
            }
        }
        return [...TRAIL[TRAIL.length - 1], TOTAL];
    }

    /** posisi titik untuk n pos (≤5 pakai landmark, lebih dari itu dibagi rata sepanjang jalur) */
    function spots(n) {
        if (n <= 0) return [];
        if (n === 1) return [[...TRAIL[TRAIL.length - 1], TOTAL]];
        if (n <= LANDMARKS.length) {
            const idx = n === LANDMARKS.length ? LANDMARKS : LANDMARKS.filter((_, i) => i === 0 || i === LANDMARKS.length - 1 || i <= n - 2);
            return idx.slice(0, n).map((k) => [...TRAIL[k], cum[k]]);
        }
        return Array.from({ length: n }, (_, i) => pointAt((TOTAL * i) / (n - 1)));
    }

    // path SVG halus (Catmull-Rom → Bezier)
    function smoothPath(pts) {
        let d = `M ${pts[0][0]} ${pts[0][1]}`;
        for (let i = 0; i < pts.length - 1; i++) {
            const p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
            const c1 = [p1[0] + (p2[0] - p0[0]) / 6, p1[1] + (p2[1] - p0[1]) / 6];
            const c2 = [p2[0] - (p3[0] - p1[0]) / 6, p2[1] - (p3[1] - p1[1]) / 6];
            d += ` C ${c1[0].toFixed(1)} ${c1[1].toFixed(1)}, ${c2[0].toFixed(1)} ${c2[1].toFixed(1)}, ${p2[0]} ${p2[1]}`;
        }
        return d;
    }

    function render(el, opts) {
        const o = Object.assign({ image: '/images/board.jpg', missions: [], results: {}, currentPos: null, onSelect: null, compact: false }, opts || {});

        // kelompokkan misi per pos (Main Path & Side Path bisa berbagi pos yang sama)
        const byPos = {};
        o.missions.forEach((m) => { (byPos[m.pos] = byPos[m.pos] || []).push(m); });
        const posList = Object.keys(byPos).map(Number).sort((a, b) => a - b);
        const pts = spots(posList.length);

        const trailD = smoothPath(TRAIL);
        const hasProgress = o.currentPos != null;
        // panjang jalur yang sudah ditempuh regu (sampai titik pos terakhir)
        let doneDist = 0;
        if (hasProgress) {
            posList.forEach((p, i) => { if (p <= o.currentPos) doneDist = pts[i][2]; });
        }

        const markers = posList.map((p, i) => {
            const [x, y] = pts[i];
            const status = o.results[p] || (hasProgress ? (p <= o.currentPos ? 'dilewati' : 'belum') : 'open');
            const ms = byPos[p];
            const label = ms.map((m) => m.title).join(' / ');
            const isFinal = i === posList.length - 1;
            return `
                <g class="tmap__pos tmap__pos--${status}${isFinal ? ' tmap__pos--final' : ''}${hasProgress && p === o.currentPos ? ' tmap__pos--here' : ''}"
                   data-pos="${p}" tabindex="0" role="button" aria-label="Pos ${p}: ${esc(label)}" style="--d:${0.4 + i * 0.12}s">
                    <circle class="tmap__halo" cx="${x}" cy="${y}" r="38"/>
                    <circle class="tmap__dot" cx="${x}" cy="${y}" r="26"/>
                    <text class="tmap__num" x="${x}" y="${y + 9}" text-anchor="middle">${p}</text>
                    ${o.compact ? '' : `<g class="tmap__tag" transform="translate(${x} ${y - 44})">
                        <rect x="-110" y="-30" width="220" height="34" rx="8"/>
                        <text y="-7" text-anchor="middle">${esc(label.length > 26 ? label.slice(0, 25) + '…' : label)}</text>
                    </g>`}
                </g>`;
        }).join('');

        el.classList.add('tmap');
        if (o.compact) el.classList.add('tmap--compact');
        el.innerHTML = `
            <div class="tmap__frame">
                <img src="${esc(o.image)}" alt="Papan permainan Jejak di Atas Langit" class="tmap__img">
                <svg class="tmap__svg" viewBox="0 0 1400 1008" preserveAspectRatio="xMidYMid meet">
                    <defs>
                        <filter id="tmap-glow" x="-50%" y="-50%" width="200%" height="200%">
                            <feGaussianBlur stdDeviation="6" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
                        </filter>
                    </defs>
                    <path class="tmap__trail-bg" d="${trailD}"/>
                    <path class="tmap__trail" d="${trailD}" pathLength="${TOTAL.toFixed(0)}"/>
                    ${hasProgress ? `<path class="tmap__trail-done" d="${trailD}" pathLength="${TOTAL.toFixed(0)}" style="--len:${TOTAL.toFixed(0)};--done:${doneDist.toFixed(0)}"/>` : ''}
                    ${markers}
                    ${hasProgress && doneDist > 0 ? (() => { const [hx, hy] = pointAt(doneDist); return `<g transform="translate(${hx.toFixed(1)} ${hy.toFixed(1)})"><g class="tmap__hiker"><circle r="15"/><path d="M0 -36 V-14 M0 -36 L20 -29 L0 -22"/></g></g>`; })() : ''}
                </svg>
            </div>`;

        const select = (g) => {
            if (!g) return;
            el.querySelectorAll('.tmap__pos.is-active').forEach((n) => n.classList.remove('is-active'));
            g.classList.add('is-active');
            const p = Number(g.dataset.pos);
            if (o.onSelect) o.onSelect(p, byPos[p] || []);
        };
        el.querySelectorAll('.tmap__pos').forEach((g) => {
            g.addEventListener('click', () => select(g));
            g.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); select(g); } });
        });
        return { select: (p) => select(el.querySelector(`.tmap__pos[data-pos="${p}"]`)), positions: posList };
    }

    window.JejakMap = { render };
})();
