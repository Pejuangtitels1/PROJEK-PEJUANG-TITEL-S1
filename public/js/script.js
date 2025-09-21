document.addEventListener('DOMContentLoaded', function() {
    // Animasi gambar fade-in
    var fadeImgs = document.querySelectorAll('.fade-in-img');
    fadeImgs.forEach(function(img, idx) {
        img.style.transitionDelay = (idx * 0.18) + 's';
        img.classList.remove('visible');
    });
    var observer = new IntersectionObserver(function(entries, observer) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.18 });
    fadeImgs.forEach(function(img) {
        observer.observe(img);
    });

    // Hamburger menu untuk navigasi mobile
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const mainNav = document.getElementById('main-nav');
    if (hamburgerBtn && mainNav) {
        hamburgerBtn.addEventListener('click', function() {
            mainNav.classList.toggle('nav-open');
        });
    }
});