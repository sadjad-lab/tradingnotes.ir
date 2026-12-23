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

	// Light / dark. Light is the default; the choice is remembered in this browser.
	var tBtn = document.getElementById('theme-btn');
	var html = document.documentElement;
	var bar0 = document.querySelector('meta[name="theme-color"]');
	var isDark = function () { return html.getAttribute('data-theme') === 'dark'; };
	var paint = function (dark) {
		if (dark) { html.setAttribute('data-theme', 'dark'); } else { html.removeAttribute('data-theme'); }
		label();
		document.dispatchEvent(new CustomEvent('negaresh:theme'));   // home.js redraws its canvases
	};
	var label = function () {
		if (bar0) { bar0.setAttribute('content', isDark() ? '#070C18' : '#EDF3FF'); }
		if (tBtn) { tBtn.setAttribute('aria-pressed', isDark() ? 'true' : 'false'); }
	};
	label();
	if (tBtn) {
		tBtn.addEventListener('click', function () {
			var dark = !isDark(), calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			try { localStorage.setItem('negaresh-theme', dark ? 'dark' : 'light'); } catch (e) { /* private mode: lasts for this page */ }
			html.classList.add('theme-swap');
			var done = function () { html.classList.remove('theme-swap'); };
			if (!document.startViewTransition || calm) { paint(dark); setTimeout(done, 60); return; }
			// The new theme opens from the button, the way the lens opens the chart.
			var b = tBtn.getBoundingClientRect(), x = b.left + b.width / 2, y = b.top + b.height / 2;
			var r = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));
			var move = document.startViewTransition(function () { paint(dark); });
			move.ready.then(function () {
				html.animate({ clipPath: ['circle(0px at ' + x + 'px ' + y + 'px)', 'circle(' + r + 'px at ' + x + 'px ' + y + 'px)'] }, { duration: 620, easing: 'cubic-bezier(.4, 0, .2, 1)', pseudoElement: '::view-transition-new(root)' });
			}, function () { /* skipped by the browser: the theme is already changed */ });
			move.finished.then(done, done);
		});
		window.addEventListener('storage', function (e) { if (e.key === 'negaresh-theme') { paint(e.newValue === 'dark'); } });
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
