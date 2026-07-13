/**
 * StackMar Technologies - Premium JavaScript Animations & Interactions
 */

// Force scroll to top on page load/navigation to ensure a clean load state
if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}
window.addEventListener('DOMContentLoaded', () => {
    window.scrollTo(0, 0);
});

document.addEventListener('DOMContentLoaded', () => {
    initScrollNavbar();
    initScrollProgress();
    initActiveNavLinks();
    initCounters();
    initFaqAccordion();
    initMobileMenuBehavior();
});

/**
 * Sticky Navbar styling change on scroll
 */
function initScrollNavbar() {
    const navbar = document.querySelector('.navbar-custom');
    if (!navbar) return;

    const handleScroll = () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    window.addEventListener('scroll', handleScroll);
    handleScroll(); // Trigger once on load
}

/**
 * Top scroll progress bar indicator
 */
function initScrollProgress() {
    const progress = document.getElementById('scroll-progress');
    if (!progress) return;

    window.addEventListener('scroll', () => {
        const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        progress.style.width = scrolled + '%';
    });
}

/**
 * Dynamic navbar links state matching scroll position
 */
function initActiveNavLinks() {
    const sections = document.querySelectorAll('section, header');
    const navLinks = document.querySelectorAll('.nav-link');
    
    window.addEventListener('scroll', () => {
        let currentSectionId = '';
        const scrollPosition = window.scrollY + 120; // Offset for sticky header

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            if (scrollPosition >= sectionTop && scrollPosition < (sectionTop + sectionHeight)) {
                currentSectionId = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${currentSectionId}` || 
                (currentSectionId === 'hero' && link.getAttribute('href') === '#')) {
                link.classList.add('active');
            }
        });
    });
}

/**
 * Counters animation
 */
function initCounters() {
    const counters = document.querySelectorAll('.counter-value');
    if (counters.length === 0) return;

    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };

    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const targetVal = parseInt(target.getAttribute('data-target'), 10);
                let currentVal = 0;
                const duration = 1500; // ms
                const increment = targetVal / (duration / 16); // 60 FPS

                const updateCount = () => {
                    currentVal += increment;
                    if (currentVal >= targetVal) {
                        target.innerText = targetVal + (target.getAttribute('data-suffix') || '');
                    } else {
                        target.innerText = Math.floor(currentVal) + (target.getAttribute('data-suffix') || '');
                        requestAnimationFrame(updateCount);
                    }
                };

                updateCount();
                observer.unobserve(target); // Only animate once
            }
        });
    }, observerOptions);

    counters.forEach(counter => {
        counterObserver.observe(counter);
    });
}

/**
 * Premium accordion expand/collapse logic
 */
function initFaqAccordion() {
    const headers = document.querySelectorAll('.accordion-premium-header');
    
    headers.forEach(header => {
        header.addEventListener('click', () => {
            const currentItem = header.parentElement;
            const currentBody = currentItem.querySelector('.accordion-premium-body');
            const isActive = currentItem.classList.contains('active');

            // Close all items
            document.querySelectorAll('.accordion-premium-item').forEach(item => {
                item.classList.remove('active');
                item.querySelector('.accordion-premium-body').style.maxHeight = null;
            });

            // If the clicked item was not active, open it
            if (!isActive) {
                currentItem.classList.add('active');
                currentBody.style.maxHeight = currentBody.scrollHeight + 'px';
            }
        });
    });
}

/**
 * Mobile Navbar Collapse on click outside or click nav links
 */
function initMobileMenuBehavior() {
    const navCollapse = document.getElementById('navbarContent');
    const navLinks = document.querySelectorAll('.nav-link');
    
    if (!navCollapse) return;

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                const bsCollapse = bootstrap.Collapse.getInstance(navCollapse);
                if (bsCollapse) {
                    bsCollapse.hide();
                }
            }
        });
    });
}
