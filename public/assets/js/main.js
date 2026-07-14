/**
 * GOLERO - Main JavaScript
 * Navbar, cursor, scroll, menu, init
 */
(function () {
  'use strict';

  // ─── UTILS ──────────────────────────────────────────────────────────────
  function isTouch() {
    return 'ontouchstart' in window || navigator.maxTouchPoints > 0 || window.matchMedia('(pointer: coarse)').matches;
  }

  function getNavH() {
    var n = document.querySelector('.navbar');
    return n ? n.offsetHeight : 64;
  }

  // ─── LOADER ─────────────────────────────────────────────────────────────
  var Loader = {
    el: null,
    init: function () {
      this.el = document.getElementById('pageLoader');
      if (!this.el) return;

      var isFirstLoad = !sessionStorage.getItem('golero_loaded');
      var self = this;

      if (!isFirstLoad) {
        self.el.remove();
        document.body.classList.add('loaded');
        return;
      }

      var bar = this.el.querySelector('.loader-progress-bar');
      var steps = [14, 32, 58, 77, 93, 100];
      var i = 0;
      var iv = setInterval(function () {
        if (i < steps.length) {
          if (bar) bar.style.width = steps[i] + '%';
          i++;
        } else {
          clearInterval(iv);
          setTimeout(function () {
            self.el.classList.add('loader-exit');
            document.body.classList.add('loaded');
            sessionStorage.setItem('golero_loaded', '1');
            setTimeout(function () { self.el.remove(); }, 800);
          }, 400);
        }
      }, 300);
    },
    restart: function () {
      this.el = document.getElementById('pageLoader');
      if (this.el) {
        this.el.remove();
      }
      document.body.classList.remove('loaded');
      sessionStorage.removeItem('golero_loaded');
      location.reload();
    }
  };

  // ─── NAVBAR ─────────────────────────────────────────────────────────────
  var Navbar = {
    el: null,
    toggle: null,
    mobileMenu: null,
    init: function () {
      this.el = document.querySelector('.navbar');
      this.toggle = document.getElementById('navToggle');
      this.mobileMenu = document.getElementById('mobileMenu');
      if (!this.el) return;
      this.bind();
    },
    bind: function () {
      var self = this;

      // Scroll → scrolled class
      window.addEventListener('scroll', function () {
        if (window.scrollY > 80) {
          self.el.classList.add('scrolled');
        } else {
          self.el.classList.remove('scrolled');
        }
      });

      // Hamburger toggle
      if (this.toggle) {
        this.toggle.addEventListener('click', function (e) {
          e.preventDefault();
          self.toggleMenu();
        });
      }

      // Close menu on link click
      if (this.mobileMenu) {
        this.mobileMenu.querySelectorAll('a').forEach(function (a) {
          a.addEventListener('click', function () {
            self.closeMenu();
          });
        });
      }

      // GOLERO logo click → restart loader
      var logo = this.el ? this.el.querySelector('.nav-logo') : null;
      if (logo) {
        logo.addEventListener('click', function (e) {
          e.preventDefault();
          Loader.restart();
        });
      }

      // Close on outside click
      document.addEventListener('click', function (e) {
        if (self.mobileMenu && self.toggle &&
          !self.mobileMenu.contains(e.target) &&
          !self.toggle.contains(e.target)) {
          self.closeMenu();
        }
      });
    },
    toggleMenu: function () {
      var isOpen = this.mobileMenu && this.mobileMenu.classList.contains('open');
      if (isOpen) {
        this.closeMenu();
      } else {
        this.openMenu();
      }
    },
    openMenu: function () {
      if (this.mobileMenu) this.mobileMenu.classList.add('open');
      if (this.toggle) this.toggle.classList.add('active');
      document.body.style.overflow = 'hidden';
    },
    closeMenu: function () {
      if (this.mobileMenu) this.mobileMenu.classList.remove('open');
      if (this.toggle) this.toggle.classList.remove('active');
      document.body.style.overflow = '';
    }
  };

  // ─── SCROLL PROGRESS ────────────────────────────────────────────────────
  var ScrollProgress = {
    el: null,
    init: function () {
      this.el = document.getElementById('scrollProgress');
      if (!this.el) return;
      var self = this;
      window.addEventListener('scroll', function () {
        var h = document.documentElement.scrollHeight - window.innerHeight;
        var p = h > 0 ? window.scrollY / h : 0;
        self.el.style.transform = 'scaleX(' + p + ')';
      });
    }
  };

  // ─── CUSTOM CURSOR ──────────────────────────────────────────────────────
  var Cursor = {
    ring: null,
    dot: null,
    mx: -100, my: -100,
    rx: -100, ry: -100,
    active: false,
    init: function () {
      if (isTouch()) return;
      this.ring = document.getElementById('cursorRing');
      this.dot = document.getElementById('cursorDot');
      if (!this.ring || !this.dot) return;
      this.active = true;
      this.bind();
      this.loop();
    },
    bind: function () {
      var self = this;
      document.addEventListener('mousemove', function (e) {
        self.mx = e.clientX;
        self.my = e.clientY;
      });

      // Hover expand
      var selector = 'a, button, .btn, .team-btn, .match-card, .filter-btn, [role="button"]';
      document.querySelectorAll(selector).forEach(function (el) {
        el.addEventListener('mouseenter', function () {
          if (self.ring) self.ring.classList.add('expanded');
        });
        el.addEventListener('mouseleave', function () {
          if (self.ring) self.ring.classList.remove('expanded');
        });
      });

      // Hide when leaving window
      document.addEventListener('mouseleave', function () {
        if (self.ring) self.ring.style.opacity = '0';
        if (self.dot) self.dot.style.opacity = '0';
      });
      document.addEventListener('mouseenter', function () {
        if (self.ring) self.ring.style.opacity = '1';
        if (self.dot) self.dot.style.opacity = '1';
      });
    },
    lerp: function (a, b, t) { return a + (b - a) * t; },
    loop: function () {
      if (!this.active) return;
      var self = this;
      this.rx = this.lerp(this.rx, this.mx, 0.12);
      this.ry = this.lerp(this.ry, this.my, 0.12);
      if (this.ring) {
        this.ring.style.left = (this.rx - 15) + 'px';
        this.ring.style.top = (this.ry - 15) + 'px';
      }
      if (this.dot) {
        this.dot.style.left = (this.mx - 3) + 'px';
        this.dot.style.top = (this.my - 3) + 'px';
      }
      requestAnimationFrame(function () { self.loop(); });
    }
  };

  // ─── SMOOTH SCROLL ──────────────────────────────────────────────────────
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(function (a) {
      a.addEventListener('click', function (e) {
        var href = a.getAttribute('href');
        if (!href || href === '#' || href.length < 2) return;
        var target = document.querySelector(href);
        if (!target) return;
        e.preventDefault();
        var y = target.getBoundingClientRect().top + window.pageYOffset - getNavH() - 10;
        window.scrollTo({ top: y, behavior: 'smooth' });
      });
    });
  }

  // ─── TEAM SELECTOR ──────────────────────────────────────────────────────
  function initTeamSelector() {
    var buttons = document.querySelectorAll('.team-btn');
    var flag = document.getElementById('teamDetailFlag');
    var name = document.getElementById('teamDetailName');
    var group = document.getElementById('teamDetailGroup');
    var pts = document.getElementById('teamDetailPts');
    var rank = document.getElementById('teamDetailRank');
    if (!buttons.length || !flag) return;

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        buttons.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        flag.textContent = btn.getAttribute('data-flag');
        name.textContent = btn.getAttribute('data-name').toUpperCase();
        if (group) group.textContent = btn.getAttribute('data-group');
        if (pts) pts.textContent = btn.getAttribute('data-pts');
        if (rank) rank.textContent = '#' + btn.getAttribute('data-rank');

        // Animate detail panel
        var detail = document.getElementById('teamDetail');
        if (detail) {
          detail.style.opacity = '0';
          detail.style.transform = 'translateY(10px) scale(0.98)';
          setTimeout(function () {
            detail.style.transition = 'all 0.4s cubic-bezier(0.16,1,0.3,1)';
            detail.style.opacity = '1';
            detail.style.transform = 'translateY(0) scale(1)';
          }, 50);
        }
      });
    });
  }

  // ─── FIXTURE FILTER ─────────────────────────────────────────────────────
  function initFixtureFilter() {
    var btns = document.querySelectorAll('.filter-btn[data-filter]');
    var rows = document.querySelectorAll('.fixture-row[data-status]');
    if (!btns.length || !rows.length) return;

    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        btns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var filter = btn.getAttribute('data-filter');
        rows.forEach(function (row) {
          var status = row.getAttribute('data-status');
          if (filter === 'all' || status === filter) {
            row.style.display = '';
            row.style.opacity = '0';
            row.style.transform = 'translateY(10px)';
            setTimeout(function () {
              row.style.transition = 'all 0.4s cubic-bezier(0.16,1,0.3,1)';
              row.style.opacity = '1';
              row.style.transform = 'translateY(0)';
            }, 50);
          } else {
            row.style.display = 'none';
          }
        });
      });
    });
  }

  // ─── INIT ALL ───────────────────────────────────────────────────────────
  // GSAP animations (reveal, counters, ghost numbers, tilt, text reveal, bars)
  // are handled by animations.js. This file handles: loader, navbar, cursor,
  // smooth scroll, team selector, fixture filter.
  document.addEventListener('DOMContentLoaded', function () {
    Loader.init();
    setTimeout(function () {
      Navbar.init();
      ScrollProgress.init();
      Cursor.init();
      initSmoothScroll();
      initTeamSelector();
      initFixtureFilter();
      if (typeof lucide !== 'undefined') lucide.createIcons();
    }, 100);
  });

})();
