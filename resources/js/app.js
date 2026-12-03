import './bootstrap';

const menuButton = document.querySelector('.menu-toggle');
const nav = document.querySelector('.main-nav');
if (menuButton && nav) {
    menuButton.addEventListener('click', () => {
        const open = nav.classList.toggle('open');
        menuButton.setAttribute('aria-expanded', String(open));
    });
}

const savedTheme = localStorage.getItem('animabr-theme');
if (savedTheme === 'light') document.body.classList.add('light');
document.querySelector('.theme-toggle')?.addEventListener('click', () => {
    document.body.classList.toggle('light');
    localStorage.setItem('animabr-theme', document.body.classList.contains('light') ? 'light' : 'dark');
});

const slides = [...document.querySelectorAll('.hero-slide')];
const dots = [...document.querySelectorAll('.hero-dots i')];
let heroIndex = 0;
function showHero(index) {
    if (!slides.length) return;
    heroIndex = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => slide.classList.toggle('active', i === heroIndex));
    dots.forEach((dot, i) => dot.classList.toggle('active', i === heroIndex));
}
document.querySelector('[data-hero-prev]')?.addEventListener('click', () => showHero(heroIndex - 1));
document.querySelector('[data-hero-next]')?.addEventListener('click', () => showHero(heroIndex + 1));
if (slides.length > 1) window.setInterval(() => showHero(heroIndex + 1), 7000);
