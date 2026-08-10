document.addEventListener('DOMContentLoaded', function () {
  // Tampilkan dialog konfirmasi sebelum menghapus ticket
  const deleteForms = document.querySelectorAll('.delete-form');

  deleteForms.forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const subject = form.getAttribute('data-subject') || 'ticket ini';

      if (window.confirm('Apakah kamu yakin ingin menghapus "' + subject + '"? Tindakan ini tidak dapat dibatalkan.')) {
        form.submit();
      }
    });
  });
});
