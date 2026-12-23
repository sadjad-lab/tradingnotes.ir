(function () {
	'use strict';

	// Header panels: the phone menu and the search field. One at a time; Escape or a tap outside closes them.
	var header = document.getElementById('site-header');
	var btn = document.getElementById('menu-btn');
	var nav = document.getElementById('site-nav');
	var sBtn = document.getElementById('search-btn');
	var sForm = document.getElementById('site-search');
	var showMenu = function (open) {
		if (!btn || !nav) { return; }
		nav.classList.toggle('is-open', open);
		btn.setAttribute('aria-expanded', open ? 'true' : 'false');
	};
	var showSearch = function (open) {
		if (!sBtn || !sForm) { return; }
		sForm.hidden = !open;
		sBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (open) { sForm.querySelector('input').focus(); }
	};
	if (btn && nav) {
		btn.addEventListener('click', function () { showSearch(false); showMenu(!nav.classList.contains('is-open')); });
	}
	if (sBtn && sForm) {
		sBtn.addEventListener('click', function () { showMenu(false); showSearch(sForm.hidden); });
	}
	if (header) {
		header.addEventListener('keydown', function (e) {
			if (e.key !== 'Escape') { return; }
			if (sForm && !sForm.hidden) { showSearch(false); sBtn.focus(); }
			if (nav && nav.classList.contains('is-open')) { showMenu(false); btn.focus(); }
		});
		document.addEventListener('click', function (e) { if (!header.contains(e.target)) { showMenu(false); showSearch(false); } });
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
