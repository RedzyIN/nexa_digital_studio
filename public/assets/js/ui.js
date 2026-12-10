document.addEventListener('DOMContentLoaded', function () {
  initAccordions();
  initModals();
  initDropdowns();
  initPasswordToggles();
  initFormValidation();
  initImageFallback();
});

function initAccordions() {
  document.querySelectorAll('[data-accordion-trigger]').forEach(function (trigger) {
    var item = trigger.closest('[data-accordion-item]');
    if (!item) return;

    var panel = item.querySelector('[data-accordion-panel]');
    var icon = item.querySelector('[data-accordion-icon]');
    if (!panel) return;

    trigger.addEventListener('click', function () {
      var isOpen = trigger.getAttribute('aria-expanded') === 'true';
      trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
      panel.hidden = isOpen;

      if (icon) {
        icon.classList.toggle('rotate-180', !isOpen);
        icon.classList.toggle('bg-accent-50', !isOpen);
        icon.classList.toggle('text-accent-700', !isOpen);
      }
    });

    if (trigger.getAttribute('aria-expanded') === 'true' && icon) {
      icon.classList.add('rotate-180', 'bg-accent-50', 'text-accent-700');
    }
  });
}

var modalTrigger = null;

function initModals() {
  document.querySelectorAll('[data-modal-target]').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      modalTrigger = trigger;
      openModal(trigger.getAttribute('data-modal-target'), trigger.getAttribute('data-delete-id'));
    });
  });

  document.querySelectorAll('[data-modal]').forEach(function (modal) {
    modal.querySelectorAll('[data-modal-close]').forEach(function (closer) {
      closer.addEventListener('click', function () {
        closeModal(modal);
      });
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      document.querySelectorAll('[data-modal]:not(.hidden)').forEach(closeModal);
      return;
    }

    if (event.key !== 'Tab') return;

    var modal = document.querySelector('[data-modal]:not(.hidden)');
    if (!modal) return;

    var focusable = modal.querySelectorAll('a[href], button:not([disabled]), input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled])');
    if (!focusable.length) return;

    var first = focusable[0];
    var last = focusable[focusable.length - 1];

    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });
}

function openModal(id, itemId) {
  var modal = document.getElementById(id);
  if (!modal) return;

  var idInput = modal.querySelector('[data-modal-id-input]');
  if (idInput) idInput.value = itemId || '';

  modal.classList.remove('hidden');
  modal.classList.add('flex');
  modal.setAttribute('aria-hidden', 'false');
  document.body.classList.add('overflow-hidden');

  var focusable = modal.querySelector('button, a[href], input:not([type="hidden"]), textarea, select');
  if (focusable) focusable.focus();
}

function closeModal(modal) {
  if (modal.contains(document.activeElement)) {
    document.activeElement.blur();
  }

  modal.classList.add('hidden');
  modal.classList.remove('flex');
  modal.setAttribute('aria-hidden', 'true');

  if (!document.querySelector('[data-modal]:not(.hidden)')) {
    document.body.classList.remove('overflow-hidden');
  }

  if (modalTrigger && document.contains(modalTrigger)) {
    modalTrigger.focus();
  }

  modalTrigger = null;
}

function initDropdowns() {
  document.querySelectorAll('[data-dropdown]').forEach(function (dropdown) {
    var toggle = dropdown.querySelector('[data-dropdown-toggle]');
    var panel = dropdown.querySelector('[data-dropdown-panel]');
    if (!toggle || !panel) return;

    toggle.addEventListener('click', function (event) {
      event.stopPropagation();
      var isOpen = !panel.classList.contains('hidden');
      closeAllDropdowns();
      if (!isOpen) {
        panel.classList.remove('hidden');
        toggle.setAttribute('aria-expanded', 'true');
      }
    });

    // A click inside the panel must not close it before the user acts.
    panel.addEventListener('click', function (event) {
      event.stopPropagation();
    });
  });

  document.addEventListener('click', closeAllDropdowns);

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;

    var openToggle = document.querySelector('[data-dropdown-toggle][aria-expanded="true"]');
    closeAllDropdowns();

    if (openToggle) openToggle.focus();
  });
}

function closeAllDropdowns() {
  document.querySelectorAll('[data-dropdown-panel]').forEach(function (panel) {
    panel.classList.add('hidden');
  });
  document.querySelectorAll('[data-dropdown-toggle]').forEach(function (toggle) {
    toggle.setAttribute('aria-expanded', 'false');
  });
}

function initPasswordToggles() {
  document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      var target = document.getElementById(button.getAttribute('data-password-toggle'));
      if (!target) return;

      var showPassword = target.type === 'password';
      target.type = showPassword ? 'text' : 'password';
      button.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
      button.classList.toggle('text-accent-600', showPassword);
    });
  });
}

function initFormValidation() {
  document.querySelectorAll('[data-validate-form]').forEach(function (form) {
    var fields = Array.prototype.slice.call(form.querySelectorAll('[data-field]'));

    fields.forEach(function (field) {
      field.querySelectorAll('[data-field-input]').forEach(function (input) {
        input.addEventListener('input', function () {
          if (field.classList.contains('field-invalid')) {
            validateField(field);
          }
        });
      });
    });

    form.addEventListener('submit', function (event) {
      var isValid = true;
      var firstInvalid = null;

      fields.forEach(function (field) {
        if (!validateField(field)) {
          isValid = false;
          if (!firstInvalid) firstInvalid = field;
        }
      });

      if (!isValid) {
        event.preventDefault();
        if (firstInvalid) {
          var focusTarget = firstInvalid.querySelector('[data-field-input]');
          if (focusTarget) focusTarget.focus();
        }
      }
    });
  });
}

function validateField(field) {
  var input = field.querySelector('[data-field-input]');
  if (!input) return true;

  var value = input.value.trim();
  var isValid = true;

  if (input.required && value === '') {
    isValid = false;
  } else if (value !== '' && input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) {
    isValid = false;
  } else if (value !== '' && input.minLength > 0 && value.length < input.minLength) {
    isValid = false;
  } else if (input.maxLength > 0 && value.length > input.maxLength) {
    isValid = false;
  }

  field.classList.toggle('field-invalid', !isValid);
  return isValid;
}

function initImageFallback() {
  var basePath = window.location.pathname.indexOf('/admin/') !== -1 ? '../' : '';

  document.querySelectorAll('img[data-fallback]').forEach(function (image) {
    image.addEventListener('error', function () {
      if (image.dataset.fallbackApplied === 'true') return;
      image.dataset.fallbackApplied = 'true';
      image.src = basePath + 'assets/images/placeholder.svg';
    });
  });
}
