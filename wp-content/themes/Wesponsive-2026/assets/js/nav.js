(function () {
	'use strict';

	var DESKTOP = '(min-width: 861px)';

	function $(sel, root) { return (root || document).querySelector(sel); }
	function $$(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }

	/* --------------------- Services mega menu (desktop) --------------------- */
	function initMega() {
		var item  = $('.ws-nav__item--mega');
		var btn   = item && $('.ws-nav__trigger', item);
		var panel = $('#ws-mega');
		if (!item || !btn || !panel) return;

		var timer = null;
		var byHover = false;

		function isOpen() { return btn.getAttribute('aria-expanded') === 'true'; }
		function setOpen(on) {
			clearTimeout(timer);
			btn.setAttribute('aria-expanded', on ? 'true' : 'false');
			panel.hidden = !on;
			item.classList.toggle('is-open', on);
			if (!on) byHover = false;
		}

		// Pointing at (or focusing) a service melts the chrome panel into its shape.
		var rows   = $$('.ws-mega__item', panel);
		var canvas = $('canvas', panel);
		rows.forEach(function (row, i) {
			function show() {
				rows.forEach(function (r) { r.classList.toggle('is-active', r === row); });
				if (canvas) canvas.dataset.morph = i;
			}
			row.addEventListener('mouseenter', show);
			row.addEventListener('focus', show);
		});
		// Services links may point at the page we are on: get out of the way.
		$$('a', panel).forEach(function (a) { a.addEventListener('click', function () { setOpen(false); }); });

		btn.addEventListener('click', function () {
			// A click on a menu that hover just opened pins it open rather than closing it.
			if (isOpen() && byHover) { byHover = false; return; }
			setOpen(!isOpen());
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && isOpen()) {
				setOpen(false);
				btn.focus();
			}
		});

		document.addEventListener('click', function (e) {
			if (isOpen() && !item.contains(e.target)) setOpen(false);
		});

		item.addEventListener('focusout', function (e) {
			if (isOpen() && e.relatedTarget && !item.contains(e.relatedTarget)) setOpen(false);
		});

		// Pointer devices also open on hover, with a short close delay.
		var hover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)');
		item.addEventListener('mouseenter', function () {
			if (!hover || !hover.matches) return;
			clearTimeout(timer);
			if (!isOpen()) { setOpen(true); byHover = true; }
		});
		item.addEventListener('mouseleave', function () {
			if (!hover || !hover.matches || !byHover) return;
			timer = setTimeout(function () { setOpen(false); }, 200);
		});

		if (window.matchMedia) {
			window.matchMedia(DESKTOP).addEventListener('change', function (e) {
				if (!e.matches && isOpen()) setOpen(false);
			});
		}
	}

	/* --------------------- Mobile nav --------------------- */
	function initMobileNav() {
		var toggle = $('.ws-nav__toggle');
		var mnav   = $('#ws-mnav');
		var close  = mnav && $('.ws-mnav__close', mnav);
		if (!toggle || !mnav) return;

		var behind = ['body > .screen-reader-text', '#ws-util', '#masthead', '#primary', '#colophon'];
		function setInert(on) {
			behind.forEach(function (s) { var el = $(s); if (el) el.inert = on; });
		}
		function open() {
			setInert(true);
			mnav.classList.add('is-open');
			if (close) close.focus();
			toggle.setAttribute('aria-expanded', 'true');
			document.documentElement.style.overflow = 'hidden';
		}
		function closeNav() {
			setInert(false);
			mnav.classList.remove('is-open');
			toggle.setAttribute('aria-expanded', 'false');
			document.documentElement.style.overflow = '';
			toggle.focus();
		}

		toggle.addEventListener('click', open);
		if (close) close.addEventListener('click', closeNav);
		// A link to another page leaves the menu up until that page arrives; any other link closes it.
		$$('a', mnav).forEach(function (a) {
			a.addEventListener('click', function (e) {
				var leaves = a.host === location.host && a.pathname !== location.pathname && !(e.metaKey || e.ctrlKey || e.shiftKey);
				if (!leaves) closeNav();
			});
		});
		// Coming back, the page is as it was before the menu, without replaying its closing.
		window.addEventListener('pagehide', function () {
			if (!mnav.classList.contains('is-open')) return;
			mnav.style.transition = 'none';
			closeNav();
		});
		window.addEventListener('pageshow', function () {
			void mnav.offsetWidth;
			mnav.style.transition = '';
		});

		// Services accordion inside the dialog.
		$$('.ws-mnav__acc', mnav).forEach(function (acc) {
			var sub = document.getElementById(acc.getAttribute('aria-controls'));
			if (!sub) return;
			acc.addEventListener('click', function () {
				var on = acc.getAttribute('aria-expanded') !== 'true';
				// What stands below slides from where it was to where it is now.
				var below = $$('.ws-mnav__links > li, .ws-mnav__foot', mnav);
				var was = below.map(function (el) { return el.getBoundingClientRect().top; });
				acc.setAttribute('aria-expanded', on ? 'true' : 'false');
				sub.hidden = !on;
				if (!sub.animate || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
				var move = { duration: 320, easing: 'cubic-bezier(.2,.7,.2,1)' };
				below.forEach(function (el, i) {
					var by = was[i] - el.getBoundingClientRect().top;
					if (by) el.animate([{ transform: 'translateY(' + by + 'px)' }, { transform: 'none' }], move);
				});
				if (on) sub.animate([{ clipPath: 'inset(0 0 100% 0)' }, { clipPath: 'inset(0)' }], move);
			});
		});

		if (window.matchMedia) {
			window.matchMedia(DESKTOP).addEventListener('change', function (e) {
				if (e.matches && mnav.classList.contains('is-open')) closeNav();
			});
		}
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && mnav.classList.contains('is-open')) closeNav();
		});
	}

	function init() {
		document.documentElement.classList.add('ws-js'); // It may have timed out, see wesponsive_js_flag().
		initMega();
		initMobileNav();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
