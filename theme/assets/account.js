/* User panel: password eye, reading history and weekly goal (kept only in this browser), double-submit guard. */
(function () {
	'use strict';
	var fa = function (n) { return Number(n).toLocaleString('fa-IR'); };

	document.querySelectorAll('.eye').forEach(function (b) {
		b.addEventListener('click', function () {
			var i = b.parentNode.querySelector('input'), on = i.type === 'password';
			i.type = on ? 'text' : 'password';
			b.setAttribute('aria-pressed', on ? 'true' : 'false');
			b.setAttribute('aria-label', on ? 'پنهان کردن رمز' : 'نمایش رمز');
		});
	});

	document.querySelectorAll('.acc form, .auth form').forEach(function (f) {
		f.addEventListener('submit', function (e) {
			var ask = f.getAttribute('data-ask');
			if (ask && !window.confirm(ask)) { e.preventDefault(); return; }
			var b = f.querySelector('button[type="submit"]');
			if (b && !e.defaultPrevented) { setTimeout(function () { b.disabled = true; }, 0); }
		});
	});
	// Coming back with the browser's Back button restores the page as it was left: unlock the buttons.
	window.addEventListener('pageshow', function (e) {
		if (e.persisted) { document.querySelectorAll('button[disabled]').forEach(function (b) { b.disabled = false; }); }
	});

	var list = [];
	try { list = JSON.parse(localStorage.getItem('ngr_read') || '[]'); } catch (e) { list = []; }
	if (!Array.isArray(list)) { list = []; }
	list = list.filter(function (x) { return x && typeof x.u === 'string' && x.u.charAt(0) === '/' && x.u.charAt(1) !== '/' && typeof x.t === 'string'; });

	var ring = document.querySelector('.acc-ring');
	if (ring) {
		var week = Date.now() - 6048e5, goal = 3;
		var n = list.filter(function (x) { return x.at > week && x.p >= 80; }).length;
		ring.querySelector('b').textContent = fa(Math.min(n, 99)) + ' از ' + fa(goal);
		requestAnimationFrame(function () { ring.querySelector('.fg').style.strokeDashoffset = 100 - Math.min(n / goal, 1) * 100; });
	}

	var box = document.querySelector('.acc-read');
	if (box && list.length) {
		box.textContent = '';
		list.slice(0, 3).forEach(function (x) {
			var a = document.createElement('a'), t = document.createElement('span'), b = document.createElement('b'), p = document.createElement('span'), im;
			a.href = x.u;
			if (x.i && /^https:\/\//.test(x.i)) { im = document.createElement('img'); im.src = x.i; im.alt = ''; im.loading = 'lazy'; } else { im = document.createElement('span'); im.className = 'ph'; }
			b.textContent = x.t;
			var pc = Math.max(0, Math.min(100, Math.round(x.p || 0)));
			p.className = 'acc-bar';
			p.style.setProperty('--p', pc + '%');
			p.textContent = pc >= 95 ? 'خوانده شد' : fa(pc) + '٪';
			t.appendChild(b); t.appendChild(p); a.appendChild(im); a.appendChild(t); box.appendChild(a);
		});
		var go = document.querySelector('.acc-continue');
		var half = list.filter(function (x) { return x.p < 95; })[0];
		if (go && half) { go.href = half.u; go.textContent = 'ادامه‌ی آخرین مقاله'; }
	}
})();
