(function () {
    // Carousel: geser per kartu
    var carousel = document.getElementById('deal-carousel');
    document.querySelectorAll('[data-scroll]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!carousel) return;
            var step = carousel.querySelector('.card').offsetWidth + 20;
            carousel.scrollBy({ left: step * Number(btn.dataset.scroll), behavior: 'smooth' });
        });
    });

    // Tab produk
    var tabs = document.querySelectorAll('.tab');
    var panels = document.querySelectorAll('.tab-panel');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) { t.classList.toggle('active', t === tab); });
            panels.forEach(function (p) { p.hidden = p.dataset.panel !== tab.dataset.tab; });
        });
    });

    // Tombol kembali ke atas
    var top = document.getElementById('to-top');
    if (top) {
        window.addEventListener('scroll', function () { top.hidden = window.scrollY < 400; });
        top.addEventListener('click', function () { window.scrollTo({ top: 0 }); });
    }
})();