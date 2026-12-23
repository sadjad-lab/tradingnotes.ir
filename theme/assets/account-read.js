/* Article pages: remembers reading progress in this browser (key ngr_read) and runs the «ذخیره برای بعد» button. */
(function () {
	'use strict';
	var body = document.querySelector('.article-main .prose'), h1 = document.querySelector('h1');
	if (body && h1) {
		var img = document.querySelector('.article-cover img'), key = 'ngr_read', best = 0, last = 0;
		var read = function () { try { var l = JSON.parse(localStorage.getItem(key) || '[]'); return Array.isArray(l) ? l : []; } catch (e) { return []; } };
		var old = read().filter(function (x) { return x && x.u === location.pathname; })[0];
		if (old) { best = last = Number(old.p) || 0; }
		var save = function () {
			var l = read().filter(function (x) { return x && x.u !== location.pathname; });
			l.unshift({ u: location.pathname, t: h1.textContent.trim().slice(0, 160), i: img ? (img.currentSrc || img.src) : '', p: Math.round(best), at: Date.now() });
			try { localStorage.setItem(key, JSON.stringify(l.slice(0, 30))); } catch (e) {}
			last = best;
		};
		var look = function () {
			var r = body.getBoundingClientRect();
			if (r.height > 0) { best = Math.max(best, Math.min(100, Math.max(0, (window.innerHeight - r.top) / r.height * 100))); }
			if (best >= 10 && best - last >= 5) { save(); }
		};
		var wait = 0;
		window.addEventListener('scroll', function () { if (!wait) { wait = setTimeout(function () { wait = 0; look(); }, 400); } }, { passive: true });
		window.addEventListener('pagehide', function () { look(); if (best > last && best >= 10) { save(); } });
	}

	var b = document.querySelector('button.save-btn');
	if (b) {
		b.addEventListener('click', function () {
			if (b.getAttribute('aria-busy') === 'true') { return; }
			b.setAttribute('aria-busy', 'true');
			var d = new FormData();
			d.append('action', 'negaresh_save'); d.append('n', b.dataset.n); d.append('id', b.dataset.id);
			fetch(b.dataset.url, { method: 'POST', body: d, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (j) {
					if (!j || !j.success) { throw 0; }
					b.setAttribute('aria-pressed', j.data.on ? 'true' : 'false');
					b.querySelector('span').textContent = j.data.on ? 'ذخیره شد' : 'ذخیره برای بعد';
				})
				.catch(function () { b.querySelector('span').textContent = 'ذخیره نشد؛ صفحه را تازه کنید'; })
				.then(function () { b.removeAttribute('aria-busy'); });
		});
	}
})();
