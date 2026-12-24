/**
 * Services page — marks the chapter being read in the sticky index.
 */
(function () {
	'use strict';
	var links = {};
	Array.prototype.forEach.call(document.querySelectorAll('.ws-subnav a'), function (a) { links[a.hash.slice(1)] = a; });
	if (!('IntersectionObserver' in window)) return;

	// A one-pixel line below the middle of the screen: exactly one chapter, or none, crosses it.
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) links[e.target.id].setAttribute('aria-current', 'true');
			else links[e.target.id].removeAttribute('aria-current');
		});
	}, { rootMargin: '-50% 0px -50% 0px' });
	Object.keys(links).forEach(function (id) { io.observe(document.getElementById(id)); });
})();
