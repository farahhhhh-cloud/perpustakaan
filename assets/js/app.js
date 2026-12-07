document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll('a[href*="hapus"]').forEach((a) =>
    a.addEventListener("click", (e) => {
      if (!confirm("Yakin ingin menghapus data ini?")) e.preventDefault();
    }),
  );
  document.querySelectorAll("form").forEach((form) =>
    form.addEventListener("submit", (e) => {
      if (!form.checkValidity()) {
        e.preventDefault();
        form.reportValidity();
      }
    }),
  );
  document.querySelectorAll('input[type="text"],input[type="number"],textarea').forEach((el) => el.setAttribute("autocomplete", "on"));
});
