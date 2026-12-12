document.addEventListener("DOMContentLoaded", function () {
  const avatarInput = document.getElementById("avatar");
  const avatarLabel = document.getElementById("avatarLabel");

  if (!avatarInput || !avatarLabel) return;

  avatarInput.addEventListener("change", function () {
    if (this.files && this.files[0]) {
      avatarLabel.textContent = this.files[0].name;
    }
  });
});
