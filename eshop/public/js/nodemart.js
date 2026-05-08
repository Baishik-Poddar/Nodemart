(function () {
  'use strict';

  var THEME_KEY = 'nodemart-theme';

  function getRoot() {
    return document.documentElement;
  }

  function applyTheme(theme) {
    if (theme !== 'dark' && theme !== 'light') return;
    getRoot().setAttribute('data-theme', theme);
    try {
      localStorage.setItem(THEME_KEY, theme);
    } catch (e) {}
  }

  function initTheme() {
    try {
      var stored = localStorage.getItem(THEME_KEY);
      if (stored === 'dark' || stored === 'light') {
        applyTheme(stored);
        return;
      }
    } catch (e) {}
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      applyTheme('dark');
    }
  }

  function initDrawer() {
    var openBtn = document.getElementById('nm-menu-open');
    var closeBtn = document.getElementById('nm-menu-close');
    var overlay = document.getElementById('nm-overlay');
    var drawer = document.getElementById('nm-drawer');

    function setOpen(open) {
      if (overlay) overlay.classList.toggle('is-open', open);
      if (drawer) drawer.classList.toggle('is-open', open);
      document.body.style.overflow = open ? 'hidden' : '';
      if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (openBtn) {
      openBtn.addEventListener('click', function () {
        setOpen(true);
      });
    }
    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        setOpen(false);
      });
    }
    if (overlay) {
      overlay.addEventListener('click', function () {
        setOpen(false);
      });
    }
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') setOpen(false);
    });
  }

  function initThemeToggle() {
    var btn = document.getElementById('nm-theme-toggle');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var cur = getRoot().getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
      applyTheme(cur === 'dark' ? 'light' : 'dark');
    });
  }

  function initMoreDropdown() {
    var trigger = document.getElementById('nm-more-trigger');
    var menu = document.getElementById('nm-more-menu');
    if (!trigger || !menu) return;

    function setOpen(isOpen) {
      menu.classList.toggle('is-open', isOpen);
      trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      var willOpen = !menu.classList.contains('is-open');
      setOpen(willOpen);
    });

    document.addEventListener('click', function (e) {
      if (!menu.contains(e.target) && !trigger.contains(e.target)) {
        setOpen(false);
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') setOpen(false);
    });
  }

  function initProductViewToggle() {
    var root = document.getElementById('nm-product-area');
    if (!root) return;
    var buttons = root.querySelectorAll('[data-nm-view]');
    buttons.forEach(function (b) {
      b.addEventListener('click', function () {
        var mode = b.getAttribute('data-nm-view');
        root.classList.remove('nm-products--list', 'nm-products--grid');
        root.classList.add(mode === 'list' ? 'nm-products--list' : 'nm-products--grid');
        buttons.forEach(function (x) {
          x.classList.toggle('is-active', x.getAttribute('data-nm-view') === mode);
        });
      });
    });
  }

  function initHomeSlider() {
    var slides = document.querySelectorAll('#nm-home-slider .nm-hero-slide');
    if (!slides.length) return;
    var index = 0;
    setInterval(function () {
      slides[index].classList.remove('is-active');
      index = (index + 1) % slides.length;
      slides[index].classList.add('is-active');
    }, 3500);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initTheme();
      initDrawer();
      initThemeToggle();
      initMoreDropdown();
      initProductViewToggle();
      initHomeSlider();
    });
  } else {
    initTheme();
    initDrawer();
    initThemeToggle();
    initMoreDropdown();
    initProductViewToggle();
    initHomeSlider();
  }
})();
