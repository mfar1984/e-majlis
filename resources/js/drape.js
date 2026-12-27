import { calm } from './motion';

const FOLDS = 64;
const GOLD = [176, 134, 62];
const SHINE = [255, 240, 200];

const mix = (a, b, t) => a.map((v, i) => v + (b[i] - v) * t);
const css = (c, alpha = 1) => `rgb(${c.map(Math.round).join(' ')} / ${alpha})`;
const hex = (value) => [1, 3, 5].map((i) => parseInt(value.trim().slice(i, i + 2), 16));
const cubic = (a, b, c, d, t) => a * (1 - t) ** 3 + 3 * b * t * (1 - t) ** 2 + 3 * c * t * t * (1 - t) + d * t ** 3;

/**
 * Kain pelamin yang tergantung di antara dua seksyen. Warnanya mengikut --soft dan --accent majlis yang dipilih.
 * Kain jatuh apabila mula kelihatan, berayun mengikut kelajuan skrol dan berhenti dilukis apabila keluar skrin.
 */
export const drape = () => ({
    init() {
        const canvas = this.$el;
        const pen = canvas.getContext('2d');
        const still = calm();
        let width, height, count, step, sag, knots, soft, accent;
        let open = still ? 1 : 0, frame = 0, lastY = scrollY, wind = 0;

        const colours = () => {
            const style = getComputedStyle(document.documentElement);
            return [hex(style.getPropertyValue('--soft')), hex(style.getPropertyValue('--accent'))];
        };

        const measure = () => {
            const ratio = Math.min(devicePixelRatio, 2);
            width = canvas.clientWidth;
            height = canvas.clientHeight;
            canvas.width = width * ratio;
            canvas.height = height * ratio;
            pen.setTransform(ratio, 0, 0, ratio, 0, 0);
            count = Math.max(3, Math.round(width / (width < 640 ? 170 : 330)));
            step = width / count;
            sag = height * 0.56;
            knots = Array.from({ length: count + 1 }, (_, i) => knots?.[i] ?? { swing: 0, speed: 0 });
        };

        /** Empat titik lengkung lipatan ke-u (0 di atas, 1 di hujung kain) antara dua ikatan. */
        const fold = (x0, x1, depth, u, push) => {
            const w = x1 - x0, y = 5 + 9 * u, low = y + depth * u ** 0.92 * 1.33;
            return [x0, y, x0 + w * 0.2 + push * u, low, x1 - w * 0.2 + push * u, low, x1, y];
        };
        const trace = (c) => {
            pen.beginPath();
            pen.moveTo(c[0], c[1]);
            pen.bezierCurveTo(...c.slice(2));
        };

        const swag = (x0, x1, depth, push, tone, seed) => {
            const hem = fold(x0, x1, depth, 1, push);
            const [light, mid, dark] = tone;

            // Bayang pada seksyen di bawah
            pen.save();
            pen.fillStyle = css([74, 38, 26], 0.022);
            for (let drop = 3; drop <= 30; drop += 2.7) {
                trace(hem.map((v, i) => (i % 2 ? v + (i === 3 || i === 5 ? drop * 1.33 : 0) : v)));
                pen.fill();
            }
            pen.restore();

            // Lipatan satin, dari hujung kain naik ke atas
            for (let i = FOLDS; i > 0; i--) {
                const u = i / FOLDS;
                const wave = Math.cos(u ** 1.25 * 27 + seed) * 0.6 + Math.cos(u * 47 + seed * 2.3) * 0.25 + (u - 0.45) * 0.3;
                trace(fold(x0, x1, depth, u, push));
                pen.fillStyle = css(wave > 0 ? mix(mid, light, Math.min(1, wave)) : mix(mid, dark, -wave * 0.8));
                pen.fill();
            }

            // Kain lebih gelap dekat ikatan, lebih terang di tengah
            const shade = pen.createLinearGradient(x0, 0, x1, 0);
            [[0, dark, 0.85], [0.1, dark, 0.45], [0.26, dark, 0.08], [0.34, light, 0.1], [0.46, light, 0.34], [0.6, light, 0.12], [0.72, dark, 0.06], [0.9, dark, 0.45], [1, dark, 0.85]].forEach(([at, colour, alpha]) => shade.addColorStop(at, css(colour, alpha)));
            trace(hem);
            pen.fillStyle = shade;
            pen.fill();

            return hem;
        };

        /** Jalur emas dan manik. Kilauan bergerak merentas kain mengikut masa dan skrol. */
        const trim = (hem, glint) => {
            trace(hem);
            pen.lineWidth = 2.5;
            pen.strokeStyle = css(GOLD);
            pen.stroke();
            const beads = Math.round(step / 13);
            for (let i = 1; i < beads; i++) {
                const t = i / beads;
                const x = cubic(hem[0], hem[2], hem[4], hem[6], t), y = cubic(hem[1], hem[3], hem[5], hem[7], t) + 5;
                const lit = Math.exp(-(((x - glint) / 90) ** 2));
                if (lit > 0.15) {
                    pen.beginPath();
                    pen.arc(x, y, 3 + lit * 5, 0, 7);
                    pen.fillStyle = css([255, 214, 130], lit * 0.35);
                    pen.fill();
                }
                pen.beginPath();
                pen.arc(x, y, 2.6, 0, 7);
                pen.fillStyle = css(mix(GOLD, SHINE, lit));
                pen.fill();
            }
        };

        /** Ekor kain yang jatuh dari setiap ikatan. */
        const tail = (x, swing, tone, size) => {
            const [light, mid, dark] = tone;
            const strips = 30, long = sag * 1.2 * open, half = size * 0.6;
            const reach = (a) => long * (1 - Math.abs(a) * 0.36) + Math.cos(a * 11) * 4 * open;
            const strip = (a, b, dx, dy) => {
                pen.beginPath();
                pen.moveTo(a * 4 + dx, 0);
                pen.bezierCurveTo(a * half * 0.45 + dx, long * 0.28, a * half + dx, long * 0.5, a * half + dx, reach(a) + dy);
                pen.lineTo(b * half + dx, reach(b) + dy);
                pen.bezierCurveTo(b * half + dx, long * 0.5, b * half * 0.45 + dx, long * 0.28, b * 4 + dx, 0);
            };
            pen.save();
            pen.translate(x, 6);
            pen.rotate(swing * 0.012);
            pen.fillStyle = css([74, 38, 26], 0.045);
            for (let d = 2; d < 9; d += 2) {
                strip(-1, 1, d * 0.4, d * 1.6);
                pen.fill();
            }
            for (let i = 0; i < strips; i++) {
                const a = i / strips * 2 - 1, b = Math.min(1, (i + 1.6) / strips * 2 - 1);
                const wave = Math.cos(a * 11 + 0.5) * 0.75 - a * 0.2;
                strip(a, b, 0, 0);
                pen.fillStyle = css(wave > 0 ? mix(mid, light, wave) : mix(mid, dark, -wave));
                pen.fill();
            }
            pen.beginPath();
            for (let i = 0; i <= strips; i++) {
                const a = i / strips * 2 - 1;
                pen.lineTo(a * half, reach(a));
            }
            pen.lineWidth = 2.5;
            pen.lineJoin = 'round';
            pen.strokeStyle = css(GOLD);
            pen.stroke();
            // Kain gelap di pangkal ikatan
            const knot = pen.createLinearGradient(0, 0, 0, long * 0.45);
            knot.addColorStop(0, css(dark, 0.8));
            knot.addColorStop(1, css(dark, 0));
            strip(-1, 1, 0, 0);
            pen.fillStyle = knot;
            pen.fill();
            pen.restore();
        };

        const rosette = (x, size) => {
            pen.save();
            pen.translate(x, 8);
            for (let i = 0; i < 8; i++) {
                pen.rotate(Math.PI / 4);
                pen.beginPath();
                pen.ellipse(0, -size * 0.55, size * 0.3, size * 0.55, 0, 0, 7);
                pen.fillStyle = css(mix(GOLD, SHINE, i % 2 ? 0.55 : 0.2));
                pen.fill();
            }
            pen.beginPath();
            pen.arc(0, 0, size * 0.3, 0, 7);
            pen.fillStyle = css(mix(GOLD, [90, 58, 20], 0.35));
            pen.fill();
            pen.restore();
        };

        const paint = (now) => {
            pen.clearRect(0, 0, width, height);
            const tone = [mix(soft, [255, 255, 255], 0.62), mix(soft, accent, 0.1), mix(soft, accent, 0.52)];
            const sheer = [mix(soft, [255, 255, 255], 0.85), mix(soft, [255, 255, 255], 0.55), mix(soft, accent, 0.2)];
            const drop = sag * (0.12 + 0.88 * open);
            const glint = ((now * 0.11 + scrollY * 0.9) % (width + 500)) - 250;
            const push = (i) => (knots[i].swing + knots[i + 1].swing) / 2;

            // Lapisan belakang: kain jarang, beranjak setengah ikatan
            pen.globalAlpha = 0.9;
            for (let i = -1; i < count; i++) {
                const k = Math.max(0, Math.min(count - 1, i));
                swag((i + 0.5) * step, (i + 1.5) * step, drop * 1.12, push(k) * -0.6, sheer, i * 1.7 + 4);
            }
            pen.globalAlpha = 1;

            for (let i = 0; i < count; i++) trim(swag(i * step, (i + 1) * step, drop, push(i), tone, i * 2.1), still ? width * 0.3 : glint);

            const size = Math.min(54, step * 0.2);
            for (let i = 0; i <= count; i++) tail(i * step, knots[i].swing, tone, size);

            const rod = pen.createLinearGradient(0, 0, 0, 7);
            [0.25, 0.8, 0, -0.1].forEach((t, i) => rod.addColorStop(i / 3, css(t < 0 ? mix(GOLD, [90, 58, 20], 0.5) : mix(GOLD, SHINE, t))));
            pen.fillStyle = rod;
            pen.fillRect(0, 0, width, 7);
            for (let i = 0; i <= count; i++) rosette(i * step, Math.min(15, step * 0.09));
        };

        const tick = (now) => {
            const [toSoft, toAccent] = colours();
            soft = mix(soft, toSoft, 0.06);
            accent = mix(accent, toAccent, 0.06);
            wind = Math.max(-34, Math.min(34, wind * 0.86 + (scrollY - lastY) * 0.22));
            lastY = scrollY;
            open += (1 - open) * 0.035;
            knots.forEach((knot, i) => {
                const pull = wind * (i % 2 ? 1 : -0.7) + Math.sin(now / 1500 + i * 1.3) * 7;
                knot.speed = (knot.speed + (pull - knot.swing) * 0.02) * 0.94;
                knot.swing += knot.speed;
            });
            paint(now);
            frame = requestAnimationFrame(tick);
        };

        [soft, accent] = colours();
        measure();
        paint(0);
        new ResizeObserver(() => { measure(); paint(performance.now()); }).observe(canvas);
        if (still) {
            // Tanpa gerakan: lukis semula hanya apabila jenis majlis bertukar.
            new MutationObserver(() => { [soft, accent] = colours(); paint(0); }).observe(document.documentElement, { attributeFilter: ['style'] });

            return;
        }
        new IntersectionObserver(([entry]) => {
            cancelAnimationFrame(frame);
            lastY = scrollY;
            if (entry.isIntersecting) frame = requestAnimationFrame(tick);
        }).observe(canvas);
    },
});
