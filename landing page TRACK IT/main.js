/*NAVIGATION*/
window.addEventListener("scroll", function () {
    const header = document.querySelector("header");
    header.classList.toggle("sticky", window.scrollY > 0);
});

/*NAVIGATION BUTTONS */
// Get the login and sign-up buttons
const loginButton = document.querySelector('.log-in');
const signUpButton = document.querySelector('.sign-up');

// Function to toggle background transparency based on scroll position
function toggleButtonBackground() {
    if (window.scrollY > 100) {
        // Adjust this value as needed
        loginButton.classList.add('transparent');
        signUpButton.classList.add('transparent');
    } else {
        loginButton.classList.remove('transparent');
        signUpButton.classList.remove('transparent');
    }
}

// Event listener for scroll
window.addEventListener('scroll', toggleButtonBackground);

/*SERVICES MODAL*/
const serviceModals = document.querySelectorAll(".service-modal");
const learnmoreBtns = document.querySelectorAll(".learn-more-btn");
const modalCloseBtns = document.querySelectorAll(".modal-close-btn");

function modal(modalClick) {
    serviceModals[modalClick].classList.add("active");
}

learnmoreBtns.forEach((learnmoreBtn, i) => {
    learnmoreBtn.addEventListener("click", () => {
        modal(i);
    });
});

modalCloseBtns.forEach((modalCloseBtn) => {
    modalCloseBtn.addEventListener("click", () => {
        serviceModals.forEach((modalView) => {
            modalView.classList.remove("active");
        });
    });
});

// Get the modal and close button
const loginModal = document.getElementById('loginModal');
const closeModalBtn = document.querySelector('.modal-close-btn');

// Event listener for login button click
loginButton.addEventListener('click', () => {
    loginModal.style.display = 'block';
});

// Event listener for close button click
closeModalBtn.addEventListener('click', () => {
    loginModal.style.display = 'none';
});

// Close the modal if the user clicks outside the modal
window.addEventListener('click', (event) => {
    if (event.target === loginModal) {
        loginModal.style.display = 'none';
    }
});
