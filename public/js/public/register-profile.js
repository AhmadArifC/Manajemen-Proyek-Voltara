document.addEventListener("DOMContentLoaded", function () {
  const roleTabs = document.querySelectorAll(".role-tab");
  const accountType = document.getElementById("accountType");

  roleTabs.forEach(function (tab) {
    tab.addEventListener("click", function () {
      // Hapus selected dari semua tab
      roleTabs.forEach(function (item) {
        item.classList.remove("selected");
      });

      // Aktifkan tab yang diklik
      this.classList.add("selected");

      // Simpan pilihan ke input hidden
      accountType.value = this.dataset.role;
    });
  });
});
