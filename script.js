// Select the menu toggle button, mobile navigation, and mobile nav links
const menuToggle = document.querySelector('.menu-toggle');
const mobileNav = document.querySelector('.mobile-nav');
const navLinks = document.querySelectorAll('.mobile-nav-content a');

// Add click event listener to the menu toggle button
menuToggle.addEventListener('click', () => {
  // Toggle the 'active' class on mobile-nav to show/hide it
  mobileNav.classList.toggle('active');

  // Update the toggle button icon based on menu state
  mobileNav.classList.contains('active')
    ? (menuToggle.textContent = '×') // Show close icon
    : (menuToggle.textContent = '☰'); // Show hamburger icon
});

// Add click event listeners to mobile nav links to close the menu
navLinks.forEach(link => {
  link.addEventListener('click', () => {
    mobileNav.classList.remove('active'); // Hide mobile menu
    menuToggle.textContent = '☰'; // Reset to hamburger icon
  });
});