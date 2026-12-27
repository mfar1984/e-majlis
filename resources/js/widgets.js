import { calm } from './motion';

const FILM = 15;

/** Hero: [langkah, tempoh ms] untuk satu jenis majlis. Jumlahnya sama dengan animasi "maju" dalam CSS. */
const TIMELINE = [[0, 700], [1, 1700], [2, 900], [3, 1200], [4, 300], [5, 3600]];

/** Imbas, tangkap, cetak. Kemudian bertukar kepada jenis majlis seterusnya. */
export const stage = (total) => ({
    at: 0, step: 5, shape: 'petal', playing: false, ready: false, visible: true, timer: null, beat: 0,
    init() {
        this.dress(0);
        if (calm()) return;
        this.ready = this.playing = true;
        new IntersectionObserver(([entry]) => {
            this.visible = entry.isIntersecting;
            this.run();
        }).observe(this.$el);
    },
    /** Pakaikan warna, bentuk taburan dan gambar untuk majlis ini, dan muatkan gambar majlis berikutnya. */
    dress(index) {
        const tab = this.$root.querySelectorAll('.tabs button')[index];
        const { accent, soft, shape } = tab.dataset;
        tab.parentElement.scrollTo({ left: tab.offsetLeft - 20, behavior: calm() ? 'auto' : 'smooth' });
        this.at = index;
        this.shape = shape;
        document.documentElement.style.setProperty('--accent', accent);
        document.documentElement.style.setProperty('--soft', soft);
        [index, (index + 1) % total].forEach((n) => this.$root.querySelectorAll('.stage-arch, .stage-side, .stage-shot, .stage-cam').forEach((layer) => {
            const image = layer.querySelectorAll('img')[n];
            if (image.dataset.src) image.src = image.dataset.src;
            delete image.dataset.src;
        }));
    },
    run() {
        clearTimeout(this.timer);
        const moving = this.playing && this.visible;
        this.$root.dataset.lari = moving && this.beat === 0 ? 'ya' : moving ? this.$root.dataset.lari : '';
        if (! moving) return;
        const [step, ms] = TIMELINE[this.beat];
        this.step = step;
        this.timer = setTimeout(() => {
            this.beat = (this.beat + 1) % TIMELINE.length;
            if (this.beat === 0) this.dress((this.at + 1) % total);
            this.run();
        }, ms);
    },
    choose(index) {
        this.dress(index);
        this.beat = 0;
        this.step = 5;
        this.run();
    },
    toggle() {
        this.playing = ! this.playing;
        this.run();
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
