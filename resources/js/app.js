import './bootstrap';
import 'aos/dist/aos.css';
import AOS from 'aos';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Swup from 'swup';

gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const navbar = document.getElementById('main-navbar');
    const menuBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    let lastScrollY = window.scrollY;
    let heroTimerId = null;
    let gsapCtx = null;
    let gsapMm = null;

    // 1. Sticky Navbar scroll transition & auto-hide past Hero Explore button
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
        } else {
            navbar.classList.add('bg-[#101828]', 'shadow-md');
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
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', !isHidden);
            menuBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        });
    }

    // Sync navbar transparent state & active link highlight
    const syncNavbarState = (targetUrl = window.location.href) => {
        if (!navbar) return;
        let path = window.location.pathname.replace(/\/+$/, '') || '/';
        try {
            path = new URL(targetUrl, window.location.origin).pathname.replace(/\/+$/, '') || '/';
        } catch {
            // Fallback to current pathname
        }
        const isHome = path === '/' || path === '/beranda';

        navbar.dataset.transparent = isHome ? 'true' : 'false';
        navbar.classList.remove('-translate-y-full');

        if (isHome) {
            navbar.classList.remove('bg-[#101828]', 'shadow-md');
        } else {
            navbar.classList.remove('bg-transparent', 'bg-[#101828]/90', 'backdrop-blur-md');
            navbar.classList.add('bg-[#101828]', 'shadow-md');
        }

        // Update active link styles in desktop & mobile menus
        navbar.querySelectorAll('nav a[href], #mobile-menu a[href]').forEach((link) => {
            if (link.closest('div.pt-2') || link.classList.contains('rounded-full')) return;
            try {
                const linkPath = new URL(link.href, window.location.origin).pathname.replace(/\/+$/, '') || '/';
                const isActive =
                    linkPath === path ||
                    (linkPath === '/' && isHome) ||
                    (linkPath !== '/' && path.startsWith(linkPath + '/'));

                if (link.closest('#mobile-menu')) {
                    link.classList.toggle('bg-white/10', isActive);
                    link.classList.toggle('text-[#FED804]', isActive);
                    link.classList.toggle('text-white', !isActive);
                } else {
                    link.classList.toggle('text-[#FED804]', isActive);
                    link.classList.toggle('font-semibold', isActive);
                    link.classList.toggle('text-white/90', !isActive);
                }
            } catch {
                // Ignore invalid URLs
            }
        });

        if (mobileMenu && menuBtn) {
            mobileMenu.classList.add('hidden');
            menuBtn.setAttribute('aria-expanded', 'false');
        }

        lastScrollY = window.scrollY;
        if (isHome) {
            handleScroll();
        }
    };

    // 3. Hero subtle fade carousel
    const initHeroCarousel = () => {
        if (heroTimerId) {
            clearInterval(heroTimerId);
            heroTimerId = null;
        }
        const slides = document.querySelectorAll('[data-hero-slide]');
        const indicators = document.querySelectorAll('[data-hero-indicator]');
        if (slides.length <= 1) return;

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
        heroTimerId = setInterval(() => {
            showSlide((current + 1) % slides.length);
        }, 6000);
    };

    // 4. Counter animation
    const initCounters = () => {
        const counterEls = document.querySelectorAll('[data-counter-target]');
        counterEls.forEach((el) => {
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
        });
    };

    let onProgramPopstate = null;

    // 4b. Client-side search & card-only animated category switching on Programs page
    const initProgramSearch = () => {
        const searchInput = document.querySelector('[data-program-search]');
        const resultsContainer = document.querySelector('[data-program-results]');
        const catLinks = Array.from(document.querySelectorAll('[data-program-cat-link]'));
        if (!resultsContainer && !searchInput) return;

        const applyFilter = () => {
            const grid = resultsContainer?.querySelector('[data-programs-grid]');
            const countEl = document.querySelector('[data-program-count]');
            const emptyState = resultsContainer?.querySelector('[data-program-empty-search]');
            if (!grid) {
                if (countEl) countEl.textContent = '0';
                return;
            }

            const rows = Array.from(grid.querySelectorAll('[data-program-row]'));
            const slots = Array.from(grid.querySelectorAll('[data-program-slot]'));
            const query = (searchInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            slots.forEach((slot) => {
                const haystack = slot.dataset.searchText || '';
                const matched = query === '' || haystack.includes(query);
                slot.classList.toggle('hidden', !matched);
                if (matched) visibleCount++;
            });

            rows.forEach((row) => {
                const hasVisibleSlot = row.querySelector('[data-program-slot]:not(.hidden)') !== null;
                row.classList.toggle('hidden', !hasVisibleSlot);
            });

            if (countEl) {
                countEl.textContent = String(visibleCount);
            }
            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
            grid.classList.toggle('hidden', visibleCount === 0);
        };

        if (searchInput) {
            searchInput.addEventListener('input', applyFilter);
        }

        const updateActiveCategoryUI = (activeCatValue) => {
            catLinks.forEach((link) => {
                const isActive = (link.dataset.categoryValue || '') === activeCatValue;
                const dot = link.querySelector('[data-cat-dot]');

                link.classList.toggle('bg-[#0B2559]', isActive);
                link.classList.toggle('font-bold', isActive);
                link.classList.toggle('text-white', isActive);
                link.classList.toggle('shadow-sm', isActive);

                link.classList.toggle('font-semibold', !isActive);
                link.classList.toggle('text-slate-600', !isActive);
                link.classList.toggle('hover:bg-white/80', !isActive);
                link.classList.toggle('hover:text-[#101828]', !isActive);

                if (dot) {
                    dot.classList.toggle('hidden', !isActive);
                }
            });

            if (searchInput) {
                searchInput.placeholder = activeCatValue
                    ? `Cari program di kategori ${activeCatValue}...`
                    : 'Cari program...';
            }
        };

        const loadCategoryResults = async (url, activeCatValue, pushHistory = true) => {
            if (!resultsContainer) return;

            try {
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) {
                    window.location.href = url;
                    return;
                }
                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextResults = doc.querySelector('[data-program-results]');
                if (!nextResults) {
                    window.location.href = url;
                    return;
                }

                resultsContainer.innerHTML = nextResults.innerHTML;
                updateActiveCategoryUI(activeCatValue);

                if (pushHistory) {
                    window.history.pushState({ programUrl: url, category: activeCatValue }, '', url);
                }

                if (window.lucide) {
                    window.lucide.createIcons();
                }

                // Clear AOS attributes on swapped cards and animate ONLY the cards smoothly
                const swappedSlots = Array.from(resultsContainer.querySelectorAll('[data-program-slot]'));
                swappedSlots.forEach((slot) => {
                    slot.removeAttribute('data-aos');
                    slot.removeAttribute('data-aos-duration');
                    slot.removeAttribute('data-aos-delay');
                    slot.classList.remove('aos-init', 'aos-animate');
                });

                applyFilter();

                const visibleSlots = swappedSlots.filter((slot) => !slot.classList.contains('hidden'));
                if (!prefersReducedMotion && visibleSlots.length > 0) {
                    gsap.fromTo(
                        visibleSlots,
                        { opacity: 0, y: 18 },
                        {
                            opacity: 1,
                            y: 0,
                            duration: 0.6,
                            stagger: 0.08,
                            ease: 'power2.out',
                            clearProps: 'transform,opacity',
                        }
                    );
                }
            } catch {
                window.location.href = url;
            }
        };

        catLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                e.preventDefault();
                loadCategoryResults(link.href, link.dataset.categoryValue || '', true);
            });
        });

        if (onProgramPopstate) {
            window.removeEventListener('popstate', onProgramPopstate);
        }
        onProgramPopstate = () => {
            const currentUrl = window.location.href;
            if (!document.querySelector('[data-program-results]')) return;
            const params = new URL(currentUrl).searchParams;
            loadCategoryResults(currentUrl, params.get('category') || '', false);
        };
        window.addEventListener('popstate', onProgramPopstate);
    };

    // 4c. Team page error banner dismiss & detail page blur loading reveal
    const initTeamDivisions = () => {
        const errorBanner = document.querySelector('[data-team-error]');
        const errorClose = document.querySelector('[data-team-error-close]');
        if (errorBanner && errorClose) {
            errorClose.addEventListener('click', () => {
                errorBanner.classList.add('hidden');
            });
        }

        const stage = document.querySelector('[data-team-detail-stage]');
        const overlay = stage?.querySelector('[data-team-detail-overlay]');
        if (!stage || !overlay) return;

        const revealContent = () => {
            overlay.classList.add('opacity-0', 'pointer-events-none');
            overlay.setAttribute('aria-hidden', 'true');
            window.setTimeout(() => {
                overlay.classList.add('hidden');
            }, prefersReducedMotion ? 0 : 300);
        };

        if (prefersReducedMotion) {
            revealContent();
            return;
        }

        const images = Array.from(stage.querySelectorAll('img')).filter((img) => !img.complete);
        const minWait = new Promise((resolve) => window.setTimeout(resolve, 380));
        const imagesWait =
            images.length === 0
                ? Promise.resolve()
                : Promise.race([
                      Promise.all(
                          images.map(
                              (img) =>
                                  new Promise((resolve) => {
                                      img.addEventListener('load', resolve, { once: true });
                                      img.addEventListener('error', resolve, { once: true });
                                  })
                          )
                      ),
                      new Promise((resolve) => window.setTimeout(resolve, 1200)),
                  ]);

        Promise.all([minWait, imagesWait]).then(revealContent);
    };

    // 4d. Contact page FAQ accordion
    const initContactFaq = () => {
        const faqRoot = document.querySelector('[data-contact-faq]');
        if (!faqRoot) return;

        const buttons = Array.from(faqRoot.querySelectorAll('[data-faq-btn]'));
        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const panelId = btn.getAttribute('aria-controls');
                const panel = panelId ? document.getElementById(panelId) : null;
                const icon = btn.querySelector('[data-faq-icon]');
                if (!panel) return;

                const isOpen = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                panel.classList.toggle('hidden', isOpen);
                icon?.classList.toggle('rotate-180', !isOpen);
            });
        });
    };

    // 4e. Program detail tabs (Deskripsi / Benefit) & checkout loading state
    const initProgramDetailTabs = () => {
        const tabs = Array.from(document.querySelectorAll('[data-program-tab]'));
        const panels = Array.from(document.querySelectorAll('[data-program-tabpanel]'));
        if (tabs.length > 0 && panels.length > 0) {
            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const target = tab.dataset.programTab;

                    tabs.forEach((t) => {
                        const isActive = t.dataset.programTab === target;
                        t.setAttribute('aria-selected', isActive ? 'true' : 'false');
                        t.classList.toggle('border-[#0B2559]', isActive);
                        t.classList.toggle('font-extrabold', isActive);
                        t.classList.toggle('text-[#101828]', isActive);
                        t.classList.toggle('border-transparent', !isActive);
                        t.classList.toggle('font-semibold', !isActive);
                        t.classList.toggle('text-slate-500', !isActive);
                    });

                    panels.forEach((panel) => {
                        panel.classList.toggle('hidden', panel.dataset.programTabpanel !== target);
                    });
                });
            });
        }

        const checkoutForm = document.querySelector('[data-checkout-form]');
        const checkoutBtn = checkoutForm?.querySelector('[data-checkout-submit]');
        const checkoutLabel = checkoutForm?.querySelector('[data-checkout-label]');
        if (checkoutForm && checkoutBtn) {
            checkoutForm.addEventListener('submit', () => {
                checkoutBtn.disabled = true;
                if (checkoutLabel) {
                    checkoutLabel.textContent = 'Memproses...';
                }
            });
        }

        const copyBtn = document.querySelector('[data-copy-program-link]');
        const copyFeedback = document.querySelector('[data-copy-feedback]');
        if (copyBtn && navigator.clipboard) {
            copyBtn.addEventListener('click', () => {
                const url = copyBtn.dataset.copyProgramLink || window.location.href;
                navigator.clipboard.writeText(url).then(() => {
                    if (copyFeedback) {
                        copyFeedback.classList.remove('hidden');
                        window.setTimeout(() => copyFeedback.classList.add('hidden'), 2000);
                    }
                });
            });
        }
    };

    // 5. Lightweight One-Shot Reveal for Filosofi Logo (Native CSS sticky handles pinning smoothly)
    const initFilosofiStorytelling = () => {
        const filosofiSection = document.querySelector('[data-filosofi-section]');
        if (!filosofiSection || prefersReducedMotion) return;

        const cards = Array.from(filosofiSection.querySelectorAll('[data-filosofi-card]'));
        if (cards.length === 0) return;

        cards.forEach((card) => {
            gsap.from(card, {
                opacity: 0,
                y: 20,
                duration: 0.6,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: card,
                    start: 'top 88%',
                    once: true,
                },
            });
        });
    };

    let journeyMm = null;

    // 5b. Horizontal Scroll for "Dari belajar menjadi berdampak" on Tentang RISE + Parallax Layered Overlap Exit
    const initJourneyHorizontalScroll = () => {
        const outer = document.querySelector('[data-journey-outer]');
        const section = document.querySelector('[data-journey-section]');
        if (!outer || !section) return;

        const spacer = outer.querySelector('[data-journey-spacer]');
        const inner = section.querySelector('[data-journey-inner]');
        const nextSection = document.querySelector('[data-journey-next]');
        const viewport = section.querySelector('[data-journey-viewport]');
        const track = section.querySelector('[data-journey-track]');
        const line = section.querySelector('[data-journey-line]');
        const progressBar = section.querySelector('[data-journey-progress]');
        const counter = section.querySelector('[data-journey-counter]');
        const steps = Array.from(section.querySelectorAll('[data-journey-step]'));
        if (!viewport || !track || steps.length === 0) return;

        const setActiveStep = (activeIdx) => {
            if (counter) {
                counter.textContent = String(activeIdx + 1).padStart(2, '0');
            }
            steps.forEach((stepEl, idx) => {
                const dot = stepEl.querySelector('[data-journey-dot]');
                const title = stepEl.querySelector('[data-journey-title]');
                const isActive = idx === activeIdx;
                const isPassed = idx < activeIdx;

                if (dot) {
                    dot.classList.toggle('bg-[#FED804]', isActive);
                    dot.classList.toggle('border-[#101828]', isActive || isPassed);
                    dot.classList.toggle('text-[#101828]', isActive);
                    dot.classList.toggle('scale-110', isActive);

                    dot.classList.toggle('bg-[#101828]', isPassed);
                    dot.classList.toggle('text-[#FED804]', isPassed);

                    dot.classList.toggle('bg-white', !isActive && !isPassed);
                    dot.classList.toggle('border-slate-300', !isActive && !isPassed);
                    dot.classList.toggle('text-slate-500', !isActive && !isPassed);
                }

                if (title) {
                    title.classList.toggle('text-[#101828]', isActive || isPassed);
                    title.classList.toggle('text-slate-400', !isActive && !isPassed);
                }
            });
        };

        if (prefersReducedMotion) {
            setActiveStep(0);
            return;
        }

        journeyMm = gsap.matchMedia();

        // Desktop: Sticky section glides horizontally across spacer distance,
        // then stays stuck underneath while nextSection ("Apa yang dibawa pulang") rises right over it with parallax recede!
        journeyMm.add('(min-width: 1024px)', () => {
            const getHorizontalSpan = () => {
                const maxTravel = Math.max(0, track.scrollWidth - viewport.clientWidth);
                return Math.max(1000, Math.round(maxTravel * 1.45));
            };

            const syncMetrics = () => {
                if (line && steps.length >= 2) {
                    const firstDot = steps[0].querySelector('[data-journey-dot]');
                    const lastDot = steps[steps.length - 1].querySelector('[data-journey-dot]');
                    if (firstDot && lastDot) {
                        const trackRect = track.getBoundingClientRect();
                        const firstRect = firstDot.getBoundingClientRect();
                        const lastRect = lastDot.getBoundingClientRect();
                        const startX = firstRect.left - trackRect.left + firstRect.width / 2;
                        const endX = lastRect.left - trackRect.left + lastRect.width / 2;
                        line.style.left = `${Math.round(startX)}px`;
                        line.style.width = `${Math.max(0, Math.round(endX - startX))}px`;
                    }
                }

                if (spacer) {
                    spacer.style.height = `${getHorizontalSpan()}px`;
                }
            };

            syncMetrics();

            const getMaxTravel = () => Math.max(0, track.scrollWidth - viewport.clientWidth);

            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: outer,
                    start: 'top top',
                    end: () => `+=${getHorizontalSpan()}`,
                    scrub: 0.65,
                    invalidateOnRefresh: true,
                    onRefresh: syncMetrics,
                    onUpdate: (self) => {
                        const activeIdx = Math.min(
                            steps.length - 1,
                            Math.max(0, Math.round(self.progress * (steps.length - 1)))
                        );
                        setActiveStep(activeIdx);
                    },
                },
            });

            tl.to(
                track,
                {
                    x: () => -getMaxTravel(),
                    ease: 'none',
                    duration: 1,
                },
                0
            );

            if (progressBar) {
                tl.to(
                    progressBar,
                    {
                        scaleX: 1,
                        ease: 'none',
                        duration: 1,
                    },
                    0
                );
            }

            if (nextSection && inner) {
                gsap.to(inner, {
                    y: -36,
                    opacity: 0.35,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: nextSection,
                        start: () => `top ${section.offsetHeight}px`,
                        end: 'top top',
                        scrub: 0.6,
                        invalidateOnRefresh: true,
                    },
                });
            }

            setActiveStep(0);

            return () => {
                if (spacer) {
                    spacer.style.removeProperty('height');
                }
                if (line) {
                    line.style.removeProperty('left');
                    line.style.removeProperty('width');
                }
                setActiveStep(0);
            };
        });

        // Mobile & Tablet: Comfortable horizontal swipe updates active step highlight
        journeyMm.add('(max-width: 1023px)', () => {
            const onHorizontalScroll = () => {
                const maxScroll = Math.max(1, viewport.scrollWidth - viewport.clientWidth);
                const progress = Math.min(1, Math.max(0, viewport.scrollLeft / maxScroll));
                const activeIdx = Math.min(steps.length - 1, Math.round(progress * (steps.length - 1)));
                setActiveStep(activeIdx);
            };

            viewport.addEventListener('scroll', onHorizontalScroll, { passive: true });
            setActiveStep(0);

            return () => {
                viewport.removeEventListener('scroll', onHorizontalScroll);
            };
        });
    };

    // 5c. Subtle Scroll Progress Indicator for "Nilai yang menyatukan kita" on Tentang RISE
    const initValuesProgress = () => {
        const list = document.querySelector('[data-values-list]');
        if (!list) return;

        const items = Array.from(list.querySelectorAll('[data-value-item]'));
        if (items.length === 0) return;

        let currentActive = -1;
        const setActiveValue = (activeIdx) => {
            if (activeIdx === currentActive) return;
            currentActive = activeIdx;
            items.forEach((item, idx) => {
                const num = item.querySelector('[data-value-num]');
                if (!num) return;
                const isActive = idx === activeIdx;
                num.classList.toggle('border-[#FED804]', isActive);
                num.classList.toggle('text-[#D99B06]', isActive);
                num.classList.toggle('border-slate-200', !isActive);
                num.classList.toggle('text-[#101828]/60', !isActive);
            });
        };

        const updateDominantValue = () => {
            const focusY = window.innerHeight * 0.48;
            let bestIdx = 0;
            let bestDist = Infinity;

            items.forEach((item, idx) => {
                const rect = item.getBoundingClientRect();
                const centerY = rect.top + rect.height / 2;
                const dist = Math.abs(centerY - focusY);
                if (dist < bestDist) {
                    bestDist = dist;
                    bestIdx = idx;
                }
            });

            setActiveValue(bestIdx);
        };

        setActiveValue(0);

        ScrollTrigger.create({
            trigger: list,
            start: 'top 90%',
            end: 'bottom 10%',
            onUpdate: updateDominantValue,
            onEnter: updateDominantValue,
            onEnterBack: updateDominantValue,
            onLeaveBack: () => setActiveValue(0),
            invalidateOnRefresh: true,
        });
    };

    let aosInitialized = false;

    const prepareAosTargets = () => {
        if (prefersReducedMotion) return;

        const swupContainer = document.getElementById('swup') || document.body;
        const swupTop = swupContainer.getBoundingClientRect().top;
        const foldLimit = window.innerHeight * 0.96;
        const isAboveInitialFold = (el) => el.getBoundingClientRect().top - swupTop < foldLimit;

        swupContainer.querySelectorAll('[data-aos-dynamic]').forEach((el) => {
            el.removeAttribute('data-aos-dynamic');
            el.removeAttribute('data-aos');
            el.removeAttribute('data-aos-duration');
            el.removeAttribute('data-aos-delay');
            el.classList.remove('aos-init', 'aos-animate', 'rise-aos-img');
        });

        // Keep card grid items untouched by AOS
        const gridCardItems = new Set();
        swupContainer.querySelectorAll('section .grid').forEach((grid) => {
            if (grid.closest('[data-filosofi-section]')) return;
            const items = grid.querySelectorAll(':scope > article, :scope > a, :scope > div.rounded-2xl, :scope > div.rounded-xl');
            if (items.length < 2) return;
            items.forEach((item) => gridCardItems.add(item));
        });

        const isInsideCard = (el) => {
            let cur = el;
            while (cur && cur !== swupContainer) {
                if (gridCardItems.has(cur)) return true;
                cur = cur.parentElement;
            }
            return false;
        };

        const sections = swupContainer.querySelectorAll('section');
        sections.forEach((section) => {
            if (
                section.classList.contains('site-hero') ||
                section.hasAttribute('data-filosofi-section') ||
                section.hasAttribute('data-journey-section')
            ) {
                return;
            }

            // 1. Calm AOS scroll-in for headings & text blocks (including card titles/descriptions, excluding counters, nav & horizontal journey track)
            const textTargets = Array.from(
                section.querySelectorAll(
                    'h1, h2, h3, p, blockquote, ol > li, ul[data-aos-list] > li, .divide-y > div, .border-l-2, .rise-editorial-item, a.group, a.inline-flex'
                )
            ).filter((el) => {
                if (el.closest('nav')) return false;
                if (el.closest('[data-no-aos]')) return false;
                if (el.closest('[data-journey-track]')) return false;
                if (el.closest('[data-programs-grid], [data-news-grid]')) return false;
                if (el.closest('[data-counter-target]') || el.querySelector('[data-counter-target]')) return false;
                const parentItem = el.closest('ol > li, ul[data-aos-list] > li, .divide-y > div, .border-l-2, .rise-editorial-item');
                if (parentItem && parentItem !== el) return false;
                if (isAboveInitialFold(el)) return false;
                return true;
            });

            const textGroups = new Map();
            textTargets.forEach((el) => {
                const cardItem = Array.from(gridCardItems).find((card) => card.contains(el));
                const groupRoot =
                    cardItem ||
                    el.closest('ol, ul[data-aos-list], .divide-y, .grid, .lg\\:col-span-6, .lg\\:col-span-5, .lg\\:col-span-7, .lg\\:col-span-8, .lg\\:col-span-4, .lg\\:col-span-3, .flex.flex-col, .flex.flex-wrap') ||
                    section;
                if (!textGroups.has(groupRoot)) {
                    textGroups.set(groupRoot, []);
                }
                textGroups.get(groupRoot).push(el);
            });

            textGroups.forEach((els, groupRoot) => {
                const isCard = gridCardItems.has(groupRoot);
                const cardSiblingIdx = isCard && groupRoot.parentElement
                    ? Array.from(groupRoot.parentElement.children).indexOf(groupRoot)
                    : 0;

                els.forEach((el, idx) => {
                    const rawDelay = isCard ? cardSiblingIdx * 100 + idx * 100 : idx * 150;
                    const delay = Math.min(rawDelay, 450);
                    el.setAttribute('data-aos-dynamic', 'true');
                    el.setAttribute('data-aos', 'fade-up');
                    el.setAttribute('data-aos-duration', '1300');
                    if (delay > 0) {
                        el.setAttribute('data-aos-delay', String(delay));
                    }
                });
            });

            // 2. Calm AOS scroll-in for images (cards, standalone, & collage, excluding decorative watermarks, program & news cards)
            const imageTargets = Array.from(section.querySelectorAll('img')).filter((img) => {
                if (img.closest('[data-programs-grid], [data-news-grid]')) return false;
                if (img.closest('[data-no-aos]')) return false;
                if (img.closest('.pointer-events-none, [aria-hidden="true"]')) return false;
                if (isAboveInitialFold(img)) return false;
                return true;
            });

            const imgGroups = new Map();
            imageTargets.forEach((img) => {
                const cardGrid = Array.from(gridCardItems).find((card) => card.contains(img))?.parentElement;
                const groupRoot =
                    cardGrid ||
                    img.closest('.lg\\:col-span-6, .lg\\:col-span-5, .lg\\:col-span-4, .relative.pb-10') ||
                    img.parentElement ||
                    section;
                if (!imgGroups.has(groupRoot)) {
                    imgGroups.set(groupRoot, []);
                }
                imgGroups.get(groupRoot).push(img);
            });

            imgGroups.forEach((imgs) => {
                const isCardGrid = imgs.some((img) => isInsideCard(img));
                const step = isCardGrid ? 150 : 200;

                imgs.forEach((img, idx) => {
                    const delay = Math.min(idx * step, 400);
                    img.classList.add('rise-aos-img');
                    img.setAttribute('data-aos-dynamic', 'true');
                    img.setAttribute('data-aos', 'fade-up');
                    img.setAttribute('data-aos-duration', '1500');
                    if (delay > 0) {
                        img.setAttribute('data-aos-delay', String(delay));
                    }
                });
            });
        });

        if (!aosInitialized) {
            AOS.init({
                offset: 100,
                duration: 1300,
                easing: 'ease-in-out-sine',
                once: true,
                mirror: false,
                anchorPlacement: 'top-bottom',
                startEvent: 'DOMContentLoaded',
                disable: () => prefersReducedMotion,
            });
            aosInitialized = true;
        } else {
            AOS.refreshHard();
        }
    };

    const initScrollAnimations = () => {
        if (gsapMm) {
            gsapMm.revert();
            gsapMm = null;
        }
        if (journeyMm) {
            journeyMm.revert();
            journeyMm = null;
        }
        if (gsapCtx) {
            gsapCtx.revert();
            gsapCtx = null;
        }
        ScrollTrigger.getAll().forEach((trigger) => trigger.kill());

        if (prefersReducedMotion) return;

        const swupContainer = document.getElementById('swup') || document.body;

        gsapCtx = gsap.context(() => {
            const swupTop = swupContainer.getBoundingClientRect().top;
            const foldLimit = window.innerHeight * 0.96;
            const isAboveInitialFold = (el) => el.getBoundingClientRect().top - swupTop < foldLimit;

            // Preserve existing card grid animations untouched (skip Filosofi, Program/News cards using AOS, & above-fold grids)
            gsap.utils.toArray('#swup section .grid').forEach((grid) => {
                if (grid.closest('[data-filosofi-section]') || grid.hasAttribute('data-programs-grid') || grid.hasAttribute('data-news-grid')) return;
                const items = grid.querySelectorAll(':scope > article, :scope > a, :scope > div.rounded-2xl, :scope > div.rounded-xl');
                if (items.length < 2) return;
                if (isAboveInitialFold(grid)) return;

                gsap.from(items, {
                    opacity: 0,
                    y: 20,
                    duration: 0.9,
                    stagger: 0.12,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: grid,
                        start: 'top 92%',
                        once: true,
                    },
                });
            });
        }, swupContainer);

        initFilosofiStorytelling();
        initJourneyHorizontalScroll();
        initValuesProgress();
        ScrollTrigger.refresh();
        prepareAosTargets();
    };

    let teamMarqueeObserver = null;
    let teamMarqueeRafId = null;

    const initTeamMarqueeFocus = () => {
        if (teamMarqueeObserver) {
            teamMarqueeObserver.disconnect();
            teamMarqueeObserver = null;
        }
        if (teamMarqueeRafId !== null) {
            window.cancelAnimationFrame(teamMarqueeRafId);
            teamMarqueeRafId = null;
        }

        const viewport = document.querySelector('[data-team-marquee-viewport]');
        if (!viewport) return;

        const items = Array.from(viewport.querySelectorAll('[data-team-marquee-item]'));
        if (items.length === 0) return;

        if (prefersReducedMotion) {
            items.forEach((item) => {
                item.style.setProperty('--mq-scale', '1');
                item.style.setProperty('--mq-opacity', '1');
            });
            return;
        }

        let isViewportVisible = false;

        const updateScales = () => {
            const vpRect = viewport.getBoundingClientRect();
            const vpCenter = vpRect.left + vpRect.width / 2;
            const maxDist = Math.max(vpRect.width * 0.44, 1);

            items.forEach((item) => {
                const rect = item.getBoundingClientRect();
                if (rect.right < vpRect.left - 80 || rect.left > vpRect.right + 80) {
                    item.style.setProperty('--mq-scale', '0.85');
                    item.style.setProperty('--mq-opacity', '0.52');
                    return;
                }

                const itemCenter = rect.left + rect.width / 2;
                const dist = Math.abs(itemCenter - vpCenter);
                const raw = Math.max(0, 1 - dist / maxDist);
                const eased = raw * raw * (3 - 2 * raw);

                const scale = (0.85 + 0.17 * eased).toFixed(4);
                const opacity = (0.52 + 0.48 * eased).toFixed(4);
                item.style.setProperty('--mq-scale', scale);
                item.style.setProperty('--mq-opacity', opacity);
            });
        };

        const tick = () => {
            if (!isViewportVisible) {
                teamMarqueeRafId = null;
                return;
            }
            updateScales();
            teamMarqueeRafId = window.requestAnimationFrame(tick);
        };

        if ('IntersectionObserver' in window) {
            teamMarqueeObserver = new IntersectionObserver(
                (entries) => {
                    isViewportVisible = Boolean(entries[0]?.isIntersecting);
                    if (isViewportVisible && teamMarqueeRafId === null) {
                        teamMarqueeRafId = window.requestAnimationFrame(tick);
                    }
                },
                { threshold: 0.01 }
            );
            teamMarqueeObserver.observe(viewport);
        } else {
            isViewportVisible = true;
            teamMarqueeRafId = window.requestAnimationFrame(tick);
        }
    };

    // Initial page boot
    initHeroCarousel();
    initTeamMarqueeFocus();
    initCounters();
    initProgramSearch();
    initTeamDivisions();
    initContactFaq();
    initProgramDetailTabs();
    initScrollAnimations();
    window.addEventListener(
        'load',
        () => {
            ScrollTrigger.refresh();
            if (aosInitialized) {
                AOS.refresh();
            }
        },
        { once: true }
    );

    // 6. Swup Page Transitions for internal public Blade routes
    if (document.getElementById('swup')) {
        const swup = new Swup({
            containers: ['#swup'],
            ignoreVisit: (url, { el } = {}) => {
                if (el?.hasAttribute('data-no-swup')) return true;
                try {
                    const parsed = new URL(url, window.location.origin);
                    if (parsed.origin !== window.location.origin) return true;
                    return parsed.pathname.startsWith('/join') || parsed.pathname.startsWith('/admin');
                } catch {
                    return true;
                }
            },
        });

        let isTeamCardTransition = false;

        const showTeamLoadError = () => {
            const errorBanner = document.querySelector('[data-team-error]');
            if (errorBanner) {
                errorBanner.classList.remove('hidden');
            }
        };

        swup.hooks.on('visit:start', (visit) => {
            const triggerEl = visit?.trigger?.el;
            const targetEl = triggerEl ? (triggerEl.nodeType === 1 ? triggerEl : triggerEl.parentElement) : null;
            isTeamCardTransition = Boolean(targetEl?.closest?.('[data-team-card]'));

            if (isTeamCardTransition) {
                document.querySelector('[data-team-error]')?.classList.add('hidden');
            }

            try {
                const destPath = new URL(visit?.to?.url || '', window.location.origin).pathname.replace(/\/+$/, '') || '/';
                if (destPath !== '/' && destPath !== '/beranda') {
                    syncNavbarState(visit.to.url);
                }
            } catch {
                // Ignore invalid URLs
            }
        });

        swup.hooks.on('fetch:error', () => {
            if (isTeamCardTransition) {
                showTeamLoadError();
                isTeamCardTransition = false;
            }
        });

        swup.hooks.on('visit:abort', () => {
            if (isTeamCardTransition) {
                showTeamLoadError();
                isTeamCardTransition = false;
            }
        });

        swup.hooks.on('visit:end', () => {
            isTeamCardTransition = false;
        });

        swup.hooks.on('content:replace', () => {
            isTeamCardTransition = false;
            syncNavbarState();
            if (window.lucide) {
                window.lucide.createIcons();
            }
            initHeroCarousel();
            initTeamMarqueeFocus();
            initCounters();
            initProgramSearch();
            initTeamDivisions();
            initContactFaq();
            initProgramDetailTabs();
            initScrollAnimations();
            requestAnimationFrame(() => {
                ScrollTrigger.refresh();
                if (aosInitialized) {
                    AOS.refreshHard();
                }
            });
        });
    }
});
