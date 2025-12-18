window.addEventListener('scroll', () => {
    const navbar = document.getElementById('mainNavbar');
    if (window.scrollY > 60) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
    });


// const navLinks = document.querySelectorAll('mainNavbar .profession a');
// const currentPath = window.location.pathname;

// navLinks.forEach(link => {
//   // Check if the link's href matches the current path
//   if (link.getAttribute('href') === currentPath || 
//       (currentPath === '/' && link.getAttribute('href') === 'home.html')) {
//     link.classList.add('active');
//   }
// });