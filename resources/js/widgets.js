import { calm } from './motion';

const FILM = 15;

/** Babak hero: [langkah, tempoh ms]. Imbas sekali, kemudian tiga gambar. */
const SHOT = [[3, 1100], [4, 350], [5, 1900]];
const TIMELINE = [[0, 700, 0], [1, 2300, 0], [2, 1000, 0], ...[0, 1, 2].flatMap((shot) => SHOT.map(([step, ms]) => [step, ms, shot])), [5, 2600, 2]];

export const scene = () => ({
    step: 5, shot: 2, playing: false, ready: false, at: 0, timer: null, visible: true,
    init() {
        if (calm()) return;
        this.ready = this.playing = true;
        this.$el.classList.add('hidup');
        new IntersectionObserver(([entry]) => {
            this.visible = entry.isIntersecting;
            this.schedule();
        }).observe(this.$el);
    },
    get left() {
        return FILM - this.shot - (this.step >= 4 ? 1 : 0);
    },
    schedule() {
        clearTimeout(this.timer);
        if (! this.playing || ! this.visible) return;
        const [step, ms, shot] = TIMELINE[this.at];
        this.step = step;
        this.shot = shot;
        this.timer = setTimeout(() => {
            this.at = (this.at + 1) % TIMELINE.length;
            this.schedule();
        }, ms);
    },
    toggle() {
        this.playing = ! this.playing;
        this.schedule();
    },
});

/** Gambar bersepah tersusun menjadi grid apabila blok "after" naik ke tengah skrin. */
export const gather = () => ({
    init() {
        if (calm()) return;
        const grid = this.$refs.stage.firstElementChild;
        let value = null;
        let frame = 0;
        const target = () => {
            const start = innerHeight * 1.05;
            const end = innerHeight * 0.4;
            return Math.min(1, Math.max(0, (start - this.$refs.after.getBoundingClientRect().top) / (start - end)));
        };
        const tick = () => {
            const goal = target();
            value = value === null || Math.abs(goal - value) < 0.002 ? goal : value + (goal - value) * 0.14;
            grid.style.setProperty('--p', value.toFixed(4));
            frame = value === goal ? 0 : requestAnimationFrame(tick);
        };
        const wake = () => { frame ||= requestAnimationFrame(tick); };
        addEventListener('scroll', wake, { passive: true });
        addEventListener('resize', wake);
        tick();
    },
});

export const counter = () => ({
    left: FILM,
    shoot() {
        this.left = this.left ? this.left - 1 : FILM;
    },
});

export const queue = () => ({
    online: false, sent: 0, timer: null,
    toggle() {
        this.online = ! this.online;
        clearInterval(this.timer);
        if (! this.online) return void (this.sent = 0);
        this.timer = setInterval(() => {
            if (++this.sent >= 3) clearInterval(this.timer);
        }, 550);
    },
});

export const copy = (text) => ({
    done: false,
    async run() {
        try {
            await navigator.clipboard.writeText(text);
        } catch {
            return;
        }
        this.done = true;
        setTimeout(() => { this.done = false; }, 1800);
    },
});

/** Paparan contoh sahaja. Tukar kepada elemen <audio> apabila rakaman sebenar tersedia. */
export const voice = (seconds) => ({
    playing: false, progress: 0, frame: 0,
    get clock() {
        return '0:' + String(Math.ceil(seconds * (1 - this.progress))).padStart(2, '0');
    },
    toggle() {
        this.playing = ! this.playing;
        cancelAnimationFrame(this.frame);
        if (! this.playing) return;
        let last = performance.now();
        const tick = (now) => {
            this.progress += (now - last) / 1000 / seconds;
            last = now;
            if (this.progress >= 1) {
                this.progress = 0;
                this.playing = false;
                return;
            }
            this.frame = requestAnimationFrame(tick);
        };
        this.frame = requestAnimationFrame(tick);
    },
});

export const buybar = () => ({
    on: false,
    init() {
        const hero = document.querySelector('[data-hero]');
        if (hero) new IntersectionObserver(([entry]) => { this.on = ! entry.isIntersecting; }).observe(hero);
    },
});
