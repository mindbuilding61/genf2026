(() => {
    function init() {
        document.querySelectorAll('[data-genf-hero]').forEach(hero => {
            const slides = [...hero.querySelectorAll('[data-hero-slide]')];
            if (slides.length < 2) return;
            let index = 0;
            const controls = hero.querySelector('.genf-hero__controls');
            const status = hero.querySelector('[data-hero-status]');
            function show(next) {
                index = (next + slides.length) % slides.length;
                slides.forEach((slide, i) => { slide.hidden = i !== index; });
                status.textContent = (index + 1) + ' / ' + slides.length;
            }
            hero.querySelector('[data-hero-prev]').addEventListener('click', () => show(index - 1));
            hero.querySelector('[data-hero-next]').addEventListener('click', () => show(index + 1));
            show(0);
            controls.hidden = false;
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
