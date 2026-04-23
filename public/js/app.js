// Animation des barres de compétences au défilement
function animateSkills() {
  const skillBars = document.querySelectorAll(".skill-progress");
  skillBars.forEach((bar) => {
    const width = bar.getAttribute("data-width");
    if (isElementInViewport(bar)) {
      bar.style.width = width + "%";
    }
  });
}

// Vérifier si un élément est dans la vue
function isElementInViewport(el) {
  const rect = el.getBoundingClientRect();
  return (
    rect.top >= 0 &&
    rect.left >= 0 &&
    rect.bottom <=
      (window.innerHeight || document.documentElement.clientHeight) &&
    rect.right <= (window.innerWidth || document.documentElement.clientWidth)
  );
}

// Animation des cartes de projet
function animateProjectCards() {
  const projectCards = document.querySelectorAll(".project-card");
  projectCards.forEach((card) => {
    if (isElementInViewport(card)) {
      card.classList.add("visible");
    }
  });
}

// Header qui change au scroll
window.addEventListener("scroll", function () {
  const header = document.querySelector("header");
  if (window.scrollY > 100) {
    header.style.boxShadow = "0 5px 20px rgba(0, 0, 0, 0.1)";
    header.style.background = "rgba(0, 0, 0, 0.95)";
  } else {
    header.style.boxShadow = "0 2px 20px rgba(0, 0, 0, 0.1)";
    header.style.background = "rgba(0, 0, 0, 0.9)";
  }

  animateSkills();
  animateProjectCards();
});

// Initialiser les animations au chargement
window.addEventListener("load", function () {
  animateSkills();
  animateProjectCards();
});