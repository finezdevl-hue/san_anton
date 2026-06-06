// Preloader
$(window).on('load', function() {
    $('#preloader').fadeOut('slow');
});

// Fallback in case load event already fired
setTimeout(function() {
    $('#preloader').fadeOut('slow');
}, 3000);

$(document).ready(function() {

    // Sticky Navbar
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('.navbar').addClass('sticky-nav');
        } else {
            $('.navbar').removeClass('sticky-nav');
        }
    });

    // Scroll Animation (Intersection Observer)
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.15
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const animatedElements = document.querySelectorAll('.fade-up, .zoom-in, .slide-left, .slide-right');
    animatedElements.forEach(el => observer.observe(el));



});
