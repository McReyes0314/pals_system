(function(window, document) {
  'use strict';

  var QUIZ_KEY = 'tutor_quiz_completed';

  function resetRegistration() {
    try {
      window.sessionStorage.removeItem(QUIZ_KEY);
    } catch (e) {}
  }

  function detachMenuToBody(dropdownBtn, dropdownMenu) {
    var dropdownRoot = dropdownBtn.closest('.dropdown');
    if (!dropdownRoot || !dropdownMenu) return;

    function position() {
      var rect = dropdownBtn.getBoundingClientRect();
      var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
      var scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;
      var btnWidth = dropdownBtn.offsetWidth;
      dropdownMenu.style.position = 'absolute';
      dropdownMenu.style.top = (rect.bottom + scrollTop) + 'px';
      dropdownMenu.style.left = (rect.left + scrollLeft) + 'px';
      dropdownMenu.style.width = btnWidth + 'px';
      dropdownMenu.style.minWidth = btnWidth + 'px';
      dropdownMenu.style.maxWidth = btnWidth + 'px';
      dropdownMenu.style.boxSizing = 'border-box';
      var desiredMax = 360;
      var available = window.innerHeight - rect.bottom - 16;
      var maxH = Math.max(200, Math.min(desiredMax, available));
      dropdownMenu.style.maxHeight = maxH + 'px';
      dropdownMenu.style.overflowY = 'auto';
      dropdownMenu.style.zIndex = 1080;
    }

    function onShow() {
      document.body.appendChild(dropdownMenu);
      dropdownMenu.classList.remove('w-100');
      position();
      window.addEventListener('scroll', position, true);
      window.addEventListener('resize', position);
    }

    function onHide() {
      dropdownRoot.appendChild(dropdownMenu);
      dropdownMenu.classList.add('w-100');
      dropdownMenu.removeAttribute('style');
      window.removeEventListener('scroll', position, true);
      window.removeEventListener('resize', position);
    }

    dropdownRoot.addEventListener('show.bs.dropdown', onShow);
    dropdownRoot.addEventListener('hidden.bs.dropdown', onHide);
  }

  function initRegisterValidation() {
    var dropdown = document.getElementById('subjectDropdown');
    var dropdownBtn = document.getElementById('subjectDropdownBtn');
    var dropdownMenu = document.getElementById('subjectDropdownMenu');
    var hiddenSelect = document.getElementById('subjectSelect');
    var formEl = document.getElementById('tutorSubjectForm');
    var nextBtn = document.getElementById('nextBtn');
    var errorMsg = document.getElementById('subjectErrorMsg');

    if (!dropdown || !dropdownBtn || !dropdownMenu || !hiddenSelect || !formEl || !nextBtn || !errorMsg) return;
    if (dropdown.dataset.tutorInit === '1') return;
    dropdown.dataset.tutorInit = '1';

    function setState(value) {
      var hasValue = !!value;
      nextBtn.disabled = !hasValue;
      if (hasValue) {
        errorMsg.classList.add('d-none');
      } else {
        errorMsg.classList.remove('d-none');
      }
    }

    function getOptionLabelByValue(val) {
      if (!val) return '';
      for (var i = 0; i < hiddenSelect.options.length; i++) {
        if (hiddenSelect.options[i].value === String(val)) {
          return hiddenSelect.options[i].text;
        }
      }
      return '';
    }

    function optionExists(val) {
      if (!val) return false;
      for (var i = 0; i < hiddenSelect.options.length; i++) {
        if (hiddenSelect.options[i].value === String(val)) return true;
      }
      return false;
    }

    // Always reset selection on load
    hiddenSelect.value = '';
    dropdownBtn.textContent = 'Select a subject...';
    setState('');

    // Sync selection changes to button text and validation only
    hiddenSelect.addEventListener('change', function() {
      var value = hiddenSelect.value || '';
      var label = getOptionLabelByValue(value);
      dropdownBtn.textContent = label || 'Select a subject...';
      setState(value);
    });

    // Click options update hidden select
    dropdownMenu.querySelectorAll('.subject-option').forEach(function(item) {
      item.addEventListener('click', function(e) {
        if (item.classList.contains('disabled') || item.hasAttribute('disabled')) {
          e.preventDefault();
          e.stopPropagation();
          return false;
        }
        var value = this.getAttribute('data-value');
        var label = this.getAttribute('data-label') || getOptionLabelByValue(value);
        hiddenSelect.value = value;
        dropdownBtn.textContent = label || 'Select a subject...';
        setState(value);
        hiddenSelect.dispatchEvent(new Event('change', { bubbles: true }));
      });
    });

    // Validate on submit; allow normal POST to server to handle session
    formEl.addEventListener('submit', function(e) {
      var value = hiddenSelect.value;
      if (!value) {
        e.preventDefault();
        setState('');
        return false;
      }
    });

    // Allow menu to overflow container and scroll internally
    detachMenuToBody(dropdownBtn, dropdownMenu);
  }

  document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('tutorSubjectForm')) {
      initRegisterValidation();
    }
  });

  window.Tutor = { initRegisterValidation: initRegisterValidation, resetRegistration: resetRegistration };
  window.clearTutorData = resetRegistration;

})(window, document);

