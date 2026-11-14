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
const mainNav = document.getElementById('main-nav');
const backToTopBtn = document.getElementById('back-to-top');

function updateHeaderOnScroll() {
    const y = window.lenis ? window.lenis.scroll : window.scrollY;
    const scrolled = y > 20;

    if (mainNav) {
        mainNav.classList.toggle('py-5', !scrolled);
        mainNav.classList.toggle('py-3', scrolled);
    }

    if (mainHeader) {
        mainHeader.classList.toggle('bg-transparent', !scrolled);
        mainHeader.classList.toggle('bg-white', scrolled);
        mainHeader.classList.toggle('shadow-md', scrolled);
        mainHeader.classList.toggle('rounded-b-[24px]', scrolled);
    }

    if (backToTopBtn) {
        const show = y > 400;
        backToTopBtn.classList.toggle('opacity-0', !show);
        backToTopBtn.classList.toggle('pointer-events-none', !show);
    }
}

if (window.lenis) {
    window.lenis.on('scroll', updateHeaderOnScroll);
} else {
    window.addEventListener('scroll', updateHeaderOnScroll, { passive: true });
}
updateHeaderOnScroll();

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
        mobileMenuBtn.setAttribute('aria-label', name === 'x' ? '關閉選單' : '開啟選單');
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
