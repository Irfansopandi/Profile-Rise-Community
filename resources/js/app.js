import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Navbar scroll transition & auto-hide past Hero Explore button
    const navbar = document.getElementById('main-navbar');
    let lastScrollY = window.scrollY;
    const handleScroll = () => {
        if (!navbar) return;
        const currentY = window.scrollY;
        const isTransparentPage = navbar.dataset.transparent === 'true';

        if (currentY > 36) {
            navbar.classList.add('bg-[#101828]/90', 'shadow-lg', 'backdrop-blur-md');
            if (isTransparentPage) {
                navbar.classList.remove('bg-transparent');
            }
        } else if (isTransparentPage) {
            navbar.classList.remove('bg-[#101828]/90', 'shadow-lg', 'backdrop-blur-md');
            navbar.classList.add('bg-transparent');
        }

        if (currentY > 320 && currentY > lastScrollY) {
            navbar.classList.add('-translate-y-full');
        } else {
            navbar.classList.remove('-translate-y-full');
        }
        lastScrollY = currentY;
    };
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });

    // 2. Mobile hamburger menu toggle
    const menuBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', !isHidden);
            menuBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        });
    }

    // 3. Hero subtle fade carousel (if multiple slides exist)
    const slides = document.querySelectorAll('[data-hero-slide]');
    const indicators = document.querySelectorAll('[data-hero-indicator]');
    if (slides.length > 1) {
        let current = 0;
        const showSlide = (idx) => {
            slides.forEach((s, i) => {
                s.classList.toggle('opacity-100', i === idx);
                s.classList.toggle('opacity-0', i !== idx);
            });
            indicators.forEach((ind, i) => {
                ind.classList.toggle('text-[#FED804]', i === idx);
                ind.classList.toggle('font-bold', i === idx);
                ind.classList.toggle('text-white/60', i !== idx);
            });
            current = idx;
        };
        indicators.forEach((ind, i) => {
            ind.addEventListener('click', () => showSlide(i));
        });
        setInterval(() => {
            showSlide((current + 1) % slides.length);
        }, 6000);
    }

    // 4. Reveal-on-scroll & Counter animation
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealEls = document.querySelectorAll('.reveal-section');
    const counterEls = document.querySelectorAll('[data-counter-target]');

    const animateCounter = (el) => {
        if (el.dataset.counted === 'true') return;
        el.dataset.counted = 'true';
        const target = parseInt(el.dataset.counterTarget || '0', 10);
        const suffix = el.dataset.counterSuffix || '';
        if (prefersReducedMotion || target <= 0) {
            el.textContent = target.toLocaleString('id-ID') + suffix;
            return;
        }
        const duration = 900;
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const currentVal = Math.round(eased * target);
            el.textContent = currentVal.toLocaleString('id-ID') + suffix;
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };
        requestAnimationFrame(step);
    };

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-visible'));
        counterEls.forEach((el) => animateCounter(el));
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        entry.target.querySelectorAll('[data-counter-target]').forEach(animateCounter);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 }
        );
        revealEls.forEach((el) => observer.observe(el));
        counterEls.forEach((el) => animateCounter(el));
    }

    // 5. Rise Identity editorial tabs (Filosofi Logo, Visi & Misi, Values, Development, Journey & Culture)
    const tabButtons = document.querySelectorAll('[data-rise-tab]');
    const tabPanels = document.querySelectorAll('[data-rise-panel]');
    if (tabButtons.length > 0 && tabPanels.length > 0) {
        tabButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.riseTab;
                tabButtons.forEach((b) => {
                    const isActive = b.dataset.riseTab === target;
                    b.classList.toggle('bg-[#101828]', isActive);
                    b.classList.toggle('text-[#FED804]', isActive);
                    b.classList.toggle('bg-white', !isActive);
                    b.classList.toggle('text-slate-600', !isActive);
                    b.classList.toggle('hover:text-[#101828]', !isActive);
                    b.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });
                tabPanels.forEach((panel) => {
                    panel.classList.toggle('hidden', panel.dataset.risePanel !== target);
                });
            });
        });
    }
});
