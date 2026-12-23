/**
 * Homepage only.
 * 1) The lens: a noisy, blurred chart fills the first screen; inside the glass the same chart is sharp and explained.
 *    It follows the pointer, rides the trend by itself, and opens up to the whole screen on scroll.
 * 2) The statement in the psychology section lights up word by word.
 * 3) The learning path draws itself as you scroll.
 * No libraries. Drawing stops when it is off screen. With "reduce motion" everything is shown still.
 */
(function () {
	'use strict';

	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
	var root = document.documentElement;

	/* ------------------------------------------------------------------ 1. Lens */
	(function () {
		var hero = document.getElementById('lens-hero');
		var cv = document.getElementById('lens');
		if (!hero || !cv || !cv.getContext) { return; }
		var ctx = cv.getContext('2d');
		var text = hero.querySelector('.lens-hero__text');
		var say = hero.querySelector('.lens-hero__say');
		var w = 0, h = 0, dpr = 1, base = null, clear = null, trend = [], step = 22, top0 = 0, chartH = 0, r0 = 150, floor = 0;
		var lens = { x: 0, y: 0, r: 0 }, pointer = { x: 0, y: 0, t: -1e9 }, running = false, visible = true, p = 0, last = 0;

		var rng = function (seed) {
			return function () { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; };
		};
		var curve = function (t) {
			return 0.14 + t * 0.52 + 0.13 * Math.sin(t * 9.4 + 0.4) + 0.045 * Math.sin(t * 23);
		};
		var yOf = function (v) { return top0 + (1 - v) * chartH; };
		var yTrend = function (x) { return yOf(curve(clamp(x / w, 0, 1))); };
		var layer = function (cw, ch) {
			var c = document.createElement('canvas');
			c.width = Math.max(1, Math.round(cw));
			c.height = Math.max(1, Math.round(ch));
			return c;
		};

		var build = function () {
			var box = cv.getBoundingClientRect();
			w = box.width; h = box.height;
			if (w < 50 || h < 50) { base = null; return; }   /* not laid out yet (background tab); the size watcher calls again */
			dpr = Math.min(window.devicePixelRatio || 1, w < 700 ? 2 : 1.6);
			cv.width = Math.round(w * dpr); cv.height = Math.round(h * dpr);
			var phone = w < 700;
			step = phone ? 15 : 22;
			/* the glass and the chart live in the space under the text, so nothing is ever covered */
			floor = text ? text.offsetTop + text.offsetHeight : h * 0.5;
			var space = Math.max(h - floor, h * 0.24);
			r0 = clamp(space * 0.45, 84, phone ? w * 0.34 : 190);
			top0 = h - space * 0.98;
			chartH = space * 0.9;

			var rand = rng(4201), n = Math.ceil(w / step) + 1, prev = curve(0), i, x, c = [];
			for (i = 0; i < n; i++) {
				var s = curve(i / (n - 1));
				var close = s + (rand() - 0.5) * 0.085;
				c.push({ x: i * step + step / 2, o: prev, c: close, hi: Math.max(prev, close) + rand() * 0.055, lo: Math.min(prev, close) - rand() * 0.055, j: rand() });
				prev = close;
			}

			/* the noise: small, pale, then enlarged so it turns soft */
			var k = 0.42, g;
			var small = layer(w * k, h * k);
			g = small.getContext('2d');
			g.scale(k, k);
			c.forEach(function (d) {
				g.globalAlpha = 0.34 + d.j * 0.4;
				g.fillStyle = g.strokeStyle = d.j > 0.5 ? '#48609C' : '#33477A';
				g.lineWidth = 2;
				var off = (d.j - 0.5) * chartH * 0.16;
				g.beginPath(); g.moveTo(d.x, yOf(d.hi) - 14 + off); g.lineTo(d.x, yOf(d.lo) + 14 + off); g.stroke();
				g.fillRect(d.x - step * 0.3, yOf(Math.max(d.o, d.c)) + off, step * 0.6, Math.max(4, Math.abs(yOf(d.o) - yOf(d.c)) * 1.5));
			});
			g.globalAlpha = 0.3; g.strokeStyle = '#6E8AD0'; g.lineWidth = 1.6;
			[0, 1, 2].forEach(function (q) {
				g.beginPath();
				for (x = 0; x <= w; x += 9) {
					var yy = yTrend(x) + (rand() - 0.5) * chartH * (0.34 + q * 0.12);
					if (x) { g.lineTo(x, yy); } else { g.moveTo(x, yy); }
				}
				g.stroke();
			});
			base = layer(w * dpr, h * dpr);
			g = base.getContext('2d');
			g.imageSmoothingQuality = 'high';
			g.drawImage(small, 0, 0, base.width, base.height);

			/* the clear picture */
			clear = layer(w * dpr, h * dpr);
			g = clear.getContext('2d');
			g.scale(dpr, dpr);
			g.strokeStyle = 'rgba(140,170,255,.10)'; g.lineWidth = 1;
			for (i = 0; i < 9; i++) {
				var gy = Math.round(top0 - chartH * 0.3 + i * chartH * 0.17) + 0.5;
				g.beginPath(); g.moveTo(0, gy); g.lineTo(w, gy); g.stroke();
			}
			c.forEach(function (d) {
				var up = d.c >= d.o;
				g.fillStyle = g.strokeStyle = up ? '#5B8CFF' : '#FF9A4D';
				g.globalAlpha = up ? 0.95 : 0.8;
				g.lineWidth = 1.6;
				g.beginPath(); g.moveTo(d.x, yOf(d.hi)); g.lineTo(d.x, yOf(d.lo)); g.stroke();
				var by = yOf(Math.max(d.o, d.c)), bh = Math.max(3, Math.abs(yOf(d.o) - yOf(d.c))), bw = step * 0.56;
				g.beginPath();
				if (g.roundRect) { g.roundRect(d.x - bw / 2, by, bw, bh, 2.5); } else { g.rect(d.x - bw / 2, by, bw, bh); }
				g.fill();
			});
			g.globalAlpha = 1;
			var line = function (shift) {
				g.beginPath();
				for (x = -4; x <= w + 4; x += 4) { if (x > -4) { g.lineTo(x, yTrend(x) + shift); } else { g.moveTo(x, yTrend(x) + shift); } }
			};
			g.setLineDash([2, 7]); g.lineCap = 'round'; g.lineWidth = 1.6; g.strokeStyle = 'rgba(190,210,255,.55)';
			line(chartH * 0.12); g.stroke();
			line(-chartH * 0.12); g.stroke();
			g.setLineDash([]);
			g.shadowColor = 'rgba(255,255,255,.75)'; g.shadowBlur = 14; g.lineWidth = 2.6; g.strokeStyle = '#fff';
			line(0); g.stroke();
			g.shadowBlur = 0;
			g.font = '700 ' + (phone ? 11 : 13) + 'px Vazirmatn, Tahoma, sans-serif';
			g.textAlign = 'center'; g.textBaseline = 'middle';
			try { g.direction = 'rtl'; } catch (e) { /* older browsers */ }
			var mark = function (fx, shift, label) {
				var mx = w * fx, my = yTrend(mx) + shift, tw = g.measureText(label).width + 20;
				g.fillStyle = 'rgba(8,14,30,.88)'; g.strokeStyle = 'rgba(160,190,255,.45)'; g.lineWidth = 1;
				g.beginPath();
				if (g.roundRect) { g.roundRect(mx - tw / 2, my - 13, tw, 26, 13); } else { g.rect(mx - tw / 2, my - 13, tw, 26); }
				g.fill(); g.stroke();
				g.fillStyle = '#EAF1FF'; g.fillText(label, mx, my + 1);
			};
			(phone ? [0.24, 0.5, 0.76] : [0.2, 0.36, 0.5, 0.64, 0.8]).forEach(function (fx, q) {
				var m = q % 3;
				mark(fx + 0.02, m === 0 ? -chartH * 0.17 : (m === 1 ? chartH * 0.17 : -chartH * 0.17), m === 0 ? 'روند' : (m === 1 ? 'حمایت' : 'مقاومت'));
			});

			if (!lens.r) { lens.x = w / 2; lens.y = clamp(yTrend(w / 2), floor + r0 + 14, h); lens.r = r0; }
		};

		var draw = function (now) {
			if (!base) { return; }
			var ease = Math.pow(p, 2.1);
			var auto = w / 2 + Math.sin(now * 0.00034) * w * (w < 700 ? 0.2 : 0.24);
			var held = now - pointer.t < 2600;
			var tx = held ? pointer.x : auto;
			var ty = yTrend(tx) + (held ? (pointer.y - yTrend(tx)) * 0.3 : Math.sin(now * 0.0009) * 5);
			ty = clamp(ty, floor + r0 + 14, Math.max(floor + r0 + 14, h - r0 * 0.8));
			tx = tx + (w / 2 - tx) * Math.min(1, ease * 2.4);
			ty = ty + (h / 2 - ty) * Math.min(1, ease * 2.4);
			var pull = reduce ? 1 : (p > 0.02 ? 0.2 : 0.06);
			lens.x += (tx - lens.x) * pull;
			lens.y += (ty - lens.y) * pull;
			lens.r = r0 + (Math.sqrt(w * w + h * h) * 0.62 - r0) * ease;

			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
			ctx.clearRect(0, 0, w, h);
			ctx.drawImage(base, 0, 0, w, h);

			var x = lens.x, y = lens.y, r = lens.r, g;
			/* halo */
			g = ctx.createRadialGradient(x, y, r * 0.9, x, y, r * 1.55);
			g.addColorStop(0, 'rgba(91,140,255,.55)'); g.addColorStop(0.28, 'rgba(91,140,255,.2)'); g.addColorStop(1, 'rgba(91,140,255,0)');
			ctx.fillStyle = g; ctx.beginPath(); ctx.arc(x, y, r * 1.55, 0, 6.2832); ctx.fill();
			/* glass body with the clear chart, slightly enlarged */
			ctx.save();
			ctx.beginPath(); ctx.arc(x, y, r, 0, 6.2832); ctx.clip();
			g = ctx.createRadialGradient(x, y - r * 0.4, r * 0.1, x, y, r);
			g.addColorStop(0, '#132349'); g.addColorStop(1, '#070C18');
			ctx.fillStyle = g; ctx.fillRect(x - r, y - r, r * 2, r * 2);
			var z = 1.28 - 0.2 * ease;
			ctx.translate(x, y); ctx.scale(z, z); ctx.translate(-x, -y);
			ctx.drawImage(clear, 0, 0, w, h);
			ctx.restore();
			/* thickness of the glass */
			var rim = clamp(1 - ease * 1.6, 0, 1);
			if (rim > 0) {
				ctx.globalAlpha = rim;
				g = ctx.createRadialGradient(x, y, r * 0.72, x, y, r);
				g.addColorStop(0, 'rgba(120,165,255,0)'); g.addColorStop(0.82, 'rgba(120,165,255,.10)'); g.addColorStop(1, 'rgba(170,200,255,.55)');
				ctx.fillStyle = g; ctx.beginPath(); ctx.arc(x, y, r, 0, 6.2832); ctx.fill();
				g = ctx.createLinearGradient(x - r, y - r, x + r, y + r);
				g.addColorStop(0, 'rgba(255,255,255,.95)'); g.addColorStop(0.45, 'rgba(120,165,255,.35)'); g.addColorStop(1, 'rgba(255,170,110,.8)');
				ctx.strokeStyle = g; ctx.lineWidth = 1.8; ctx.beginPath(); ctx.arc(x, y, r - 0.9, 0, 6.2832); ctx.stroke();
				ctx.lineCap = 'round';
				ctx.strokeStyle = 'rgba(255,255,255,.18)'; ctx.lineWidth = 9; ctx.beginPath(); ctx.arc(x, y, r - 13, 3.6, 4.55); ctx.stroke();
				ctx.strokeStyle = 'rgba(255,255,255,.75)'; ctx.lineWidth = 2.4; ctx.beginPath(); ctx.arc(x, y, r - 13, 3.7, 4.4); ctx.stroke();
				ctx.globalAlpha = 1;
			}
		};

		var frame = function (now) {
			if (!running) { return; }
			if (now - last > 15) { last = now; draw(now); }
			window.requestAnimationFrame(frame);
		};
		var play = function () {
			var go = visible && !document.hidden && !reduce;
			if (go && !running) { running = true; window.requestAnimationFrame(frame); }
			if (!go) { running = false; }
		};
		var scroll = function () {
			var box = hero.getBoundingClientRect(), room = box.height - h;
			p = room > 20 ? clamp(-box.top / room, 0, 1) : 0;
			if (text) {
				var o = clamp(1 - p * 3, 0, 1);
				text.style.opacity = o;
				text.style.transform = 'translateY(' + (-p * 120) + 'px)';
				text.style.visibility = o === 0 ? 'hidden' : 'visible';
			}
			if (say) {
				var q = clamp((p - 0.52) / 0.3, 0, 1);
				say.style.opacity = q;
				say.style.transform = 'translateY(' + ((1 - q) * 40) + 'px)';
			}
		};

		var start = function () {
			build();
			root.classList.add('has-lens');
			scroll();
			draw(0);
			play();
		};
		if (document.fonts && document.fonts.load) {
			document.fonts.load('700 13px Vazirmatn', 'روند').then(start, start);
		} else { start(); }

		var timer;
		var resized = function () {
			clearTimeout(timer);
			timer = setTimeout(function () {
				var box = cv.getBoundingClientRect();
				if (Math.abs(box.width - w) < 2 && Math.abs(box.height - h) < 2) { return; }
				lens.r = 0; build(); scroll(); draw(performance.now());
			}, 140);
		};
		if ('ResizeObserver' in window) { new ResizeObserver(resized).observe(cv); } else { window.addEventListener('resize', resized); }
		if (reduce) { return; }
		window.addEventListener('scroll', scroll, { passive: true });
		hero.addEventListener('pointermove', function (e) {
			var box = cv.getBoundingClientRect();
			pointer.x = e.clientX - box.left; pointer.y = e.clientY - box.top; pointer.t = performance.now();
		}, { passive: true });
		document.addEventListener('visibilitychange', play);
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (en) { visible = en[0].isIntersecting; play(); }).observe(hero);
		}
	})();

	/* ------------------------------------------------------------------ 2. Words, 3. Path */
	var words = [];
	var sayBox = document.querySelector('[data-words]');
	if (sayBox && !reduce) {
		var parts = sayBox.textContent.trim().split(/\s+/);
		sayBox.textContent = '';
		parts.forEach(function (t, i) {
			var s = document.createElement('span');
			s.textContent = t;
			sayBox.appendChild(s);
			if (i < parts.length - 1) { sayBox.appendChild(document.createTextNode(' ')); }
			words.push(s);
		});
		sayBox.classList.add('is-split');
	}

	var steps = document.querySelector('.steps');
	var svg = document.getElementById('steps-line');
	var cards = steps ? Array.prototype.slice.call(steps.querySelectorAll('.step')) : [];
	var len = 0, path, ghost, ball;
	var route = function () {
		if (!svg || !cards.length) { return; }
		var box = steps.getBoundingClientRect();
		svg.setAttribute('viewBox', '0 0 ' + box.width + ' ' + box.height);
		var pts = cards.map(function (c) {
			var b = c.getBoundingClientRect();
			return { x: b.left - box.left + b.width / 2, y: b.top - box.top, b: b.bottom - box.top, l: b.left - box.left, r: b.right - box.left };
		});
		var d;
		if (pts.length > 1 && Math.abs(pts[0].x - pts[1].x) > 40) {
			/* side by side: a rising line over the three candles, right to left */
			var up = 46;
			d = 'M' + box.width + ' ' + (pts[0].y + 6);
			var prev = { x: box.width, y: pts[0].y + 6 };
			pts.forEach(function (q) {
				var y = q.y - up, m = (prev.x + q.x) / 2;
				d += ' C' + m + ' ' + prev.y + ' ' + m + ' ' + y + ' ' + q.x + ' ' + y;
				prev = { x: q.x, y: y };
			});
			d += ' C' + (prev.x - 60) + ' ' + prev.y + ' ' + (prev.x / 2) + ' ' + (prev.y - 10) + ' 0 ' + (prev.y - 34);
		} else {
			d = 'M' + pts[0].x + ' ' + (pts[0].y - 46) + ' L' + pts[0].x + ' ' + (pts[pts.length - 1].b + 30);
		}
		path = svg.querySelector('.steps__draw'); ghost = svg.querySelector('.steps__ghost'); ball = svg.querySelector('.steps__ball');
		path.setAttribute('d', d); ghost.setAttribute('d', d);
		len = path.getTotalLength();
		path.style.strokeDasharray = len;
	};
	var tick = function () {
		var vh = window.innerHeight, b;
		if (words.length) {
			b = sayBox.getBoundingClientRect();
			var on = Math.round(clamp((vh * 0.86 - b.top) / (vh * 0.42 + b.height), 0, 1) * words.length);
			words.forEach(function (s, i) { s.classList.toggle('on', i < on); });
		}
		if (len) {
			b = steps.getBoundingClientRect();
			var q = reduce ? 1 : clamp((vh * 0.78 - b.top) / (b.height * 0.86), 0, 1);
			path.style.strokeDashoffset = len * (1 - q);
			var at = path.getPointAtLength(len * q);
			ball.setAttribute('transform', 'translate(' + at.x + ' ' + at.y + ')');
			cards.forEach(function (c, i) { c.classList.toggle('is-lit', q > (i + 0.35) / cards.length); });
		}
	};
	var queued = false;
	var ask = function () {
		if (queued) { return; }
		queued = true;
		window.requestAnimationFrame(function () { queued = false; tick(); });
	};
	route(); tick();
	window.addEventListener('scroll', ask, { passive: true });
	window.addEventListener('resize', function () { route(); ask(); });
	window.addEventListener('load', function () { route(); ask(); });
	if (document.fonts && document.fonts.ready) { document.fonts.ready.then(function () { route(); ask(); }); }
})();
