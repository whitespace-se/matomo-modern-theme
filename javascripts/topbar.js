/**
 * FEATURE / BUGFIX — Modern top-bar "Menu" dropdown.
 *
 * WHY (not native): the custom top bar (_topBar.twig) collapses some top-menu
 * items under a "Menu" button. The original Modern opened this purely
 * on CSS :hover, so it was not operable by keyboard or touch and the button's
 * aria-expanded never changed (Bug 1). This makes it a real disclosure widget:
 *   - click / Enter / Space toggles it,
 *   - aria-expanded reflects state (CSS shows the menu when true),
 *   - Escape closes and returns focus to the trigger,
 *   - a click outside closes it.
 * Positioning (a positioned ancestor + the panel) lives in _header.less.
 */
(function () {
  'use strict';

  function init() {
    var triggers = document.querySelectorAll('.modern-dropdown-trigger');
    if (!triggers.length) {
      return;
    }

    Array.prototype.forEach.call(triggers, function (trigger) {
      if (trigger.dataset.modernDropdownReady) {
        return;
      }
      trigger.dataset.modernDropdownReady = '1';

      var wrapper = trigger.closest('.modern-dropdown');
      var menu = wrapper && wrapper.querySelector('.modern-dropdown-menu');
      if (!menu) {
        return;
      }

      function isOpen() {
        return trigger.getAttribute('aria-expanded') === 'true';
      }

      function open() {
        trigger.setAttribute('aria-expanded', 'true');
      }

      function close() {
        trigger.setAttribute('aria-expanded', 'false');
      }

      trigger.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (isOpen()) {
          close();
        } else {
          open();
        }
      });

      // Escape closes and restores focus to the trigger.
      wrapper.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          if (isOpen()) {
            close();
            trigger.focus();
          }
        }
      });

      // Click anywhere outside the widget closes it.
      document.addEventListener('click', function (e) {
        if (isOpen() && !wrapper.contains(e.target)) {
          close();
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
