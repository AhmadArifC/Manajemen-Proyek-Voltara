document.addEventListener("DOMContentLoaded", function () {
  const menuToggle = document.getElementById("menuToggle");
  const navMenu = document.getElementById("navMenu");
  const navbar = document.querySelector(".navbar");

  if (!menuToggle || !navMenu || !navbar) return;

  // TOGGLE HAMBURGER
  menuToggle.addEventListener("click", function (event) {
    event.stopPropagation();

    const isOpen = navMenu.classList.toggle("active");

    menuToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
  });

  // MENCEGAH KLIK DI DALAM MENU
  navMenu.addEventListener("click", function (event) {
    event.stopPropagation();
  });

  // KLIK DI LUAR NAVBAR
  document.addEventListener("click", function (event) {
    if (!navbar.contains(event.target)) {
      navMenu.classList.remove("active");

      menuToggle.setAttribute("aria-expanded", "false");
    }
  });

  // MENUTUP MENU SETELAH LINK DIPILIH
  navMenu.querySelectorAll("a").forEach(function (link) {
    link.addEventListener("click", function () {
      navMenu.classList.remove("active");

      menuToggle.setAttribute("aria-expanded", "false");
    });
  });
});
