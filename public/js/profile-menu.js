document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.getElementById("profileToggle");
  const menu = document.getElementById("profileMenu");

  if (!toggle || !menu) return;

  toggle.addEventListener("click", function () {
    const isOpen = menu.classList.toggle("show");

    toggle.classList.toggle("active", isOpen);
    toggle.setAttribute("aria-expanded", isOpen);
  });

  document.addEventListener("click", function (event) {
    if (!toggle.contains(event.target) && !menu.contains(event.target)) {
      menu.classList.remove("show");
      toggle.classList.remove("active");
      toggle.setAttribute("aria-expanded", "false");
    }
  });
});
