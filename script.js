window.addEventListener('load', () => {
    const preloader = document.getElementById('preloader');
    if (preloader) {
        preloader.classList.add('hide');
        setTimeout(() => preloader.remove(), 700);
    }
});

const navbar = document.querySelector('#navbar');
const progress = document.querySelector('#scrollProgress');
const backToTop = document.querySelector('#backToTop');
const menuToggle = document.querySelector('#menuToggle');
const mainNav = document.querySelector('#mainNav');
const cursorGlow = document.querySelector('.cursor-glow');

const handleScrollUi = () => {
    const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
    const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const ratio = scrollHeight > 0 ? (scrollTop / scrollHeight) * 100 : 0;

    if (navbar) navbar.classList.toggle('sticky', scrollTop > 40);
    if (progress) progress.style.width = ratio + '%';
    if (backToTop) backToTop.classList.toggle('show', scrollTop > 500);
};

window.addEventListener('scroll', handleScrollUi);
handleScrollUi();

if (backToTop) {
    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', () => {
        menuToggle.classList.toggle('active');
        mainNav.classList.toggle('open');
    });
}

const slides = document.querySelectorAll('.slide');
let currentSlide = 0;
if (slides.length > 1) {
    setInterval(() => {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 5000);
}

const revealItems = document.querySelectorAll('[data-reveal]');
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.14 });
revealItems.forEach(item => revealObserver.observe(item));

const counters = document.querySelectorAll('.counter');
const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const counter = entry.target;
        const target = +counter.dataset.target;
        let started = false;
        if (counter.dataset.started === 'true') started = true;
        if (started) return;
        counter.dataset.started = 'true';
        let count = 0;
        const step = Math.max(1, Math.ceil(target / 80));
        const update = () => {
            count += step;
            if (count >= target) {
                counter.textContent = target;
            } else {
                counter.textContent = count;
                requestAnimationFrame(update);
            }
        };
        update();
        counterObserver.unobserve(counter);
    });
}, { threshold: 0.5 });
counters.forEach(counter => counterObserver.observe(counter));

const tiltCards = document.querySelectorAll('.tilt-card');
tiltCards.forEach(card => {
    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const rotateY = ((x / rect.width) - 0.5) * 8;
        const rotateX = ((y / rect.height) - 0.5) * -8;
        card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-10px)`;
        card.style.setProperty('--mx', `${x}px`);
        card.style.setProperty('--my', `${y}px`);
    });

    card.addEventListener('mouseleave', () => {
        card.style.transform = '';
    });
});

const magneticButtons = document.querySelectorAll('.magnetic');
magneticButtons.forEach(button => {
    button.addEventListener('mousemove', (e) => {
        const rect = button.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        button.style.transform = `translate(${x * 0.08}px, ${y * 0.08}px)`;
    });
    button.addEventListener('mouseleave', () => {
        button.style.transform = '';
    });
});

const faqItems = document.querySelectorAll('.faq-item');
faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    if (!question) return;
    question.addEventListener('click', () => {
        item.classList.toggle('active');
    });
});

if (cursorGlow && window.innerWidth > 991) {
    window.addEventListener('mousemove', (e) => {
        cursorGlow.style.opacity = '1';
        cursorGlow.style.left = `${e.clientX}px`;
        cursorGlow.style.top = `${e.clientY}px`;
    });
}

const currentPage = location.pathname.split('/').pop() || 'index.php';
document.querySelectorAll('#mainNav a').forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPage) link.classList.add('active');
});


document.querySelectorAll('#mainNav a').forEach(link => {
    link.addEventListener('click', () => {
        if (mainNav) mainNav.classList.remove('open');
        if (menuToggle) menuToggle.classList.remove('active');
    });
});
