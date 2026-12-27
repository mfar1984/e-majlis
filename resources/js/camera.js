import { calm } from './motion';

const FILM = 15;
const ZOOM = 1.18;

/** Telefon yang boleh diseret di atas gambar dewan. Skrinnya menunjukkan apa yang berada di belakangnya. */
export default () => {
    // Dikekalkan di luar data Alpine supaya tidak dibungkus sebagai proxy reaktif.
    const photo = new Image();
    let x = 0, y = 0, held = null, touched = false, box = null;

    return {
        left: FILM, tone: 'warm',
        get count() {
            return `${Math.min(FILM, FILM + 1 - this.left)}/${FILM}`;
        },
        init() {
            photo.onload = () => this.place();
            new ResizeObserver(() => this.place()).observe(this.$refs.hall);
            new IntersectionObserver(([entry], watcher) => {
                if (! entry.isIntersecting) return;
                watcher.disconnect();
                photo.src = this.$refs.photo.dataset.src;
                if (! calm()) this.drift();
            }, { rootMargin: '400px' }).observe(this.$refs.hall);
        },
        floating() {
            return getComputedStyle(this.$refs.phone).position === 'absolute';
        },
        /** Kira saiz gambar latar (background-size: cover) dan letak telefon di tempat asal. */
        place() {
            const { hall, phone } = this.$refs;
            const w = hall.clientWidth, h = hall.clientHeight;
            const iw = photo.naturalWidth || 1920, ih = photo.naturalHeight || 1280;
            const scale = Math.max(w / iw, h / ih);
            box = { w, h, iw, ih, scale, left: (w - iw * scale) / 2, top: (h - ih * scale) / 2 };
            box.homeX = this.floating() ? w * 0.74 - phone.offsetWidth / 2 : (w - phone.offsetWidth) / 2;
            box.homeY = this.floating() ? Math.max(100, (h - phone.offsetHeight) / 2) : 0;
            if (! touched || x > w) [x, y] = [box.homeX, box.homeY];
            this.move();
        },
        move() {
            const { phone, view } = this.$refs;
            const float = this.floating();
            x = Math.max(8, Math.min(box.w - phone.offsetWidth - 8, x));
            y = float ? Math.max(24, Math.min(box.h - phone.offsetHeight - 24, y)) : 0;
            phone.style.transform = `translate(${x}px, ${y}px)`;
            const top = y + (float ? 0 : phone.offsetTop) + view.offsetTop;
            const cw = view.clientWidth, ch = view.clientHeight;
            const cx = (x + view.offsetLeft + cw / 2 - box.left) * ZOOM - cw / 2;
            const cy = (top + ch / 2 - box.top) * ZOOM - ch / 2;
            if (photo.complete && photo.src) view.style.backgroundImage = `url("${photo.src}")`;
            view.style.backgroundSize = `${box.iw * box.scale * ZOOM}px ${box.ih * box.scale * ZOOM}px`;
            view.style.backgroundPosition = `${-cx}px ${-cy}px`;
            return { cx, cy, cw, ch };
        },
        /** Gerakan perlahan sehingga pelawat menyentuh telefon. */
        drift() {
            const start = performance.now();
            const tick = (now) => {
                if (touched) return;
                if (this.$refs.hall.getBoundingClientRect().bottom > 0 && this.$refs.hall.getBoundingClientRect().top < innerHeight) {
                    const t = (now - start) / 1000;
                    x = box.homeX + Math.sin(t * 0.6) * (this.floating() ? box.w * 0.045 : 30);
                    y = box.homeY + (this.floating() ? Math.sin(t * 0.85) * 12 : 0);
                    this.move();
                }
                requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        },
        grab(event) {
            if (event.target.closest('button')) return;
            touched = true;
            held = { dx: event.clientX - x, dy: event.clientY - y };
            this.$refs.phone.setPointerCapture(event.pointerId);
        },
        drag(event) {
            if (! held) return;
            x = event.clientX - held.dx;
            y = event.clientY - held.dy;
            this.move();
        },
        drop() {
            held = null;
        },
        nudge(event) {
            const step = { ArrowLeft: [-30, 0], ArrowRight: [30, 0], ArrowUp: [0, -30], ArrowDown: [0, 30] }[event.key];
            if (! step) return;
            event.preventDefault();
            touched = true;
            x += step[0];
            y += step[1];
            this.move();
        },
        develop({ cx, cy, cw, ch }) {
            const canvas = document.createElement('canvas');
            const k = box.scale * ZOOM;
            canvas.height = 400;
            canvas.width = Math.round(400 * cw / ch);
            canvas.dataset.tone = this.tone;
            canvas.getContext('2d').drawImage(photo, cx / k, cy / k, cw / k, ch / k, 0, 0, canvas.width, canvas.height);
            return canvas;
        },
        shoot() {
            if (! this.left || ! photo.naturalWidth) return;
            const view = this.move();
            this.left--;
            this.$refs.last.replaceChildren(this.develop(view));
            this.$refs.roll.prepend(this.develop(view));
            this.$refs.roll.scrollTo({ left: 0 });
            if (! calm()) this.$refs.flash.animate([{ opacity: 1 }, { opacity: 0 }], 400);
            navigator.vibrate?.(12);
        },
        reset() {
            this.left = FILM;
            this.$refs.roll.replaceChildren();
            this.$refs.last.replaceChildren();
        },
    };
};
