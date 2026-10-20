/* slider.js - Slider banner beranda + toggle menu mobile */
document.addEventListener('DOMContentLoaded', function () {

    // ---------- Toggle menu mobile ----------
    var toggle = document.querySelector('.nav-toggle');
    var menu = document.querySelector('.nav-menu');
    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            var isOpen = menu.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(isOpen));
            toggle.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
            toggle.querySelector('i').className = isOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
        });
    }

    // ---------- Slider ----------
    var slider = document.querySelector('.slider');
    if (!slider) return;

    var track = slider.querySelector('.slider-track');
    var slides = slider.querySelectorAll('.slide');
    var dotsWrap = slider.querySelector('.slider-dots');
    var previous = slider.querySelector('.prev');
    var next = slider.querySelector('.next');
    if (slides.length < 2 || !dotsWrap || !previous || !next) return;

    var index = 0;
    var timer = null;

    slides.forEach(function (_, i) {
        var dot = document.createElement('button');
        dot.setAttribute('aria-label', 'Slide ' + (i + 1));
        dot.addEventListener('click', function () { goTo(i); restart(); });
        dotsWrap.appendChild(dot);
    });
    var dots = dotsWrap.querySelectorAll('button');

    function goTo(i) {
        index = (i + slides.length) % slides.length;
        track.style.transform = 'translateX(-' + (index * 100) + '%)';
        dots.forEach(function (d, n) { d.classList.toggle('active', n === index); });
    }

    function restart() {
        clearInterval(timer);
        timer = setInterval(function () { goTo(index + 1); }, 5000);
    }

    previous.addEventListener('click', function () { goTo(index - 1); restart(); });
    next.addEventListener('click', function () { goTo(index + 1); restart(); });

    goTo(0);
    restart();
});