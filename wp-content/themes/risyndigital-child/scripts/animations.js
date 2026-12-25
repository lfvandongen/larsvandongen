// Rows get .visible once they scroll into view.
(() => {
    const check = () => {
        document.querySelectorAll('.row:not(.visible)').forEach((row) => {
            if (row.getBoundingClientRect().top < innerHeight - 100) {
                row.classList.add('visible');
            }
        });
    };
    addEventListener('scroll', check, { passive: true });
    addEventListener('resize', check, { passive: true });
    check();
})();
