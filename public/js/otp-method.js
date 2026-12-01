document.addEventListener("DOMContentLoaded", function () {
  const methods = document.querySelectorAll(".otp-method");

  methods.forEach(function (method) {
    method.addEventListener("click", function () {
      methods.forEach(function (item) {
        item.classList.remove("selected");
      });

      this.classList.add("selected");

      const radio = this.querySelector('input[type="radio"]');

      if (radio) {
        radio.checked = true;
      }
    });
  });
});
