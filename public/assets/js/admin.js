document.addEventListener('DOMContentLoaded', function () {
  initAdminSidebar();
  initImagePreviews();
});

function initAdminSidebar() {
  var sidebar = document.getElementById('admin-sidebar');
  var backdrop = document.querySelector('[data-sidebar-backdrop]');
  if (!sidebar) return;

  document.querySelectorAll('[data-sidebar-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      var isClosed = sidebar.classList.contains('-translate-x-full');
      sidebar.classList.toggle('-translate-x-full', !isClosed);
      if (backdrop) backdrop.classList.toggle('hidden', !isClosed);
    });
  });

  if (backdrop) {
    backdrop.addEventListener('click', function () {
      sidebar.classList.add('-translate-x-full');
      backdrop.classList.add('hidden');
    });
  }
}

function initImagePreviews() {
  document.querySelectorAll('[data-image-input]').forEach(function (input) {
    input.addEventListener('change', function () {
      var preview = document.querySelector(input.getAttribute('data-image-input'));
      if (!preview || !input.files || !input.files[0]) return;

      preview.src = URL.createObjectURL(input.files[0]);
      preview.classList.remove('hidden');
    });
  });
}
