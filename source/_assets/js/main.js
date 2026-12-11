document.addEventListener('DOMContentLoaded', function () {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
        });
    }

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    if (typeof Fancybox !== 'undefined') {
        Fancybox.bind('[data-fancybox]', {});
    }
});

// Lenis 1.x：舊的 smooth／smoothTouch／direction 等參數已移除；用 CSS + stop/start
if (typeof Lenis !== 'undefined') {
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        touchMultiplier: 2,
        autoRaf: true,
    });

    window.lenis = lenis;
}

const mainHeader = document.getElementById('main-header');
const backToTopBtn = document.getElementById('back-to-top');

if (backToTopBtn) {
    backToTopBtn.addEventListener('click', function () {
        if (window.lenis) {
            window.lenis.scrollTo(0);
        } else {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
}

const mobileMenuBtn = document.getElementById('mobile-menu-btn');
const mobileMenuIcon = document.getElementById('mobile-menu-icon');
const navMenu = document.getElementById('nav-menu');
const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');

function setMobileMenuIcon(name) {
    if (!mobileMenuIcon) {
        return;
    }

    mobileMenuIcon.setAttribute('data-lucide', name);
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    if (mobileMenuBtn) {
        mobileMenuBtn.setAttribute('aria-expanded', name === 'x' ? 'true' : 'false');
        mobileMenuBtn.setAttribute('aria-label', name === 'x' ? 'Close menu' : 'Open menu');
    }
}

function lockPageScroll() {
    document.documentElement.classList.add('overflow-hidden');
    document.body.classList.add('overflow-hidden');
    if (window.lenis) {
        window.lenis.stop();
    }
}

function unlockPageScroll() {
    document.documentElement.classList.remove('overflow-hidden');
    document.body.classList.remove('overflow-hidden');
    if (window.lenis) {
        window.lenis.start();
    }
}

function closeMobileMenu() {
    if (!navMenu) {
        return;
    }

    navMenu.classList.add('translate-x-full');
    if (mobileMenuOverlay) {
        mobileMenuOverlay.classList.add('hidden');
    }
    setMobileMenuIcon('menu');
    unlockPageScroll();
}

function openMobileMenu() {
    if (!navMenu) {
        return;
    }

    navMenu.classList.remove('translate-x-full');
    if (mobileMenuOverlay) {
        mobileMenuOverlay.classList.remove('hidden');
    }
    setMobileMenuIcon('x');
    lockPageScroll();
}

function toggleMobileMenu() {
    const isOpen = navMenu && !navMenu.classList.contains('translate-x-full');
    if (isOpen) {
        closeMobileMenu();
    } else {
        openMobileMenu();
    }
}

if (mobileMenuBtn && navMenu) {
    mobileMenuBtn.addEventListener('click', toggleMobileMenu);
    if (mobileMenuOverlay) {
        mobileMenuOverlay.addEventListener('click', closeMobileMenu);
    }
    navMenu.querySelectorAll('a:not(.mobile-dropdown-toggle)').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1200) {
                closeMobileMenu();
            }
        });
    });
}

let resizeTimer;
window.addEventListener('resize', () => {
    if (mainHeader) {
        mainHeader.classList.add('resize-animation-stopper');
    }

    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        if (mainHeader) {
            mainHeader.classList.remove('resize-animation-stopper');
        }
    }, 400);

    if (window.innerWidth >= 1200) {
        closeMobileMenu();
        document.querySelectorAll('.mobile-dropdown.active').forEach((item) => {
            item.classList.remove('active');
            const arrow = item.querySelector('.icon-arrow');
            if (arrow) {
                arrow.classList.remove('rotate-180');
            }
        });
    }
});

document.querySelectorAll('.mobile-dropdown-toggle').forEach((toggle) => {
    toggle.addEventListener('click', function (e) {
        if (window.innerWidth < 1200) {
            e.preventDefault();
            const parent = this.closest('.mobile-dropdown');
            const arrow = this.querySelector('.icon-arrow');

            if (parent) {
                parent.classList.toggle('active');
            }
            if (arrow) {
                arrow.classList.toggle('rotate-180');
            }
        }
    });
});

// ================= Home Hero Slideshow (GSAP Horizontal Stretch) =================
document.addEventListener('DOMContentLoaded', function () {
    const heroSection = document.getElementById('hero');
    const slideshowEl = document.getElementById('hero-slideshow');
    if (!heroSection || !slideshowEl || typeof gsap === 'undefined') {
        return;
    }

    const slides = Array.from(slideshowEl.querySelectorAll('.hero-slide'));
    const slidesInner = slides.map((s) => s.querySelector('.hero-slide-img'));
    const total = slides.length;
    if (total < 2) {
        return;
    }

    const currentEl = document.getElementById('hero-slide-current');
    const progressEl = document.getElementById('hero-slide-progress');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    let current = 0;
    let isAnimating = false;
    let autoplayTimer = null;

    function updateProgress(index) {
        const step = (index % total) + 1;
        if (currentEl) {
            currentEl.textContent = String(step).padStart(2, '0');
        }
        if (progressEl) {
            progressEl.style.width = ((step / total) * 100) + '%';
        }
    }

    function navigate(direction) {
        if (isAnimating) {
            return;
        }
        isAnimating = true;

        const previous = current;
        current =
            direction === 1
                ? (current < total - 1 ? current + 1 : 0)
                : (current > 0 ? current - 1 : total - 1);

        const currentSlide = slides[previous];
        const currentInner = slidesInner[previous];
        const upcomingSlide = slides[current];
        const upcomingInner = slidesInner[current];

        updateProgress(current);

        if (prefersReducedMotion.matches) {
            gsap.set(upcomingSlide, { opacity: 0, yPercent: 0, zIndex: 3, pointerEvents: 'auto' });
            gsap.set(currentSlide, { zIndex: 2 });
            gsap.to(upcomingSlide, {
                opacity: 1,
                duration: 0.6,
                ease: 'power2.out',
                onComplete: () => {
                    gsap.set(currentSlide, { opacity: 0, zIndex: 1, pointerEvents: 'none' });
                    gsap.set(upcomingSlide, { zIndex: 2 });
                    isAnimating = false;
                },
            });
            return;
        }

        gsap
            .timeline({
                defaults: {
                    duration: 1.6,
                    ease: 'power3.inOut',
                },
                onStart: () => {
                    gsap.set(currentSlide, { zIndex: 2, opacity: 1 });
                    gsap.set(upcomingSlide, { zIndex: 3, opacity: 1, pointerEvents: 'auto' });
                },
                onComplete: () => {
                    gsap.set(currentSlide, { opacity: 0, xPercent: 0, zIndex: 1, pointerEvents: 'none' });
                    gsap.set(currentInner, { xPercent: 0, scaleX: 1 });
                    gsap.set(upcomingSlide, { zIndex: 2 });
                    isAnimating = false;
                },
            })
            .addLabel('start', 0)
            .to(
                currentSlide,
                {
                    xPercent: -direction * 100,
                },
                'start'
            )
            .to(
                currentInner,
                {
                    startAt: {
                        transformOrigin: direction === 1 ? '100% 50%' : '0% 50%',
                        scaleX: 1,
                    },
                    scaleX: 2,
                },
                'start'
            )
            .fromTo(
                upcomingSlide,
                {
                    xPercent: direction * 100,
                },
                {
                    xPercent: 0,
                },
                'start'
            )
            .fromTo(
                upcomingInner,
                {
                    transformOrigin: direction === 1 ? '0% 50%' : '100% 50%',
                    xPercent: -direction * 100,
                    scaleX: 2,
                },
                {
                    xPercent: 0,
                    scaleX: 1,
                },
                'start'
            );
    }

    function resetAutoplay() {
        if (autoplayTimer) {
            clearInterval(autoplayTimer);
        }
        autoplayTimer = setInterval(() => {
            navigate(1);
        }, 5000);
    }

    // 滑鼠按住拖曳 / 觸控滑動換圖（不攔截頁面滾輪，避免影響往下瀏覽）
    let pointerDown = false;
    let startX = 0;
    let startY = 0;

    heroSection.addEventListener('pointerdown', (e) => {
        pointerDown = true;
        startX = e.clientX;
        startY = e.clientY;
    });

    window.addEventListener('pointerup', (e) => {
        if (!pointerDown) {
            return;
        }
        pointerDown = false;
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        const absX = Math.abs(dx);
        const absY = Math.abs(dy);

        if (Math.max(absX, absY) > 40) {
            const delta = absX >= absY ? dx : dy;
            navigate(delta < 0 ? 1 : -1);
            resetAutoplay();
        }
    });

    updateProgress(0);
    resetAutoplay();
});

// ================= Home R&D 3-Layer Tent Scroll Assembly =================
document.addEventListener('DOMContentLoaded', function () {
    const orbitSection = document.getElementById('rd-orbit');
    const flyEl = document.getElementById('rd-tent-fly');
    const innerEl = document.getElementById('rd-tent-inner');
    const footprintEl = document.getElementById('rd-tent-footprint');
    if (!orbitSection || !flyEl || !innerEl || !footprintEl) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function updateTentAssembly() {
        if (prefersReducedMotion.matches) {
            flyEl.style.transform = 'translate3d(0, 0, 0)';
            innerEl.style.transform = 'translate3d(0, 0, 0)';
            footprintEl.style.transform = 'translate3d(0, 0, 0)';
            return;
        }

        const rect = orbitSection.getBoundingClientRect();
        const vh = window.innerHeight || 800;
        // 剛進入視窗上半部時 progress = 0（拆開），捲到區塊中後段時 progress = 1（完全疊合）
        const start = vh * 0.55;
        const end = -(rect.height - vh * 0.85);
        const raw = (start - rect.top) / (start - end);
        const progress = Math.max(0, Math.min(1, raw));
        const spread = 1 - progress;
        const maxOffset = window.innerWidth >= 1200 ? 200 : 96;

        flyEl.style.transform = `translate3d(0, ${(-maxOffset * spread).toFixed(2)}px, 0)`;
        innerEl.style.transform = 'translate3d(0, 0, 0)';
        footprintEl.style.transform = `translate3d(0, ${(maxOffset * spread).toFixed(2)}px, 0)`;
    }

    if (window.lenis) {
        window.lenis.on('scroll', updateTentAssembly);
    } else {
        window.addEventListener('scroll', updateTentAssembly, { passive: true });
    }
    window.addEventListener('resize', updateTentAssembly, { passive: true });
    updateTentAssembly();
});

// ================= Home Strengths Accordion =================
document.addEventListener('DOMContentLoaded', function () {
    const accordion = document.getElementById('strengths-accordion');
    if (!accordion) {
        return;
    }

    const items = Array.from(accordion.querySelectorAll('.strength-item'));

    function setActive(activeIndex) {
        items.forEach((item, idx) => {
            const isOpen = idx === activeIndex;
            const bar = item.querySelector('.strength-bar');
            const num = item.querySelector('.strength-num');
            const status = item.querySelector('.strength-status');
            const plus = item.querySelector('.strength-plus');
            const title = item.querySelector('.strength-title');
            const body = item.querySelector('.strength-body');

            item.classList.toggle('is-open', isOpen);
            item.classList.toggle('lg:flex-[2.2]', isOpen);
            item.classList.toggle('lg:pr-8', isOpen);
            item.classList.toggle('lg:pl-6', isOpen && idx > 0);
            item.classList.toggle('lg:flex-1', !isOpen);
            item.classList.toggle('lg:px-5', !isOpen);
            item.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            if (bar) {
                bar.classList.toggle('bg-main3', isOpen);
                bar.classList.toggle('bg-main1/90', !isOpen);
            }
            if (num) {
                num.classList.toggle('text-main3', isOpen);
                num.classList.toggle('text-main2', !isOpen);
            }
            if (status) {
                status.classList.toggle('hidden', !isOpen);
            }
            if (plus) {
                plus.classList.toggle('hidden', isOpen);
            }
            if (title) {
                title.classList.toggle('text-h2', isOpen);
                title.classList.toggle('lg:text-[44px]', isOpen);
                title.classList.toggle('leading-[1.12]', isOpen);
                title.classList.toggle('text-h3', !isOpen);
                title.classList.toggle('leading-[1.15]', !isOpen);
            }
            if (body) {
                body.classList.toggle('hidden', !isOpen);
                body.classList.toggle('flex', isOpen);
            }
        });
    }

    items.forEach((item, idx) => {
        item.addEventListener('click', () => setActive(idx));
        item.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                setActive(idx);
            }
        });
    });
});
