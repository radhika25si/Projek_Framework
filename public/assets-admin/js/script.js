"use strict";

document.addEventListener('DOMContentLoaded', function () {
  if (typeof feather !== 'undefined') {
    feather.replace();
  }

  var layer = document.querySelector('.layer');
  var sidebar = document.querySelector('.sidebar');
  var sidebarBtns = document.querySelectorAll('.sidebar-toggle');
  var userDdBtnList = document.querySelectorAll('.dropdown-btn');
  var userDdList = document.querySelectorAll('.users-item-dropdown');
  var lastFocusedTrigger = null;

  function closeAllDropdowns() {
    userDdList.forEach(function (dd) {
      dd.classList.remove('active');
    });
    userDdBtnList.forEach(function (btn) {
      btn.setAttribute('aria-expanded', 'false');
    });
    if (layer) {
      layer.classList.remove('active');
    }
  }

  // Sidebar toggle (desktop collapse & mobile drawer)
  if (sidebar && sidebarBtns.length) {
    sidebarBtns.forEach(function (sidebarBtn) {
      sidebarBtn.addEventListener('click', function () {
        lastFocusedTrigger = sidebarBtn;
        sidebarBtns.forEach(function (btn) {
          btn.classList.toggle('rotated');
        });
        var isHidden = sidebar.classList.toggle('hidden');
        sidebarBtns.forEach(function (btn) {
          btn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
        document.querySelectorAll('.cat-sub-menu').forEach(function (sub) {
          sub.classList.remove('visible');
        });
        document.querySelectorAll('.show-cat-btn').forEach(function (catBtn) {
          catBtn.setAttribute('aria-expanded', 'false');
          var arrow = catBtn.querySelector('.category__btn');
          if (arrow) arrow.classList.remove('rotated');
        });
      });
    });
  }

  // Submenu accordion toggle (fixes bug where only first arrow rotated)
  var showCatBtns = document.querySelectorAll('.show-cat-btn');
  showCatBtns.forEach(function (showCatBtn) {
    var catSubMenu = showCatBtn.nextElementSibling;
    if (!catSubMenu) return;

    showCatBtn.addEventListener('click', function (e) {
      e.preventDefault();
      var isVisible = catSubMenu.classList.toggle('visible');
      showCatBtn.setAttribute('aria-expanded', isVisible ? 'true' : 'false');
      var catBtnToRotate = showCatBtn.querySelector('.category__btn');
      if (catBtnToRotate) {
        catBtnToRotate.classList.toggle('rotated', isVisible);
      }
    });
  });

  // Dropdown menus (notifications, profile, row actions)
  if (userDdList.length && userDdBtnList.length) {
    userDdBtnList.forEach(function (userDdBtn) {
      userDdBtn.addEventListener('click', function (e) {
        var targetMenu = e.currentTarget.nextElementSibling;
        var willOpen = targetMenu && !targetMenu.classList.contains('active');

        closeAllDropdowns();

        if (willOpen && targetMenu) {
          lastFocusedTrigger = e.currentTarget;
          targetMenu.classList.add('active');
          e.currentTarget.setAttribute('aria-expanded', 'true');
          if (layer) layer.classList.add('active');
        }
      });
    });
  }

  if (layer) {
    layer.addEventListener('click', function () {
      closeAllDropdowns();
    });
  }

  // Escape key closes open dropdowns and mobile sidebar
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;

    var hadOpenDropdown = false;
    userDdList.forEach(function (dd) {
      if (dd.classList.contains('active')) {
        hadOpenDropdown = true;
      }
    });

    if (hadOpenDropdown) {
      closeAllDropdowns();
      if (lastFocusedTrigger) {
        lastFocusedTrigger.focus();
      }
      return;
    }

    if (sidebar && window.innerWidth <= 1199 && !sidebar.classList.contains('hidden')) {
      sidebar.classList.add('hidden');
      sidebarBtns.forEach(function (btn) {
        btn.classList.remove('rotated');
        btn.setAttribute('aria-expanded', 'false');
      });
      if (lastFocusedTrigger) {
        lastFocusedTrigger.focus();
      }
    }
  });

  // Theme switcher (Light / Dark mode)
  (function () {
    var darkMode = localStorage.getItem('darkMode');
    var darkModeToggle = document.querySelector('.theme-switcher');

    var applyThemeState = function (isDark) {
      document.body.classList.toggle('darkmode', isDark);
      if (darkModeToggle) {
        darkModeToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      }
    };

    applyThemeState(darkMode === 'enabled');

    if (darkModeToggle) {
      darkModeToggle.addEventListener('click', function () {
        var isDark = !document.body.classList.contains('darkmode');
        localStorage.setItem('darkMode', isDark ? 'enabled' : 'disabled');
        applyThemeState(isDark);
      });
    }
  })();

  // Loading state feedback on search/filter forms (R-27)
  document.querySelectorAll('form[data-loading-form]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.setAttribute('aria-busy', 'true');
        submitBtn.disabled = true;
        var label = submitBtn.querySelector('span');
        if (label) {
          label.textContent = 'Memuat...';
        }
      }
    });
  });
});
