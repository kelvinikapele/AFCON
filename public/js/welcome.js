
const menuToggle = document.getElementById('menuToggle');
const dropdownMenu = document.getElementById('dropdownMenu');

// Fungua menu na ficha button
menuToggle.addEventListener('click', function (event) {
    event.stopPropagation();

    dropdownMenu.classList.toggle('active');
    menuToggle.style.display = 'none';
});

// Funga menu ukigusa nje
document.addEventListener('click', function (event) {
    if (
        !dropdownMenu.contains(event.target) &&
        !menuToggle.contains(event.target)
    ) {
        dropdownMenu.classList.remove('active');
        menuToggle.style.display = 'block';
    }
});



const slides = document.querySelectorAll('.slide');

let currentSlide = 0;

function showNextSlide() {
    slides[currentSlide].classList.remove('active');
    slides[currentSlide].classList.add('previous');

    currentSlide = (currentSlide + 1) % slides.length;

    slides[currentSlide].classList.add('active');

    setTimeout(() => {
        slides.forEach(slide => {
            slide.classList.remove('previous');
        });
    }, 1000);
}

setInterval(showNextSlide, 5000);