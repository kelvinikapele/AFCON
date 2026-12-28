
// GET ELEMENTS
const adminContainer = document.querySelector('.admin-container');
const menuToggle = document.getElementById('menuToggle');

// CHECK SCREEN SIZE
function isMobile() {
    return window.innerWidth <= 900;
}

// MENU BUTTON CLICK
menuToggle.addEventListener('click', function () {

    if (isMobile()) {

        // Fungua au funga sidebar kwenye simu
        adminContainer.classList.toggle('mobile-open');

    } else {

        // Punguza au panua sidebar kwenye computer
        adminContainer.classList.toggle('sidebar-closed');

    }

});

// CLOSE MOBILE SIDEBAR WHEN CLICKING OUTSIDE
document.addEventListener('click', function (event) {

    if (!isMobile()) {
        return;
    }

    const sidebar = document.getElementById('sidebar');

    if (
        adminContainer.classList.contains('mobile-open') &&
        !sidebar.contains(event.target)
    ) {
        adminContainer.classList.remove('mobile-open');
    }

});

// RESET SIDEBAR WHEN SCREEN SIZE CHANGES
window.addEventListener('resize', function () {

    if (!isMobile()) {
        adminContainer.classList.remove('mobile-open');
    } else {
        adminContainer.classList.remove('sidebar-closed');
    }

});
