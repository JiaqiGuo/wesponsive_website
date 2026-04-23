(function () {
	'use strict';

	var prefersReduced = window.matchMedia &&
		window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function $(sel, root) { return (root || document).querySelector(sel); }
	function $$(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }

	/* --------------------- Mobile nav --------------------- */
	function initMobileNav() {
		var toggle = $('.ws-nav__toggle');
		var mnav   = $('#ws-mnav');
		var close  = mnav && $('.ws-mnav__close', mnav);
		if (!toggle || !mnav) return;

		function open() {
			mnav.classList.add('is-open');
			toggle.setAttribute('aria-expanded', 'true');
			document.documentElement.style.overflow = 'hidden';
		}
		function closeNav() {
			mnav.classList.remove('is-open');
			toggle.setAttribute('aria-expanded', 'false');
			document.documentElement.style.overflow = '';
		}

		toggle.addEventListener('click', open);
		if (close) close.addEventListener('click', closeNav);
		$$('a', mnav).forEach(function (a) { a.addEventListener('click', closeNav); });
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && mnav.classList.contains('is-open')) closeNav();
		});
	}

	/* ------------------ Sticky nav shadow ------------------ */
	function initNavScroll() {
		var nav = $('.ws-nav');
		if (!nav) return;
		var threshold = 12;
		function update() {
			if (window.scrollY > threshold) nav.classList.add('is-scrolled');
			else                             nav.classList.remove('is-scrolled');
		}
		update();
		window.addEventListener('scroll', update, { passive: true });
	}

	/* --------------------- Scroll reveal --------------------- */
	function initReveal() {
		if (prefersReduced || !('IntersectionObserver' in window)) {
			$$('.ws-reveal, .ws-reveal-group').forEach(function (el) { el.classList.add('is-in'); });
			return;
		}
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) {
					e.target.classList.add('is-in');
					io.unobserve(e.target);
				}
			});
		}, { rootMargin: '0px 0px -10% 0px', threshold: 0.12 });
		$$('.ws-reveal, .ws-reveal-group').forEach(function (el) { io.observe(el); });
	}

	/* --------------------- Stats count-up --------------------- */
	function formatFromTemplate(n, tpl) {
		// tpl is the original text like "100+", "99.9%", "5+" — we replicate its suffix/decimals.
		var hasPlus    = /\+\s*$/.test(tpl);
		var hasPercent = /%\s*$/.test(tpl);
		var decimals   = (tpl.match(/\.(\d+)/) || ['', ''])[1].length;
		var out = decimals > 0 ? n.toFixed(decimals) : String(Math.round(n));
		if (hasPercent) out += '%';
		if (hasPlus)    out += '+';
		return out;
	}

	function animateCount(el) {
		var tpl = el.getAttribute('data-value') || el.textContent;
		var target = parseFloat(tpl.replace(/[^0-9.]/g, ''));
		if (!isFinite(target)) return;
		el.classList.add('is-counting');
		var duration = 1200;
		var start    = performance.now();
		function tick(now) {
			var p = Math.min(1, (now - start) / duration);
			// ease-out cubic
			p = 1 - Math.pow(1 - p, 3);
			el.textContent = formatFromTemplate(target * p, tpl);
			if (p < 1) requestAnimationFrame(tick);
			else       el.textContent = tpl;
		}
		requestAnimationFrame(tick);
	}

	function initCounters() {
		if (prefersReduced || !('IntersectionObserver' in window)) return;
		var nums = $$('.ws-stats__num, .ws-hero__stats .ws-stat-num');
		if (!nums.length) return;
		// Freeze the original text so we can animate back to it.
		nums.forEach(function (n) { n.setAttribute('data-value', n.textContent); n.textContent = formatFromTemplate(0, n.getAttribute('data-value')); });
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) { animateCount(e.target); io.unobserve(e.target); }
			});
		}, { threshold: 0.5 });
		nums.forEach(function (n) { io.observe(n); });
	}

	function init() {
		initMobileNav();
		initNavScroll();
		initReveal();
		initCounters();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
