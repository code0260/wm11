/* =================================================================
   PROFESSIONAL ANIMATIONS CONTROLLER
   Handles all interactive animations and micro-interactions
================================================================= */

(function() {
    'use strict';

    const isMobile = window.matchMedia('(max-width: 767.98px)').matches;

    const runWhenIdle = (callback, timeout = 400) => {
        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(callback, { timeout });
        } else {
            window.setTimeout(callback, timeout);
        }
    };

    const runAfterPaint = (callback) => {
        requestAnimationFrame(() => callback());
    };

    // =================================================================
    // 1. SCROLL REVEAL ANIMATIONS
    // =================================================================
    
    function initScrollReveal() {
        const reveals = document.querySelectorAll('.scroll-reveal');
        if (!reveals.length) return;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        reveals.forEach(element => {
            observer.observe(element);
        });
    }

    // =================================================================
    // 2. IMAGE LAZY LOAD ANIMATION
    // =================================================================
    
    function initImageAnimations() {
        const images = document.querySelectorAll('img:not([data-ignore-lazy])');
        if (!images.length) return;
        
        images.forEach(img => {
            if (img.complete) {
                img.classList.add('loaded');
            } else {
                img.addEventListener('load', function() {
                    this.classList.add('loaded');
                });
            }
        });
    }

    // =================================================================
    // 3. NAVBAR SCROLL EFFECT
    // =================================================================
    
    function initNavbarScroll() {
        const header = document.querySelector('.header');
        let lastScroll = 0;
        
        if (!header) return;

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            // Add scrolled class when scrolled down
            if (currentScroll > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        });
    }

    // =================================================================
    // 4. SMOOTH SCROLL TO ANCHOR LINKS
    // =================================================================
    
    function initSmoothScroll() {
        const anchors = document.querySelectorAll('a[href^="#"]');
        if (!anchors.length) return;

        anchors.forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                // Skip if href is just "#"
                if (href === '#') return;
                
                e.preventDefault();
                const target = document.querySelector(href);
                
                if (target) {
                    const headerHeight = document.querySelector('.header')?.offsetHeight || 80;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

    // =================================================================
    // 5. BUTTON RIPPLE EFFECT ENHANCEMENT
    // =================================================================
    
    function initButtonRipple() {
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple-effect');
                
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });
    }

    // =================================================================
    // 6. PARALLAX EFFECT ON SCROLL
    // =================================================================
    
    function initParallax() {
        const parallaxElements = document.querySelectorAll('[data-parallax]');
        if (!parallaxElements.length) return;
        
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            
            parallaxElements.forEach(element => {
                const speed = element.dataset.parallax || 0.5;
                const yPos = -(scrolled * speed);
                element.style.transform = `translateY(${yPos}px)`;
            });
        });
    }

    // =================================================================
    // 7. NUMBER COUNTER ANIMATION
    // =================================================================
    
    function initCounters() {
        const counters = document.querySelectorAll('[data-count]');
        if (!counters.length) return;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                    animateCounter(entry.target);
                    entry.target.classList.add('counted');
                }
            });
        }, { threshold: 0.5 });
        
        counters.forEach(counter => observer.observe(counter));
    }
    
    function animateCounter(element) {
        const target = parseInt(element.dataset.count);
        const duration = 2000; // 2 seconds
        const increment = target / (duration / 16); // 60fps
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 16);
    }

    // =================================================================
    // 8. CARD TILT EFFECT (3D)
    // =================================================================
    
    function initCardTilt() {
        const cards = document.querySelectorAll('[data-tilt]');
        if (!cards.length) return;
        
        cards.forEach(card => {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 10;
                const rotateY = (centerX - x) / 10;
                
                this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale(1)';
            });
        });
    }

    // =================================================================
    // 9. SMOOTH DROPDOWN ANIMATIONS
    // =================================================================
    
    function initDropdownAnimations() {
        const dropdownToggles = document.querySelectorAll('[data-bs-toggle="dropdown"]');
        if (!dropdownToggles.length) return;
        
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('shown.bs.dropdown', function() {
                const menu = this.nextElementSibling;
                if (menu && menu.classList.contains('dropdown-menu')) {
                    menu.classList.add('show');
                }
            });
        });
    }

    // =================================================================
    // 10. PAGE TRANSITION ON NAVIGATION
    // =================================================================
    
    function initPageTransitions() {
        // Add fade out on navigation
        document.querySelectorAll('a:not([target="_blank"]):not([href^="#"])').forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.hostname === window.location.hostname) {
                    e.preventDefault();
                    const href = this.href;
                    
                    document.body.style.opacity = '0';
                    document.body.style.transition = 'opacity 0.3s ease';
                    
                    setTimeout(() => {
                        window.location.href = href;
                    }, 300);
                }
            });
        });
    }

    // =================================================================
    // 11. LOADING SPINNER
    // =================================================================
    
    function showLoadingSpinner() {
        const spinner = document.createElement('div');
        spinner.className = 'loading-spinner';
        spinner.innerHTML = '<div class="spinner"></div>';
        document.body.appendChild(spinner);
    }
    
    function hideLoadingSpinner() {
        const spinner = document.querySelector('.loading-spinner');
        if (spinner) {
            spinner.style.opacity = '0';
            setTimeout(() => spinner.remove(), 300);
        }
    }

    // =================================================================
    // 12. TOAST NOTIFICATIONS
    // =================================================================
    
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            z-index: 9999;
            animation: slideInRight 0.4s ease forwards;
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideInRight 0.4s ease reverse';
            setTimeout(() => toast.remove(), 400);
        }, 3000);
    }

    // =================================================================
    // 13. INITIALIZE ALL ANIMATIONS
    // =================================================================
    
    function scheduleScrollReveal() {
        const launch = () => runWhenIdle(initScrollReveal, 250);

        if (isMobile) {
            let triggered = false;
            const trigger = () => {
                if (!triggered) {
                    triggered = true;
                    launch();
                }
            };

            window.addEventListener('scroll', trigger, { once: true, passive: true });
            // Fallback in case user doesn't scroll
            setTimeout(trigger, 1500);
        } else {
            launch();
        }
    }

    function initCoreAnimations() {
        initNavbarScroll();
        initSmoothScroll();
        runAfterPaint(initImageAnimations);

        scheduleScrollReveal();
        runWhenIdle(initDropdownAnimations, 300);
        runWhenIdle(initCounters, 500);

        if (!isMobile) {
            runWhenIdle(() => {
                initButtonRipple();
                initParallax();
                initCardTilt();
            }, 650);
        }
    }

    function init() {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCoreAnimations);
        } else {
            initCoreAnimations();
        }
    }

    // =================================================================
    // START
    // =================================================================
    
    init();

    // Export for external use
    window.WMAnimations = {
        showToast,
        showLoadingSpinner,
        hideLoadingSpinner
    };

})();

