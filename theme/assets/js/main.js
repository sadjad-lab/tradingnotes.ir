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

	// Header search: one button opens the field under the bar; Escape closes it.
	var sBtn = document.getElementById('search-btn');
	var sForm = document.getElementById('site-search');
	if (sBtn && sForm) {
		var showSearch = function (open) {
			sForm.hidden = !open;
			sBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) { sForm.querySelector('input').focus(); }
		};
		sBtn.addEventListener('click', function () { showSearch(sForm.hidden); });
		sForm.addEventListener('keydown', function (e) { if (e.key === 'Escape') { showSearch(false); sBtn.focus(); } });
	}

	// Back-to-top button.
	var top = document.getElementById('to-top');
	if (top) {
		var toggleTop = function () { top.hidden = window.scrollY < 700; };
		window.addEventListener('scroll', toggleTop, { passive: true });
		toggleTop();
		top.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
		});
	}

	// Article title: justified by default; if the last line would be a short orphan, balance the lines instead.
	var title = document.querySelector('.article-head__title');
	if (title) {
		var fitTitle = function () {
			title.classList.remove('is-balanced');
			var range = document.createRange();
			range.selectNodeContents(title);
			var rects = Array.prototype.slice.call(range.getClientRects());
			var lines = {};
			rects.forEach(function (x) {
				var k = Math.round(x.top / 6);
				lines[k] = lines[k] || { l: Infinity, r: -Infinity };
				lines[k].l = Math.min(lines[k].l, x.left);
				lines[k].r = Math.max(lines[k].r, x.right);
			});
			var keys = Object.keys(lines).sort(function (a, b) { return a - b; });
			if (keys.length < 2) { return; }
			var last = lines[keys[keys.length - 1]];
			if ((last.r - last.l) / title.getBoundingClientRect().width < 0.4) { title.classList.add('is-balanced'); }
		};
		fitTitle();
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(fitTitle); }
		var resizeTimer;
		window.addEventListener('resize', function () { clearTimeout(resizeTimer); resizeTimer = setTimeout(fitTitle, 150); });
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
