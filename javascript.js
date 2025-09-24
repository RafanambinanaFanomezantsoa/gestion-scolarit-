const navMenu = document.getElementById('monmenu');
const navToggle = document.getElementById('nav-toggle');

// Ouvrir/fermer menu au clic sur le bouton
if(navToggle){
  navToggle.addEventListener('click', () => {
    navMenu.classList.toggle('show-menu');
  });
}

// Fermer menu quand on clique sur un lien (optionnel)
const navLinks = document.querySelectorAll('#monmenu ul li a');
navLinks.forEach(link =>
  link.addEventListener('click', () => {
    navMenu.classList.remove('show-menu');
  })
);
