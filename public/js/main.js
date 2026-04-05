// бургер
const burger = document.querySelector('.burger');
const nav = document.querySelector('.nav');
const act = document.querySelector('.act');

if (burger && nav && act) {
    burger.addEventListener('click', () => {
        nav.classList.toggle('active');
        act.classList.toggle('active');
    });

    [...document.querySelectorAll('.nav a'), ...document.querySelectorAll('.act a')].forEach(link => {
        link.addEventListener('click', () => {
            nav.classList.remove('active');
            act.classList.remove('active');
        });
    });
}

// слайдер
let currentSlide = 0;
const slides = document.querySelector('.slides');
const slideItems = document.querySelectorAll('.slide');
const totalSlides = slideItems.length;
const nextBtn = document.querySelector('.next');
const prevBtn = document.querySelector('.prev');

function showSlide(index) {
    if (!slides || !totalSlides) return;

    if (index >= totalSlides) currentSlide = 0;
    else if (index < 0) currentSlide = totalSlides - 1;
    else currentSlide = index;

    slides.style.transform = `translateX(-${currentSlide * 100}%)`;
}

if (nextBtn) nextBtn.addEventListener('click', () => showSlide(currentSlide + 1));
if (prevBtn) prevBtn.addEventListener('click', () => showSlide(currentSlide - 1));

if (slides && totalSlides > 1) {
    setInterval(() => showSlide(currentSlide + 1), 4000);
}

// аккордеон
document.querySelectorAll('.acc-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        btn.closest('.acc-item').classList.toggle('on');
    });
});

// модалка через 10 секунд
const modal = document.querySelector('.modal');
const modalClose = document.querySelector('.modal-close');
if (modal) {
    setTimeout(() => {
        modal.classList.remove('hidden');
    }, 10000);
}
if (modalClose) {
    modalClose.addEventListener('click', () => modal.classList.add('hidden'));
}

if (modal) {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
}





