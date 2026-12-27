export const calm = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

/** Elemen [data-rise] di bawah skrin naik apabila dilihat. Tanpa JS, semuanya sudah kelihatan. */
export function riseOnView() {
    if (calm()) return;

    const watcher = new IntersectionObserver((entries) => entries.filter((e) => e.isIntersecting).forEach((e) => {
        e.target.classList.remove('akan-naik');
        watcher.unobserve(e.target);
    }), { rootMargin: '0px 0px -8% 0px' });

    document.querySelectorAll('[data-rise]').forEach((element) => {
        if (element.getBoundingClientRect().top < innerHeight) return;
        element.classList.add('akan-naik');
        watcher.observe(element);
    });
}

/** Elemen [data-play] mendapat kelas .main semasa kelihatan, dan berhenti apabila keluar skrin. */
export function playOnView() {
    const watcher = new IntersectionObserver((entries) => entries.forEach((e) => e.target.classList.toggle('main', e.isIntersecting)), { threshold: 0.2 });

    document.querySelectorAll('[data-play]').forEach((element) => watcher.observe(element));
}
