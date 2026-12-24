/**
 * Scroll behaviour, driven by attributes. Without JS, or with reduced motion,
 * everything is simply visible.
 *
 *   data-reveal="rise|wipe|lines"  waits below the screen (.is-wait), plays once on arrival
 *   data-stagger                   gives each child --i (its index) for delays
 *   data-progress                  sets --p from 0 to 1 while the element crosses the screen
 *   data-index                     its [data-index-row] items drive the layers in its [data-index-stage]
 *   data-morph-scope               its [data-morph-step] children drive the "morph" canvas inside it. When the
 *                                  steps are stacked in one place (phones), --d on each says how far it is from its turn
 */
(function () {
	'use strict';
	window.wsMotion = true;
	document.documentElement.classList.add('ws-js'); // It may have timed out, see wesponsive_js_flag().

	var all = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

	all('[data-stagger]').forEach(function (el) {
		Array.prototype.forEach.call(el.children, function (child, i) { child.style.setProperty('--i', i); });
	});

	var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var touch = window.matchMedia('(hover: none)').matches;
	if (window.IntersectionObserver && !calm) {
		// Pictures inside a story arrive like covers do.
		all('.ws-prose .wp-block-image img').forEach(function (el) { el.dataset.reveal = 'wipe'; });

		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				var el = e.target, top = e.boundingClientRect.top;
				// Anything already scrolled past counts as seen; only what is below the screen waits.
				if (e.isIntersecting || top < 0) { el.classList.remove('is-wait'); io.unobserve(el); }
				else if (top >= window.innerHeight) el.classList.add('is-wait');
			});
		}, { rootMargin: touch ? '0px 0px 10% 0px' : '0px 0px -8% 0px' });
		all('[data-reveal]').forEach(function (el) { io.observe(el); });

		// Nothing hovers on a touch screen: the project crossing the middle is the active one.
		if (touch) {
			var middle = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) { e.target.classList.toggle('is-here', e.isIntersecting); });
			}, { rootMargin: '-50% 0px -50% 0px' });
			all('.ws-wcard, .ws-windex__list li, .ws-case-next a').forEach(function (el) { middle.observe(el); });
		}
	}
	document.addEventListener('touchstart', function () {}, { passive: true }); // Safari shows :active only then

	all('[data-index]').forEach(index);
	function index(el) {
		var rows = all('[data-index-row]', el), stage = el.querySelector('[data-index-stage]');
		var layers = all('.ws-windex__layer', stage);
		var want = 0, on = 0, busy = false, held = false, queued = false;

		// One wipe at a time: when it ends, go straight to whatever is wanted by then.
		function wipe() {
			if (busy || want === on) return;
			var next = layers[want];
			busy = true;
			layers.forEach(function (l, n) { l.classList.toggle('was-on', n === on); l.classList.remove('is-on', 'from-top'); });
			next.classList.toggle('from-top', want < on);
			next.classList.add('is-on');
			on = want;
			setTimeout(function () { busy = false; wipe(); }, 620);
		}
		function show(n) {
			want = n;
			rows.forEach(function (r, i) { r.classList.toggle('is-on', i === n); });
			wipe();
		}
		// The stage is sticky; how far it has travelled decides which row is being read.
		function read() {
			queued = false;
			if (held || !stage.offsetHeight) return;
			var b = el.getBoundingClientRect(), top = parseFloat(getComputedStyle(stage).top) || 0;
			var p = (top - b.top) / Math.max(1, b.height - stage.offsetHeight);
			show(Math.max(0, Math.min(rows.length - 1, Math.floor(p * rows.length))));
		}
		function queue() { if (!queued) { queued = true; requestAnimationFrame(read); } }
		rows.forEach(function (row, n) {
			row.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { held = true; show(n); } });
			row.addEventListener('pointerleave', function () { held = false; });
			row.addEventListener('focusin', function () { if (row.querySelector(':focus-visible')) { held = true; show(n); } });
			row.addEventListener('focusout', function () { held = false; });
		});
		window.addEventListener('scroll', queue, { passive: true });
		window.addEventListener('resize', queue);
		show(0);
		read();
	}

	var tracks = all('[data-progress]');
	var scopes = all('[data-morph-scope]').map(function (el) {
		return { el: el, canvas: el.querySelector('canvas[data-chrome="morph"]'), steps: all('[data-morph-step]', el) };
	}).filter(function (s) { return s.canvas && s.steps.length > 1; });
	if (!tracks.length && !scopes.length) return;

	var clamp = function (n, max) { return Math.max(0, Math.min(max, n)); };
	var RUN = 1.1; // Screens of scroll the stacked steps share, as in home.css.
	var isStacked = function (s) { return s.steps[0].offsetTop === s.steps[1].offsetTop; };
	var left = function (s) { return s.el.getBoundingClientRect().bottom - s.steps[0].parentNode.getBoundingClientRect().bottom; };
	var queued = false;
	function update() {
		queued = false;
		var vh = window.innerHeight, mid = vh * 0.5;
		tracks.forEach(function (el) {
			var b = el.getBoundingClientRect();
			el.style.setProperty('--p', clamp((vh * 0.85 - b.top) / (b.height + vh * 0.35), 1).toFixed(4));
		});
		scopes.forEach(function (s) {
			var stacked = isStacked(s), last = s.steps.length - 1;
			var along = stacked ? clamp(1 - left(s) / (vh * RUN), 1) * last : 0;
			var centres = s.steps.map(function (st) { var b = st.getBoundingClientRect(); return b.top + b.height / 2; });
			var v = 0;
			for (var i = 1; i <= last; i++) {
				var t = clamp(stacked ? along - i + 1 : (mid - centres[i - 1]) / (centres[i] - centres[i - 1]), 1);
				v += clamp((t - 0.25) / 0.5, 1); // hold each shape while its text is centred
			}
			s.canvas.dataset.morph = v.toFixed(3);
			var active = Math.round(v);
			s.steps.forEach(function (st, n) {
				st.classList.toggle('is-active', n === active);
				if (stacked) st.style.setProperty('--d', clamp(v - n + 1, 2) - 1);
			});
		});
	}
	function queue() { if (!queued) { queued = true; requestAnimationFrame(update); } }
	// Tabbing into a stacked step that is not on stage scrolls to its turn.
	scopes.forEach(function (s) {
		s.steps.forEach(function (st, n) {
			st.addEventListener('focusin', function () {
				if (isStacked(s) && !st.classList.contains('is-active')) window.scrollBy(0, left(s) - (1 - n / (s.steps.length - 1)) * window.innerHeight * RUN);
			});
		});
	});
	window.addEventListener('scroll', queue, { passive: true });
	window.addEventListener('resize', queue);
	update();
})();
