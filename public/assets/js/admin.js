document.addEventListener('DOMContentLoaded', function () {
  initAdminSidebar();
  initImagePreviews();
});

function initAdminSidebar() {
  var sidebar = document.getElementById('admin-sidebar');
  var backdrop = document.querySelector('[data-sidebar-backdrop]');
  if (!sidebar) return;

  var toggles = Array.prototype.slice.call(document.querySelectorAll('[data-sidebar-toggle]'));

  function isOpen() {
    return !sidebar.classList.contains('-translate-x-full');
  }

  function setOpen(open) {
    sidebar.classList.toggle('-translate-x-full', !open);
    if (backdrop) backdrop.classList.toggle('hidden', !open);

    toggles.forEach(function (button) {
      button.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  toggles.forEach(function (button) {
    button.setAttribute('aria-expanded', 'false');
    button.addEventListener('click', function () {
      setOpen(!isOpen());
    });
  });

  if (backdrop) {
    backdrop.addEventListener('click', function () {
      setOpen(false);
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape' || !isOpen()) return;

    setOpen(false);

    if (toggles.length) toggles[0].focus();
  });
}

function initImagePreviews() {
  document.querySelectorAll('[data-image-input]').forEach(function (input) {
    var preview = document.querySelector(input.getAttribute('data-image-input'));
    if (!preview) return;

    var originalSrc = preview.getAttribute('src');
    var objectUrl = null;

    function releaseObjectUrl() {
      if (!objectUrl) return;

      URL.revokeObjectURL(objectUrl);
      objectUrl = null;
    }

    input.addEventListener('change', function () {
      releaseObjectUrl();

      var file = input.files && input.files[0];

      // An empty or non-image choice shows the stored image again.
      if (!file || !file.type || file.type.indexOf('image/') !== 0) {
        preview.src = originalSrc;
        return;
      }

      objectUrl = URL.createObjectURL(file);
      preview.src = objectUrl;
      preview.classList.remove('hidden');
    });

    window.addEventListener('pagehide', releaseObjectUrl);
  });
}
