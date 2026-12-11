document.addEventListener("DOMContentLoaded", function () {
  const accountRadios = document.querySelectorAll(".account-tab input");
  const accountTabs = document.querySelectorAll(".account-tab");
  const hiddenAccountType = document.getElementById("registerAccountType");

  accountRadios.forEach(function (radio) {
    radio.addEventListener("change", function () {
      // Hapus selected dari semua tab
      accountTabs.forEach(function (tab) {
        tab.classList.remove("selected");
      });

      // Aktifkan tab yang dipilih
      this.closest(".account-tab").classList.add("selected");

      if (hiddenAccountType) {
        hiddenAccountType.value = this.value;
      }
    });
  });
});
