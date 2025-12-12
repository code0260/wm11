/* Fix AOS on Mobile - Gentle animations */
document.addEventListener('DOMContentLoaded', function() {
    const isMobile = window.matchMedia('(max-width: 767.98px)').matches;
    
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: isMobile ? 400 : 800,
            easing: 'ease-out',
            once: true,
            offset: isMobile ? 50 : 120,
            delay: isMobile ? 0 : 100,
            disable: false
        });
        
        // AOS initialized successfully
    }
});

