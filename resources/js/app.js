import { createIcons, icons } from 'lucide';

createIcons({ icons });

const menuToggle = document.querySelector('#menu-toggle');
const mobileMenu = document.querySelector('#mobile-menu');

if (menuToggle && mobileMenu) {
    menuToggle.addEventListener('click', () => {
        const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
        menuToggle.setAttribute('aria-expanded', String(!isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Open menu' : 'Close menu');
        mobileMenu.classList.toggle('hidden', isOpen);
    });
}

const siteHeader = document.querySelector('[data-site-header]');

if (siteHeader?.dataset.transparentNav === 'true') {
    const updateHeaderOnScroll = () => {
        siteHeader.classList.toggle('is-scrolled', window.scrollY > 24);
    };

    updateHeaderOnScroll();
    window.addEventListener('scroll', updateHeaderOnScroll, { passive: true });
}

document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Delete this hero slide?')) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const passwordInput = document.getElementById(toggle.getAttribute('aria-controls'));
    if (!passwordInput) return;

    toggle.addEventListener('click', () => {
        const shouldReveal = passwordInput.type === 'password';
        passwordInput.type = shouldReveal ? 'text' : 'password';
        toggle.textContent = shouldReveal ? 'Hide' : 'Show';
        toggle.setAttribute('aria-label', shouldReveal ? 'Hide password' : 'Show password');
        toggle.setAttribute('aria-pressed', String(shouldReveal));
    });
});

const heroCarousel = document.querySelector('[data-hero-carousel]');

if (heroCarousel) {
    const slides = [...heroCarousel.querySelectorAll('[data-hero-slide]')];
    const dots = [...heroCarousel.querySelectorAll('[data-hero-dot]')];

    if (slides.length > 1) {
        let activeIndex = 0;
        let isPlaying = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let autoplayTimer;
        const toggle = heroCarousel.querySelector('[data-hero-toggle]');

        const showSlide = (index) => {
            activeIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === activeIndex;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', String(!isActive));
            });

            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === activeIndex;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-current', String(isActive));
            });
        };

        heroCarousel.querySelector('[data-hero-prev]')?.addEventListener('click', () => showSlide(activeIndex - 1));
        heroCarousel.querySelector('[data-hero-next]')?.addEventListener('click', () => showSlide(activeIndex + 1));
        dots.forEach((dot) => {
            dot.addEventListener('click', () => showSlide(Number(dot.dataset.heroDot)));
        });

        const updateAutoplay = () => {
            window.clearInterval(autoplayTimer);

            if (isPlaying) {
                autoplayTimer = window.setInterval(() => showSlide(activeIndex + 1), 6000);
            }

            if (toggle) {
                toggle.textContent = isPlaying ? toggle.dataset.labelPause : toggle.dataset.labelPlay;
                toggle.setAttribute('aria-label', toggle.textContent);
                toggle.setAttribute('aria-pressed', String(isPlaying));
            }
        };

        toggle?.addEventListener('click', () => {
            isPlaying = !isPlaying;
            updateAutoplay();
        });
        updateAutoplay();
    }
}

const counters = document.querySelectorAll('[data-counter]');

if ('IntersectionObserver' in window && counters.length) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;

            const element = entry.target;
            const target = Number(element.dataset.counter);
            const suffix = element.dataset.suffix || '';
            const duration = 900;
            const startedAt = performance.now();

            const tick = (now) => {
                const progress = Math.min((now - startedAt) / duration, 1);
                element.textContent = `${Math.round(target * progress)}${suffix}`;
                if (progress < 1) requestAnimationFrame(tick);
            };

            requestAnimationFrame(tick);
            observer.unobserve(element);
        });
    }, { threshold: 0.35 });

    counters.forEach((counter) => observer.observe(counter));
}

const bindValidatedForm = (formId, confirmationId) => {
    const form = document.querySelector(formId);
    if (!form) return;

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        let valid = true;
        form.querySelectorAll('[required]').forEach((field) => {
            const isValid = field.checkValidity();
            field.classList.toggle('invalid', !isValid);
            field.setAttribute('aria-invalid', String(!isValid));
            if (!isValid) valid = false;
        });

        if (!valid) {
            form.querySelector('[aria-invalid="true"]')?.focus();
            return;
        }

        form.reset();
        const confirmation = document.querySelector(confirmationId);
        if (confirmation) confirmation.classList.remove('hidden');
    });
};

bindValidatedForm('#volunteer-form', '#volunteer-confirmation');
bindValidatedForm('#contact-form', '#contact-confirmation');

document.querySelectorAll('.news-filter').forEach((button) => {
    button.addEventListener('click', () => {
        const filter = button.dataset.filter;

        document.querySelectorAll('.news-filter').forEach((item) => {
            item.classList.remove('bg-teal-700', 'text-white');
            item.classList.add('border', 'border-gray-200', 'bg-white', 'text-gray-700');
        });
        button.classList.remove('border', 'border-gray-200', 'bg-white', 'text-gray-700');
        button.classList.add('bg-teal-700', 'text-white');

        document.querySelectorAll('.news-story').forEach((story) => {
            story.classList.toggle('hidden', filter !== 'all' && story.dataset.category !== filter);
        });
    });
});
