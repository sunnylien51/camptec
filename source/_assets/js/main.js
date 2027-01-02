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
});

// Lenis 1.x：舊的 smooth／smoothTouch／direction 等參數已移除；用 CSS + stop/start
if (typeof Lenis !== 'undefined') {
    const lenis = new Lenis({
        duration: 1.7,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        touchMultiplier: 1.4,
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
const navMenuSlide = document.getElementById('nav-menu-slide');
const navMenuInner = document.getElementById('nav-menu-inner');
const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
const mobileNavMq = window.matchMedia('(max-width: 1199.98px)');
const prefersReducedMotionNav = window.matchMedia('(prefers-reduced-motion: reduce)');
// 左緣弧形展開（形狀變形）；不是位移路徑彎曲
const MOBILE_MENU_OPEN_DURATION = 0.85;
const MOBILE_MENU_CLOSE_DURATION = 0.85;
const MENU_CLIP_CLOSED = 'ellipse(0% 70% at 100% 50%)';
// 動畫中繼：夠大的橢圓蓋過面板；結束改 inset(0) 才是真正直角滿版
const MENU_CLIP_OPEN = 'ellipse(160% 160% at 100% 50%)';
const MENU_CLIP_FULL = 'inset(0)';

let mobileMenuOpen = false;
let mobileMenuAnimating = false;
let mobileMenuTween = null;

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

function resetMobileMenuDesktop() {
    if (mobileMenuTween) {
        mobileMenuTween.kill();
        mobileMenuTween = null;
    }
    mobileMenuAnimating = false;
    mobileMenuOpen = false;
    if (navMenu) {
        navMenu.dataset.open = 'false';
        navMenu.setAttribute('aria-hidden', 'false');
        navMenu.classList.remove('invisible', 'pointer-events-none');
        navMenu.style.visibility = '';
        navMenu.style.opacity = '';
        navMenu.style.pointerEvents = '';
    }
    if (typeof gsap !== 'undefined') {
        if (navMenuSlide) {
            gsap.set(navMenuSlide, { clearProps: 'transform,clipPath' });
        }
        if (navMenuInner) {
            gsap.set(navMenuInner, { clearProps: 'transform,transformOrigin' });
        }
        if (mobileMenuOverlay) {
            gsap.set(mobileMenuOverlay, { clearProps: 'opacity,pointerEvents,visibility' });
        }
    }
    if (mobileMenuOverlay) {
        mobileMenuOverlay.classList.add('pointer-events-none');
        mobileMenuOverlay.style.opacity = '0';
        mobileMenuOverlay.setAttribute('aria-hidden', 'true');
    }
    setMobileMenuIcon('menu');
    unlockPageScroll();
}

function prepareMobileMenuClosed() {
    if (!navMenu || !navMenuSlide || typeof gsap === 'undefined') {
        return;
    }
    gsap.set(navMenu, { autoAlpha: 0, pointerEvents: 'none' });
    gsap.set(navMenuSlide, {
        xPercent: 0,
        y: 0,
        clipPath: MENU_CLIP_CLOSED,
    });
    if (mobileMenuOverlay) {
        gsap.set(mobileMenuOverlay, { autoAlpha: 0, pointerEvents: 'none' });
    }
    navMenu.dataset.open = 'false';
    navMenu.setAttribute('aria-hidden', 'true');
    mobileMenuOpen = false;
}

function openMobileMenu() {
    if (!navMenu || !mobileNavMq.matches || (mobileMenuOpen && !mobileMenuAnimating)) {
        return;
    }

    const hasGsap = typeof gsap !== 'undefined' && navMenuSlide && navMenuInner;
    if (mobileMenuTween) {
        mobileMenuTween.kill();
        mobileMenuTween = null;
    }
    mobileMenuAnimating = true;
    mobileMenuOpen = true;
    navMenu.dataset.open = 'true';
    navMenu.setAttribute('aria-hidden', 'false');
    setMobileMenuIcon('x');
    lockPageScroll();

    if (!hasGsap || prefersReducedMotionNav.matches) {
        navMenu.classList.remove('invisible', 'pointer-events-none');
        navMenu.style.visibility = 'visible';
        navMenu.style.opacity = '1';
        navMenu.style.pointerEvents = 'auto';
        if (navMenuSlide) {
            navMenuSlide.style.clipPath = MENU_CLIP_FULL;
        }
        if (mobileMenuOverlay) {
            mobileMenuOverlay.style.opacity = '1';
            mobileMenuOverlay.style.pointerEvents = 'auto';
            mobileMenuOverlay.classList.remove('pointer-events-none');
            mobileMenuOverlay.setAttribute('aria-hidden', 'false');
        }
        mobileMenuAnimating = false;
        return;
    }

    mobileMenuTween = gsap
        .timeline({
            onComplete: () => {
                // 清成 inset(0)，避免橢圓殘邊；不可 clearProps（會回到 CSS 關閉態）
                gsap.set(navMenuSlide, { clipPath: MENU_CLIP_FULL });
                mobileMenuAnimating = false;
                mobileMenuTween = null;
            },
        })
        .addLabel('start', 0)
        .set(navMenu, { autoAlpha: 1, pointerEvents: 'auto' }, 'start')
        // 從右側以橢圓弧形「撐開」左緣（形狀變形）
        .fromTo(
            navMenuSlide,
            { clipPath: MENU_CLIP_CLOSED },
            {
                clipPath: MENU_CLIP_OPEN,
                duration: MOBILE_MENU_OPEN_DURATION,
                ease: 'power2.out',
            },
            'start'
        );

    if (mobileMenuOverlay) {
        mobileMenuOverlay.setAttribute('aria-hidden', 'false');
        mobileMenuTween.fromTo(
            mobileMenuOverlay,
            { autoAlpha: 0, pointerEvents: 'none' },
            { autoAlpha: 1, pointerEvents: 'auto', duration: 0.4, ease: 'power2.out' },
            'start'
        );
    }
}

function closeMobileMenu() {
    if (!navMenu || !mobileNavMq.matches) {
        if (!mobileNavMq.matches) {
            resetMobileMenuDesktop();
        }
        return;
    }
    if (!mobileMenuOpen && !mobileMenuAnimating) {
        return;
    }

    const hasGsap = typeof gsap !== 'undefined' && navMenuSlide && navMenuInner;
    if (mobileMenuTween) {
        mobileMenuTween.kill();
        mobileMenuTween = null;
    }
    mobileMenuAnimating = true;
    mobileMenuOpen = false;
    setMobileMenuIcon('menu');

    const finishClose = () => {
        mobileMenuAnimating = false;
        mobileMenuTween = null;
        navMenu.dataset.open = 'false';
        navMenu.setAttribute('aria-hidden', 'true');
        unlockPageScroll();
        if (hasGsap) {
            gsap.set(navMenu, { autoAlpha: 0, pointerEvents: 'none' });
            gsap.set(navMenuSlide, { clipPath: MENU_CLIP_CLOSED });
            if (mobileMenuOverlay) {
                gsap.set(mobileMenuOverlay, { autoAlpha: 0, pointerEvents: 'none' });
                mobileMenuOverlay.setAttribute('aria-hidden', 'true');
            }
        } else {
            navMenu.classList.add('invisible', 'pointer-events-none');
            navMenu.style.opacity = '0';
            if (navMenuSlide) {
                navMenuSlide.style.clipPath = MENU_CLIP_CLOSED;
            }
            if (mobileMenuOverlay) {
                mobileMenuOverlay.style.opacity = '0';
                mobileMenuOverlay.style.pointerEvents = 'none';
                mobileMenuOverlay.setAttribute('aria-hidden', 'true');
            }
        }
    };

    if (!hasGsap || prefersReducedMotionNav.matches) {
        finishClose();
        return;
    }

    mobileMenuTween = gsap
        .timeline({
            onComplete: finishClose,
        })
        .addLabel('start', 0)
        // 若目前是 inset(0)，先回到同視覺的大橢圓再收合，避免 clip 形狀跳變
        .set(navMenuSlide, { clipPath: MENU_CLIP_OPEN }, 'start')
        .to(
            navMenuSlide,
            {
                clipPath: MENU_CLIP_CLOSED,
                duration: MOBILE_MENU_CLOSE_DURATION,
                ease: 'power2.inOut',
            },
            'start'
        );

    if (mobileMenuOverlay) {
        mobileMenuTween.to(
            mobileMenuOverlay,
            { autoAlpha: 0, pointerEvents: 'none', duration: 0.35, ease: 'power2.in' },
            'start'
        );
    }
}

function toggleMobileMenu() {
    if (mobileMenuOpen) {
        closeMobileMenu();
    } else {
        openMobileMenu();
    }
}

if (mobileMenuBtn && navMenu) {
    if (mobileNavMq.matches && typeof gsap !== 'undefined') {
        prepareMobileMenuClosed();
    }

    mobileMenuBtn.addEventListener('click', toggleMobileMenu);
    if (mobileMenuOverlay) {
        mobileMenuOverlay.addEventListener('click', closeMobileMenu);
    }
    navMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (mobileNavMq.matches) {
                closeMobileMenu();
            }
        });
    });

    mobileNavMq.addEventListener('change', (e) => {
        if (e.matches) {
            prepareMobileMenuClosed();
            setMobileMenuIcon('menu');
        } else {
            resetMobileMenuDesktop();
        }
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
    }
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

    function peekIndex(direction) {
        return direction === 1
            ? (current < total - 1 ? current + 1 : 0)
            : (current > 0 ? current - 1 : total - 1);
    }

    function clearDragPeek() {
        slides.forEach((slide, index) => {
            if (index === current) {
                gsap.set(slide, { xPercent: 0, opacity: 1, zIndex: 2, pointerEvents: 'auto' });
                return;
            }
            gsap.set(slide, { xPercent: 0, opacity: 0, zIndex: 1, pointerEvents: 'none' });
            const inner = slidesInner[index];
            if (inner) {
                gsap.set(inner, { xPercent: 0, scaleX: 1 });
            }
        });
        const currentInner = slidesInner[current];
        if (currentInner) {
            gsap.set(currentInner, { xPercent: 0, scaleX: 1 });
        }
    }

    // 滑鼠／觸控跟手拖曳換圖
    const DRAG_THRESHOLD = 48;
    let pointerDown = false;
    let dragging = false;
    let startX = 0;
    let startY = 0;
    let activePointerId = null;
    let dragDirection = 0;

    heroSection.addEventListener('pointerdown', (e) => {
        if (isAnimating) {
            return;
        }
        if (e.pointerType === 'mouse' && e.button !== 0) {
            return;
        }
        pointerDown = true;
        dragging = false;
        dragDirection = 0;
        startX = e.clientX;
        startY = e.clientY;
        activePointerId = e.pointerId;
        if (autoplayTimer) {
            clearInterval(autoplayTimer);
        }
    });

    heroSection.addEventListener('pointermove', (e) => {
        if (!pointerDown || e.pointerId !== activePointerId || isAnimating) {
            return;
        }
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;

        if (!dragging && Math.abs(dx) > 10 && Math.abs(dx) > Math.abs(dy)) {
            dragging = true;
            try {
                heroSection.setPointerCapture(e.pointerId);
            } catch (err) {
                // ignore
            }
        }

        if (!dragging) {
            return;
        }

        const width = heroSection.offsetWidth || 1;
        const pct = (dx / width) * 100;
        dragDirection = dx < 0 ? 1 : -1;
        const upcoming = peekIndex(dragDirection);
        const currentSlide = slides[current];
        const upcomingSlide = slides[upcoming];

        gsap.set(currentSlide, { xPercent: pct, opacity: 1, zIndex: 2, pointerEvents: 'auto' });
        gsap.set(upcomingSlide, {
            xPercent: dragDirection * 100 + pct,
            opacity: 1,
            zIndex: 3,
            pointerEvents: 'none',
        });
        slides.forEach((slide, index) => {
            if (index !== current && index !== upcoming) {
                gsap.set(slide, { opacity: 0, xPercent: 0, zIndex: 1, pointerEvents: 'none' });
            }
        });
    });

    function endPointerDrag(e) {
        if (!pointerDown || (activePointerId !== null && e.pointerId !== activePointerId)) {
            return;
        }
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        const wasDragging = dragging;
        pointerDown = false;
        dragging = false;
        activePointerId = null;
        try {
            if (heroSection.hasPointerCapture?.(e.pointerId)) {
                heroSection.releasePointerCapture(e.pointerId);
            }
        } catch (err) {
            // ignore
        }

        if (!wasDragging) {
            resetAutoplay();
            return;
        }

        const absX = Math.abs(dx);
        const absY = Math.abs(dy);
        if (absX >= DRAG_THRESHOLD && absX >= absY) {
            clearDragPeek();
            navigate(dx < 0 ? 1 : -1);
            resetAutoplay();
            return;
        }

        const upcoming = dragDirection ? peekIndex(dragDirection) : null;
        gsap.to(slides[current], { xPercent: 0, duration: 0.45, ease: 'power3.out' });
        if (upcoming !== null && upcoming !== current) {
            gsap.to(slides[upcoming], {
                xPercent: dragDirection * 100,
                duration: 0.45,
                ease: 'power3.out',
                onComplete: () => {
                    gsap.set(slides[upcoming], { opacity: 0, xPercent: 0, zIndex: 1, pointerEvents: 'none' });
                },
            });
        }
        resetAutoplay();
    }

    heroSection.addEventListener('pointerup', endPointerDrag);
    heroSection.addEventListener('pointercancel', endPointerDrag);

    // Mac 觸控板兩指左右滑換圖；直向仍交給頁面／Lenis
    const WHEEL_THRESHOLD = 8;
    let wheelLock = false;

    heroSection.addEventListener('wheel', (e) => {
        if (Math.abs(e.deltaX) <= Math.abs(e.deltaY) || Math.abs(e.deltaX) < WHEEL_THRESHOLD) {
            return;
        }
        e.preventDefault();
        if (isAnimating || wheelLock || dragging) {
            return;
        }
        wheelLock = true;
        navigate(e.deltaX > 0 ? 1 : -1);
        resetAutoplay();
        window.setTimeout(() => {
            wheelLock = false;
        }, 700);
    }, { passive: false });

    updateProgress(0);
    resetAutoplay();
});

// ================= Home R&D 3-Layer Tent & Cards Scroll Assembly =================
document.addEventListener('DOMContentLoaded', function () {
    const orbitSection = document.getElementById('rd-orbit');
    const flyEl = document.getElementById('rd-tent-fly');
    const innerEl = document.getElementById('rd-tent-inner');
    const footprintEl = document.getElementById('rd-tent-footprint');
    if (!orbitSection || !flyEl || !innerEl || !footprintEl) {
        return;
    }

    const cards = Array.from(orbitSection.querySelectorAll('.rd-scroll-card'));
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function smoothstep(t) {
        const clamped = Math.max(0, Math.min(1, t));
        return clamped * clamped * (3 - 2 * clamped);
    }

    function updateTentAssembly() {
        if (prefersReducedMotion.matches) {
            flyEl.style.transform = 'translate3d(0, 0, 0)';
            innerEl.style.transform = 'translate3d(0, 0, 0)';
            footprintEl.style.transform = 'translate3d(0, 0, 0)';
            cards.forEach((card) => {
                card.style.opacity = '1';
                card.style.transform = 'translate3d(0, 0, 0) scale(1)';
            });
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
        const maxOffset = window.innerWidth >= 1200 ? 280 : 140;

        flyEl.style.transform = `translate3d(0, ${(-maxOffset * spread).toFixed(2)}px, 0)`;
        innerEl.style.transform = 'translate3d(0, 0, 0)';
        footprintEl.style.transform = `translate3d(0, ${(maxOffset * spread).toFixed(2)}px, 0)`;

        // 卡片跟隨滾軸：往下捲進入視窗時依序淡入並保持顯示，往上回捲退回視窗底部時反向淡出消失
        cards.forEach((card) => {
            const cardRect = card.getBoundingClientRect();
            const cardCenter = cardRect.top + cardRect.height * 0.5;
            const ratio = cardCenter / vh;

            // 進場：ratio 1.08（視窗底部）→ 0.62（中下方），超過後維持完整顯示
            const enterEase = smoothstep((1.08 - ratio) / (1.08 - 0.62));
            const opacity = enterEase;
            const translateY = (1 - enterEase) * 48;
            const scale = 0.94 + 0.06 * opacity;

            card.style.opacity = opacity.toFixed(3);
            card.style.transform = `translate3d(0, ${translateY.toFixed(2)}px, 0) scale(${scale.toFixed(4)})`;
        });
    }

    if (window.lenis) {
        window.lenis.on('scroll', updateTentAssembly);
    } else {
        window.addEventListener('scroll', updateTentAssembly, { passive: true });
    }
    window.addEventListener('resize', updateTentAssembly, { passive: true });
    updateTentAssembly();
});

// ================= Home Services Band（點擊 tab 切換；不做頁面滾動釘住）=================
document.addEventListener('DOMContentLoaded', function () {
    const section = document.getElementById('services');
    const slideshowEl = document.getElementById('services-slideshow');
    if (!section || !slideshowEl) {
        return;
    }

    const tabs = Array.from(section.querySelectorAll('[data-services-tab]'));
    const slides = Array.from(slideshowEl.querySelectorAll('.services-slide'));
    const slidesInner = slides.map((s) => s.querySelector('.services-slide-img'));
    const titleEl = document.getElementById('services-title');
    const descEl = document.getElementById('services-desc');
    const panelCopy = document.getElementById('services-panel-copy');
    const panel = document.getElementById('services-panel');
    const dataEl = document.getElementById('services-data');
    const tabsViewport = document.getElementById('services-tabs-viewport');
    const progressFill = document.getElementById('services-progress-fill');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    // 僅手機橫滑對齊；平板起四個同屏
    const tabsScrollMq = window.matchMedia('(max-width: 799.98px)');
    const hasGsap = typeof gsap !== 'undefined';
    const count = Math.max(
        tabs.length,
        slides.length,
        Number(section.getAttribute('data-services-count')) || 0,
        1
    );
    const lastIndex = Math.max(count - 1, 0);
    // 與 Hero 大圖輪播相同：1.6s、水平拉伸 scaleX 2
    const TRANSITION_DURATION = 1.6;
    const STRETCH_SCALE_X = 2;

    let items = [];
    try {
        items = dataEl ? JSON.parse(dataEl.textContent || '[]') : [];
    } catch (e) {
        items = [];
    }

    if (!tabs.length || !slides.length) {
        return;
    }

    let activeIndex = 0;
    let isAnimating = false;
    let pendingIndex = null;

    function progressForIndex(index) {
        return lastIndex === 0 ? 1 : (index + 1) / count;
    }

    function setProgress(index, { animate = true } = {}) {
        if (!progressFill) {
            return;
        }
        const progress = Math.max(0, Math.min(1, progressForIndex(index)));
        if (!hasGsap || prefersReducedMotion.matches || !animate) {
            if (hasGsap) {
                gsap.set(progressFill, { scaleX: progress });
            } else {
                progressFill.style.transform = `scaleX(${progress})`;
            }
            return;
        }
        // 跟著切換方向平滑前進／後退，不瞬間補滿或歸零
        gsap.to(progressFill, {
            scaleX: progress,
            duration: TRANSITION_DURATION,
            ease: 'power2.inOut',
            overwrite: 'auto',
        });
    }

    function scrollTabIntoView(index) {
        if (!tabsScrollMq.matches || !tabsViewport) {
            return;
        }
        const tab = tabs[index];
        if (!tab) {
            return;
        }

        const maxScroll = Math.max(0, tabsViewport.scrollWidth - tabsViewport.clientWidth);
        // 勿用 offsetLeft（常吃到 section 等祖先，會捲過頭裁掉 01）
        // 改以 viewport 相對位移，讓該則左緣對齊內容區起始點
        let targetLeft = 0;
        if (index > 0) {
            const delta = tab.getBoundingClientRect().left - tabsViewport.getBoundingClientRect().left;
            targetLeft = Math.max(0, Math.min(maxScroll, tabsViewport.scrollLeft + delta));
        }

        if (!hasGsap || prefersReducedMotion.matches) {
            tabsViewport.scrollLeft = targetLeft;
            return;
        }

        gsap.to(tabsViewport, {
            scrollLeft: targetLeft,
            duration: TRANSITION_DURATION,
            ease: 'power3.inOut',
            overwrite: 'auto',
        });
    }

    function updateCopy(index) {
        const item = items[index];
        const apply = () => {
            if (item && titleEl) {
                titleEl.textContent = item.title || '';
            }
            if (item && descEl) {
                descEl.textContent = item.desc || '';
            }
            if (panel) {
                panel.setAttribute('aria-labelledby', `services-tab-${index}`);
            }
        };

        if (!hasGsap || prefersReducedMotion.matches || !panelCopy) {
            apply();
            return;
        }

        gsap.to(panelCopy, {
            opacity: 0,
            y: 20,
            duration: 0.28,
            ease: 'power2.in',
            overwrite: 'auto',
            onComplete: () => {
                apply();
                gsap.fromTo(
                    panelCopy,
                    { opacity: 0, y: -16 },
                    { opacity: 1, y: 0, duration: 0.42, ease: 'power2.out', overwrite: 'auto' }
                );
            },
        });
    }

    function updateTabs(index) {
        tabs.forEach((tab, idx) => {
            const on = idx === index;
            tab.classList.toggle('is-active', on);
            tab.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        setProgress(index);
        scrollTabIntoView(index);
    }

    function finishTransition() {
        isAnimating = false;
        if (pendingIndex !== null && pendingIndex !== activeIndex) {
            const queued = pendingIndex;
            pendingIndex = null;
            goTo(queued);
        } else {
            pendingIndex = null;
        }
    }

    function goTo(index) {
        const next = Math.max(0, Math.min(lastIndex, index));
        if (next === activeIndex) {
            updateTabs(next);
            return;
        }

        if (isAnimating) {
            pendingIndex = next;
            return;
        }

        const previous = activeIndex;
        const direction = next > previous ? 1 : -1;
        activeIndex = next;
        updateTabs(next);
        updateCopy(next);

        const currentSlide = slides[previous];
        const currentInner = slidesInner[previous];
        const upcomingSlide = slides[next];
        const upcomingInner = slidesInner[next];

        if (!hasGsap || !currentSlide || !upcomingSlide) {
            slides.forEach((slide, idx) => {
                slide.style.opacity = idx === next ? '1' : '0';
                slide.style.zIndex = idx === next ? '2' : '1';
            });
            return;
        }

        isAnimating = true;

        if (prefersReducedMotion.matches) {
            gsap.set(upcomingSlide, { opacity: 0, xPercent: 0, zIndex: 3 });
            gsap.set(currentSlide, { zIndex: 2 });
            gsap.to(upcomingSlide, {
                opacity: 1,
                duration: 0.3,
                ease: 'power2.out',
                onComplete: () => {
                    gsap.set(currentSlide, { opacity: 0, zIndex: 1 });
                    gsap.set(upcomingSlide, { zIndex: 2 });
                    finishTransition();
                },
            });
            return;
        }

        gsap
            .timeline({
                defaults: {
                    duration: TRANSITION_DURATION,
                    ease: 'power3.inOut',
                },
                onStart: () => {
                    gsap.set(currentSlide, { zIndex: 2, opacity: 1 });
                    gsap.set(upcomingSlide, { zIndex: 3, opacity: 1 });
                },
                onComplete: () => {
                    gsap.set(currentSlide, { opacity: 0, xPercent: 0, zIndex: 1 });
                    if (currentInner) {
                        gsap.set(currentInner, { xPercent: 0, scaleX: 1 });
                    }
                    gsap.set(upcomingSlide, { zIndex: 2 });
                    finishTransition();
                },
            })
            .addLabel('start', 0)
            .to(currentSlide, { xPercent: -direction * 100 }, 'start')
            .to(
                currentInner,
                {
                    startAt: {
                        transformOrigin: direction === 1 ? '100% 50%' : '0% 50%',
                        scaleX: 1,
                    },
                    scaleX: STRETCH_SCALE_X,
                },
                'start'
            )
            .fromTo(upcomingSlide, { xPercent: direction * 100 }, { xPercent: 0 }, 'start')
            .fromTo(
                upcomingInner,
                {
                    transformOrigin: direction === 1 ? '0% 50%' : '100% 50%',
                    xPercent: -direction * 100,
                    scaleX: STRETCH_SCALE_X,
                },
                {
                    xPercent: 0,
                    scaleX: 1,
                },
                'start'
            );
    }

    // 初始進度先就定位，之後切換才做平滑動畫
    setProgress(0, { animate: false });
    updateTabs(0);

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const index = Number(tab.getAttribute('data-services-tab'));
            if (!Number.isNaN(index)) {
                goTo(index);
            }
        });
        tab.addEventListener('keydown', (e) => {
            if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') {
                return;
            }
            e.preventDefault();
            const direction = e.key === 'ArrowRight' ? 1 : -1;
            const next = Math.max(0, Math.min(lastIndex, activeIndex + direction));
            goTo(next);
            tabs[next].focus();
        });
    });

    // 左右拖曳切換（示意：cursor-grab）；不攔截 tab／連結／表單，也不干擾直向滾頁
    const DRAG_THRESHOLD = 48;
    let pointerDown = false;
    let dragging = false;
    let startX = 0;
    let startY = 0;
    let activePointerId = null;

    function isDragExemptTarget(target) {
        return Boolean(
            target &&
            target.closest &&
            target.closest('a, button, input, textarea, label, [role="tab"], #services-tabs-viewport')
        );
    }

    section.addEventListener('pointerdown', (e) => {
        if (e.button !== 0 && e.pointerType === 'mouse') {
            return;
        }
        if (isDragExemptTarget(e.target)) {
            return;
        }
        pointerDown = true;
        dragging = false;
        startX = e.clientX;
        startY = e.clientY;
        activePointerId = e.pointerId;
    });

    section.addEventListener('pointermove', (e) => {
        if (!pointerDown || e.pointerId !== activePointerId) {
            return;
        }
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        if (!dragging && Math.abs(dx) > 10 && Math.abs(dx) > Math.abs(dy)) {
            dragging = true;
            try {
                section.setPointerCapture(e.pointerId);
            } catch (err) {
                // ignore
            }
        }
        if (dragging && Math.abs(dx) > Math.abs(dy)) {
            e.preventDefault();
        }
    }, { passive: false });

    function endPointerDrag(e) {
        if (!pointerDown || (activePointerId !== null && e.pointerId !== activePointerId)) {
            return;
        }
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        const wasDragging = dragging;
        pointerDown = false;
        dragging = false;
        activePointerId = null;
        try {
            if (section.hasPointerCapture?.(e.pointerId)) {
                section.releasePointerCapture(e.pointerId);
            }
        } catch (err) {
            // ignore
        }

        if (!wasDragging) {
            return;
        }
        if (Math.abs(dx) < DRAG_THRESHOLD || Math.abs(dx) < Math.abs(dy)) {
            return;
        }
        // 往左拖 → 下一則；往右拖 → 上一則
        goTo(activeIndex + (dx < 0 ? 1 : -1));
    }

    section.addEventListener('pointerup', endPointerDrag);
    section.addEventListener('pointercancel', endPointerDrag);
});

// ================= Home About Stats（列滾到畫面中間亮起 + sticky 換圖）=================
document.addEventListener('DOMContentLoaded', function () {
    const stats = document.getElementById('about-stats');
    if (!stats) {
        return;
    }

    const rows = Array.from(stats.querySelectorAll('[data-about-row]'));
    const photos = Array.from(stats.querySelectorAll('[data-about-photo]'));
    if (!rows.length || !photos.length) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let activeIndex = 0;

    function setActive(index) {
        if (index === activeIndex && rows[index].classList.contains('is-active')) {
            return;
        }
        activeIndex = index;
        rows.forEach((row, idx) => {
            row.classList.toggle('is-active', idx === index);
        });
        photos.forEach((photo, idx) => {
            photo.classList.toggle('is-active', idx === index);
        });
    }

    function updateActiveRow() {
        if (prefersReducedMotion.matches) {
            setActive(0);
            rows.forEach((row) => row.classList.add('is-active'));
            return;
        }

        const vh = window.innerHeight || 800;
        const mid = vh * 0.5;
        let bestIndex = 0;
        let bestDist = Infinity;

        rows.forEach((row, idx) => {
            const rect = row.getBoundingClientRect();
            const center = rect.top + rect.height * 0.5;
            const dist = Math.abs(center - mid);
            if (dist < bestDist) {
                bestDist = dist;
                bestIndex = idx;
            }
        });

        setActive(bestIndex);
    }

    if (window.lenis) {
        window.lenis.on('scroll', updateActiveRow);
    } else {
        window.addEventListener('scroll', updateActiveRow, { passive: true });
    }
    window.addEventListener('resize', updateActiveRow, { passive: true });
    updateActiveRow();
});

// ================= Hero／Banner 視差 + Paper edge（標記 data-paper-edge，JS 掛上 SVG）=================
document.addEventListener('DOMContentLoaded', function () {
    const banner = document.getElementById('page-banner');
    const media = banner ? banner.querySelector('[data-banner-parallax]') : null;
    const contentBlocks = banner
        ? Array.from(banner.querySelectorAll('[data-banner-content]'))
        : [];
    const hero = document.getElementById('hero');
    const heroParallax = hero ? hero.querySelector('[data-hero-parallax]') : null;

    // 頁面只寫 <div data-paper-edge></div>
    // 可選：data-source="#某區id"（跟著該區捲離變形，適合接在 banner／hero 後）
    //       data-fill="fill-bg" 或 "#1B3A3A"
    // 未指定 source：跟著「本區頂緣進場」變形（適合頁中各 section）
    // 注意：本區 z-index 需高於上一區，弧才畫得上去
    const edgeMounts = Array.from(document.querySelectorAll('[data-paper-edge]'));
    edgeMounts.forEach((el) => {
        if (el.querySelector('[data-paper-edge-svg]')) {
            return;
        }
        // 一律用 path 的 fill 屬性（避免 svg fill="none" 繼承／Tailwind class 未掃到）
        // data-fill 可傳色碼，或 token：bg → #F2F1EE、main1 → #1B3A3A
        const fillRaw = el.getAttribute('data-fill') || 'bg';
        const fillMap = {
            bg: '#F2F1EE',
            main1: '#1B3A3A',
            white: '#FFFFFF',
            'fill-bg': '#F2F1EE',
            'fill-main1': '#1B3A3A',
            'fill-white': '#FFFFFF',
        };
        const fillColor =
            fillMap[fillRaw] ||
            (fillRaw.startsWith('#') || fillRaw.startsWith('rgb') || fillRaw.startsWith('hsl')
                ? fillRaw
                : '#F2F1EE');
        // 與下方重疊 12px 防接縫線（transform 用 inline，避免 Tailwind 掃不到）
        // anchor=bottom：掛深色區底往下疊；預設 top：掛淺色區頂往上探
        const OVERLAP_PX = 4;
        const anchorBottom = el.getAttribute('data-anchor') === 'bottom';
        el.className = [
            'paper-edge',
            'pointer-events-none',
            'absolute',
            'left-0',
            'right-0',
            anchorBottom ? 'bottom-0' : 'top-0',
            anchorBottom ? 'z-20' : '',
            'h-[10px]',
            'overflow-visible',
            el.className,
        ]
            .filter(Boolean)
            .join(' ');
        el.style.transform = anchorBottom
            ? `translateY(${OVERLAP_PX}px)`
            : `translateY(calc(-100% + ${OVERLAP_PX}px))`;
        el.setAttribute('aria-hidden', 'true');
        el.setAttribute('data-paper-edge-wrap', '');
        el.innerHTML =
            `<svg data-paper-edge-svg class="block w-full h-full" viewBox="0 80 1440 10" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">` +
            `<path data-paper-edge-path fill="${fillColor}" d="M0 80C0 80 360 80 720 80C1080 80 1440 80 1440 80V90H0Z"></path>` +
            `</svg>`;
    });

    const edgeWraps = Array.from(document.querySelectorAll('[data-paper-edge-wrap]'));

    if (!banner && !heroParallax && !edgeWraps.length) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    // 對齊專案 md（800px）：手機頂峰較矮，桌機維持原高度
    const mqMobile = window.matchMedia('(max-width: 799.98px)');
    // 手機視差減弱：JS 追原生捲動會晚一拍，位移愈大愈抖
    const MEDIA_LAG_DESKTOP = 0.55;
    const MEDIA_LAG_MOBILE = 0.2;
    function mediaLag() {
        return mqMobile.matches ? MEDIA_LAG_MOBILE : MEDIA_LAG_DESKTOP;
    }
    const CONTENT_FACTOR = 0.18;
    // 座標：Y 愈大愈下面。兩側錨點固定 y=80；頂峰桌機→0、手機→48（較不凸）
    const Y_BOT = 90;
    const Y_SIDE = 80;
    const Y_PEAK_DESKTOP = 0;
    const Y_PEAK_MOBILE = 48;
    const MID_X = 720;
    // 控制點愈靠兩側 → 弧愈圓；愈靠中間愈尖。手機另用較外側控制點
    const C_LEFT_DESKTOP = 360;
    const C_RIGHT_DESKTOP = 1080;
    const C_LEFT_MOBILE = 280;
    const C_RIGHT_MOBILE = 1160;
    let ticking = false;

    const edges = edgeWraps.map((wrap) => {
        const sourceSel =
            wrap.getAttribute('data-source') || wrap.getAttribute('data-paper-edge-source');
        const host = wrap.closest('section');
        return {
            wrap,
            host,
            // data-edge-grow：靜止時高度 0（不吃掉 hero 底部），捲動後才長出弧邊
            grow: wrap.hasAttribute('data-edge-grow'),
            path: wrap.querySelector('[data-paper-edge-path]'),
            svg: wrap.querySelector('[data-paper-edge-svg]'),
            source: sourceSel ? document.querySelector(sourceSel) : null,
            lastKey: '',
        };
    });

    function lerp(a, b, t) {
        return a + (b - a) * t;
    }

    function easeOutCubic(t) {
        return 1 - Math.pow(1 - t, 3);
    }

    function peakY() {
        return mqMobile.matches ? Y_PEAK_MOBILE : Y_PEAK_DESKTOP;
    }

    function controlXs() {
        return mqMobile.matches
            ? { left: C_LEFT_MOBILE, right: C_RIGHT_MOBILE }
            : { left: C_LEFT_DESKTOP, right: C_RIGHT_DESKTOP };
    }

    // t=0：頂邊=ySide 的直角扁條；t=1：頂點抬到 peakY()，兩側仍在 ySide
    // ySide：兩側錨點。一般 = Y_SIDE（靜止 10px 扁條）；grow 邊靜止時 = Y_BOT（高度 0）
    function paperEdgeD(t, ySide) {
        const yPeak = lerp(ySide, peakY(), t);
        const { left, right } = controlXs();
        return (
            `M0 ${ySide}` +
            `C0 ${ySide} ${left} ${yPeak} ${MID_X} ${yPeak}` +
            `C${right} ${yPeak} 1440 ${ySide} 1440 ${ySide}` +
            `V${Y_BOT}H0Z`
        );
    }

    // 外框高度與 viewBox 固定（只在載入／斷點變化時設一次），捲動時只改 path d：
    // 不再每一幀改 height／viewBox → 不觸發重新排版，只剩重繪（手機較順）
    function layoutEdges() {
        const boxH = Y_BOT - peakY();
        edges.forEach((edge) => {
            edge.wrap.style.height = `${boxH}px`;
            if (edge.svg) {
                edge.svg.setAttribute('viewBox', `0 ${peakY()} 1440 ${boxH}`);
            }
            edge.lastKey = '';
        });
    }

    function applyEdge(edge, t) {
        // 進度沒明顯變化就不寫 DOM
        const key = `${t.toFixed(3)}|${mqMobile.matches ? 'm' : 'd'}`;
        if (edge.lastKey === key) {
            return;
        }
        edge.lastKey = key;
        const ySide = edge.grow ? lerp(Y_BOT, Y_SIDE, t) : Y_SIDE;
        if (edge.path) {
            edge.path.setAttribute('d', paperEdgeD(t, ySide));
        }
    }

    function edgeProgress(edge) {
        const vh = window.innerHeight || 800;

        // 明確指定 source（如 banner）：跟著該區捲離
        if (edge.source) {
            const rect = edge.source.getBoundingClientRect();
            const h = rect.height || 1;
            const scrolled = Math.max(-rect.top, 0);
            return easeOutCubic(Math.min(scrolled / (h * 1.8), 1));
        }

        // 預設：本區頂緣從視窗底部進入時扁 → 靠近頂部變弧
        const host = edge.host || edge.wrap;
        const top = host.getBoundingClientRect().top;
        if (top >= vh) {
            return 0;
        }
        if (top <= 0) {
            return 1;
        }
        return easeOutCubic(1 - top / vh);
    }

    function updateBannerEffects() {
        ticking = false;

        if (prefersReducedMotion.matches) {
            if (media) {
                media.style.transform = '';
            }
            if (heroParallax) {
                heroParallax.style.transform = '';
            }
            contentBlocks.forEach((el) => {
                el.style.transform = '';
                el.style.opacity = '';
            });
            edges.forEach((edge) => applyEdge(edge, 1));
            return;
        }

        if (banner) {
            const rect = banner.getBoundingClientRect();
            const bannerH = rect.height || 1;
            const scrolled = Math.max(-rect.top, 0);
            const progress = Math.min(scrolled / bannerH, 1);

            if (rect.bottom > 0 && rect.top < window.innerHeight) {
                if (media) {
                    media.style.transform = `translate3d(0, ${scrolled * mediaLag()}px, 0)`;
                }
                contentBlocks.forEach((el) => {
                    el.style.transform = `translate3d(0, ${scrolled * CONTENT_FACTOR}px, 0)`;
                    el.style.opacity = String(Math.max(0, 1 - progress * 0.85));
                });
            }
        }

        if (hero && heroParallax) {
            const rect = hero.getBoundingClientRect();
            const scrolled = Math.max(-rect.top, 0);
            if (rect.bottom > 0 && rect.top < window.innerHeight) {
                heroParallax.style.transform = `translate3d(0, ${scrolled * mediaLag()}px, 0)`;
            }
        }

        edges.forEach((edge) => applyEdge(edge, edgeProgress(edge)));
    }

    function requestUpdate() {
        if (ticking) {
            return;
        }
        ticking = true;
        window.requestAnimationFrame(updateBannerEffects);
    }

    if (window.lenis) {
        window.lenis.on('scroll', requestUpdate);
    } else {
        window.addEventListener('scroll', requestUpdate, { passive: true });
    }
    window.addEventListener('resize', () => {
        layoutEdges();
        requestUpdate();
    }, { passive: true });
    layoutEdges();
    updateBannerEffects();
});
