document.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

document.querySelectorAll('.card-custom').forEach(card => {
    card.addEventListener('click', () => {
        card.classList.add('animated', 'pulse');
        setTimeout(() => card.classList.remove('pulse'), 1000);
    });
});