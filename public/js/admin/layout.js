// ==============================
// SIDEBAR TOGGLE
// ==============================
    const toggleButton = document.getElementById('toggleSidebar');
    const main = document.querySelector('.main');

    toggleButton.addEventListener('click', function () {
        main.classList.toggle('sidebar-collapsed');
    });




// ==============================
// LANGUAGE SELECTOR
// ==============================

const languageToggle = document.getElementById('languageToggle');
const languageMenu = document.getElementById('languageMenu');

languageToggle.addEventListener('click', function () {
    languageMenu.classList.toggle('show');
});

// Select language
const languageOptions = document.querySelectorAll('.language-menu button');

languageOptions.forEach(function (option) {
    option.addEventListener('click', function () {

        const selectedLanguage = this.getAttribute('data-lang');

        languageToggle.querySelector('span').textContent =
            selectedLanguage.toUpperCase();

        languageMenu.classList.remove('show');

    });
});