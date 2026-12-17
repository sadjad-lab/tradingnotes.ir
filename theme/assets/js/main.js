(function () {
	'use strict';

	var btn = document.getElementById('menu-btn');
	var nav = document.getElementById('site-nav');
	if (btn && nav) {
		btn.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	// Header ad: show one of the variants at random (all are in the HTML; the first shows without JS).
	var adItems = document.querySelectorAll('.ad-bar [data-ad]');
	if (adItems.length > 1) {
		var pick = Math.floor(Math.random() * adItems.length);
		adItems.forEach(function (el, i) { el.hidden = i !== pick; });
	}

	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Reading progress bar (single articles).
	var bar = document.getElementById('progress-bar');
	var article = document.querySelector('.article-layout .prose');
	if (bar && article) {
		var update = function () {
			var r = article.getBoundingClientRect();
			var total = r.height - window.innerHeight * 0.5;
			var done = Math.min(Math.max(-r.top + window.innerHeight * 0.3, 0), Math.max(total, 1));
			bar.style.width = (total > 0 ? (done / total) * 100 : 0) + '%';
		};
		window.addEventListener('scroll', update, { passive: true });
		update();
	}

	// Table of contents: highlight the section being read.
	var links = document.querySelectorAll('.toc a');
	if (links.length && 'IntersectionObserver' in window) {
		var map = {};
		links.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting && map[e.target.id]) {
					links.forEach(function (a) { a.classList.remove('is-active'); });
					map[e.target.id].classList.add('is-active');
				}
			});
		}, { rootMargin: '-15% 0px -70% 0px' });
		Object.keys(map).forEach(function (id) {
			var el = document.getElementById(id);
			if (el) { io.observe(el); }
		});
		if (!reduce) { document.documentElement.style.scrollBehavior = 'smooth'; }
	}
})();
