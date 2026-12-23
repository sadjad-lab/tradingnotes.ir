/**
 * Homepage only.
 * 1) The lens: a noisy, blurred chart fills the first screen; inside the glass the same chart is sharp and explained.
 *    It follows the pointer, rides the trend by itself, and opens up to the whole screen on scroll.
 * 2) Text marked data-words lights up word by word.
 * 3) The mind: a pinned screen where one price line lives through fear, greed, bias and calm.
 * 3b) The market map: topic tiles with living drawings.
 * 4) The trend line: one route from the lens to the footer name, with a small lens riding it.
 * 5) A live compound-growth example.  6) Sections come into focus as they arrive.
 * Every colour drawn on a canvas comes from HUES below, one list per theme; the header button swaps them live.
 * No libraries. Drawing stops when it is off screen. With "reduce motion" everything is shown still.
 */
(function () {
	'use strict';

	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
	var root = document.documentElement;

	var HUES = {
		light: {
			noise: ['#8FA9DE', '#B4C5EA'], scribble: '#7C9BE0', grid: 'rgba(37,88,214,.12)', up: '#2F66F0', down: '#F07A1E', band: 'rgba(37,72,170,.5)',
			trend: '#0E2260', trendGlow: 'rgba(37,88,214,.35)', chip: 'rgba(255,255,255,.96)', chipLine: 'rgba(37,88,214,.35)', chipText: '#15306F',
			halo: ['rgba(59,113,255,.34)', 'rgba(59,113,255,.13)', 'rgba(59,113,255,0)'], glass: ['#FFFFFF', '#E1EBFF'],
			thick: ['rgba(70,120,255,0)', 'rgba(70,120,255,.08)', 'rgba(50,104,245,.36)'], edge: ['rgba(120,165,255,.95)', 'rgba(47,102,240,.75)', 'rgba(240,122,30,.9)'],
			shine: ['rgba(120,160,255,.16)', 'rgba(255,255,255,1)'],
			mix: 'source-over', mood: [[70, 104, 196, 0.34], [37, 88, 214, 0.4], [226, 100, 14, 0.42], [47, 102, 240, 0.44], [226, 100, 14, 0.4], [70, 116, 230, 0.2]],
			calm: '#0E2260', ball: ['#FFFFFF', '#BCD0FF'], ballLine: 'rgba(37,88,214,.85)', amber: '#F07A1E',
			ice: 'rgba(28,66,180,', blue: 'rgba(59,113,255,', amb: 'rgba(230,106,16,', plate: '#FFFFFF', coin: '#D8E4FF', coinLine: '#B9520A', dot: '#0E2260', faint: 'rgba(28,66,180,.14)', mark: 'rgba(14,34,96,.6)', ring: 'rgba(37,88,214,.85)'
		},
		dark: {
			noise: ['#48609C', '#33477A'], scribble: '#6E8AD0', grid: 'rgba(140,170,255,.10)', up: '#5B8CFF', down: '#FF9A4D', band: 'rgba(190,210,255,.55)',
			trend: '#FFFFFF', trendGlow: 'rgba(255,255,255,.75)', chip: 'rgba(8,14,30,.88)', chipLine: 'rgba(160,190,255,.45)', chipText: '#EAF1FF',
			halo: ['rgba(91,140,255,.55)', 'rgba(91,140,255,.2)', 'rgba(91,140,255,0)'], glass: ['#132349', '#070C18'],
			thick: ['rgba(120,165,255,0)', 'rgba(120,165,255,.10)', 'rgba(170,200,255,.55)'], edge: ['rgba(255,255,255,.95)', 'rgba(120,165,255,.35)', 'rgba(255,170,110,.8)'],
			shine: ['rgba(255,255,255,.18)', 'rgba(255,255,255,.75)'],
			mix: 'lighter', mood: [[104, 134, 214, 0.42], [157, 189, 255, 0.46], [255, 154, 77, 0.46], [110, 155, 255, 0.5], [255, 154, 77, 0.44], [150, 185, 255, 0.2]],
			calm: '#FFFFFF', ball: ['#3A5FC0', '#0A1230'], ballLine: 'rgba(214,228,255,.9)', amber: '#FF9A4D',
			ice: 'rgba(176,202,255,', blue: 'rgba(91,140,255,', amb: 'rgba(255,154,77,', plate: '#0B1530', coin: '#12224E', coinLine: '#FFC79B', dot: '#FFFFFF', faint: 'rgba(255,255,255,.16)', mark: 'rgba(255,255,255,.7)', ring: 'rgba(222,233,255,.92)'
		}
	};
	var HUE, repaint = [];
	var pick = function () { HUE = HUES[root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light']; };
	pick();
	document.addEventListener('negaresh:theme', function () { pick(); repaint.forEach(function (f) { f(); }); });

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
				g.fillStyle = g.strokeStyle = HUE.noise[d.j > 0.5 ? 0 : 1];
				g.lineWidth = 2;
				var off = (d.j - 0.5) * chartH * 0.16;
				g.beginPath(); g.moveTo(d.x, yOf(d.hi) - 14 + off); g.lineTo(d.x, yOf(d.lo) + 14 + off); g.stroke();
				g.fillRect(d.x - step * 0.3, yOf(Math.max(d.o, d.c)) + off, step * 0.6, Math.max(4, Math.abs(yOf(d.o) - yOf(d.c)) * 1.5));
			});
			g.globalAlpha = 0.3; g.strokeStyle = HUE.scribble; g.lineWidth = 1.6;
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
			g.strokeStyle = HUE.grid; g.lineWidth = 1;
			for (i = 0; i < 9; i++) {
				var gy = Math.round(top0 - chartH * 0.3 + i * chartH * 0.17) + 0.5;
				g.beginPath(); g.moveTo(0, gy); g.lineTo(w, gy); g.stroke();
			}
			c.forEach(function (d) {
				var up = d.c >= d.o;
				g.fillStyle = g.strokeStyle = up ? HUE.up : HUE.down;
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
			g.setLineDash([2, 7]); g.lineCap = 'round'; g.lineWidth = 1.6; g.strokeStyle = HUE.band;
			line(chartH * 0.12); g.stroke();
			line(-chartH * 0.12); g.stroke();
			g.setLineDash([]);
			g.shadowColor = HUE.trendGlow; g.shadowBlur = 14; g.lineWidth = 2.6; g.strokeStyle = HUE.trend;
			line(0); g.stroke();
			g.shadowBlur = 0;
			g.font = '700 ' + (phone ? 11 : 13) + 'px Vazirmatn, Tahoma, sans-serif';
			g.textAlign = 'center'; g.textBaseline = 'middle';
			try { g.direction = 'rtl'; } catch (e) { /* older browsers */ }
			var mark = function (fx, shift, label) {
				var mx = w * fx, my = yTrend(mx) + shift, tw = g.measureText(label).width + 20;
				g.fillStyle = HUE.chip; g.strokeStyle = HUE.chipLine; g.lineWidth = 1;
				g.beginPath();
				if (g.roundRect) { g.roundRect(mx - tw / 2, my - 13, tw, 26, 13); } else { g.rect(mx - tw / 2, my - 13, tw, 26); }
				g.fill(); g.stroke();
				g.fillStyle = HUE.chipText; g.fillText(label, mx, my + 1);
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
			g.addColorStop(0, HUE.halo[0]); g.addColorStop(0.28, HUE.halo[1]); g.addColorStop(1, HUE.halo[2]);
			ctx.fillStyle = g; ctx.beginPath(); ctx.arc(x, y, r * 1.55, 0, 6.2832); ctx.fill();
			/* glass body with the clear chart, slightly enlarged */
			ctx.save();
			ctx.beginPath(); ctx.arc(x, y, r, 0, 6.2832); ctx.clip();
			g = ctx.createRadialGradient(x, y - r * 0.4, r * 0.1, x, y, r);
			g.addColorStop(0, HUE.glass[0]); g.addColorStop(1, HUE.glass[1]);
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
				g.addColorStop(0, HUE.thick[0]); g.addColorStop(0.82, HUE.thick[1]); g.addColorStop(1, HUE.thick[2]);
				ctx.fillStyle = g; ctx.beginPath(); ctx.arc(x, y, r, 0, 6.2832); ctx.fill();
				g = ctx.createLinearGradient(x - r, y - r, x + r, y + r);
				g.addColorStop(0, HUE.edge[0]); g.addColorStop(0.45, HUE.edge[1]); g.addColorStop(1, HUE.edge[2]);
				ctx.strokeStyle = g; ctx.lineWidth = 1.8; ctx.beginPath(); ctx.arc(x, y, r - 0.9, 0, 6.2832); ctx.stroke();
				ctx.lineCap = 'round';
				ctx.strokeStyle = HUE.shine[0]; ctx.lineWidth = 9; ctx.beginPath(); ctx.arc(x, y, r - 13, 3.6, 4.55); ctx.stroke();
				ctx.strokeStyle = HUE.shine[1]; ctx.lineWidth = 2.4; ctx.beginPath(); ctx.arc(x, y, r - 13, 3.7, 4.4); ctx.stroke();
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
		repaint.push(function () { build(); draw(performance.now()); });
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

	/* ------------------------------------------------------------------ Shared bits for everything below the lens */
	var one = function (s, r) { return (r || document).querySelector(s); };
	var all = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
	var smooth = function (a, b, v) { v = clamp((v - a) / (b - a), 0, 1); return v * v * (3 - 2 * v); };
	var jobs = [], asked = false;      /* run once per frame while the page scrolls */
	var ask = function () {
		if (asked) { return; }
		asked = true;
		window.requestAnimationFrame(function () { asked = false; jobs.forEach(function (f) { f(); }); });
	};
	if (!reduce) { root.classList.add('has-motion'); }

	/* ------------------------------------------------------------------ 2. Text lit word by word */
	(reduce ? [] : all('[data-words]')).forEach(function (box) {
		var words = [], lit = -1;
		var split = function (node) {
			Array.prototype.slice.call(node.childNodes).forEach(function (n) {
				if (n.nodeType === 1) { split(n); return; }
				if (n.nodeType !== 3) { return; }
				var bits = document.createDocumentFragment();
				n.textContent.split(/(\s+)/).forEach(function (t) {
					if (!t) { return; }
					if (/^\s+$/.test(t)) { bits.appendChild(document.createTextNode(' ')); return; }
					var s = document.createElement('span');
					s.textContent = t;
					bits.appendChild(s);
					words.push(s);
				});
				node.replaceChild(bits, n);
			});
		};
		split(box);
		box.classList.add('is-split');
		jobs.push(function () {
			var vh = window.innerHeight, b = box.getBoundingClientRect();
			var on = Math.round(clamp((vh * 0.88 - b.top) / (vh * 0.34 + b.height), 0, 1) * words.length);
			if (on === lit) { return; }
			lit = on;
			words.forEach(function (s, i) { s.classList.toggle('on', i < on); });
		});
	});

	/* ------------------------------------------------------------------ 3. The mind: one price line under four moods */
	(function () {
		var sec = one('#mind'), cv = one('#strands');
		if (!sec || !cv || !cv.getContext || reduce) { return; }
		var pin = one('.mind__pin', sec), ctx = cv.getContext('2d');
		var slides = [one('.mind__open', sec)].concat(all('.mind__cols > div', sec), [one('.mind__end', sec)]);
		var w = 0, h = 0, dpr = 1, top = 0, tall = 0, lines = 28, dots = 72;
		var q = 0, aim = 0, seen = false, running = false, last = 0;
		var hand = { x: -999, y: 0, f: 0, to: 0 };

		/* u: 0..1 across the screen, s: -1..1 place in the bundle, k: number of the line, t: seconds. Result: 0 bottom, 1 top. */
		var mood = [
			function (u, s, k, t) { return 0.5 + 0.1 * Math.sin(u * 5 + 0.6) + s * 0.36 * Math.sin(u * (2.2 + (k % 5) * 0.55) + t * 0.32 + k * 0.7); },
			/* fear: the floor gives way and everything shakes */
			function (u, s, k, t) {
				var fall = smooth(0.26, 0.68, u);
				return 0.86 - 0.76 * fall + 0.05 * Math.sin(u * 11 + t * 0.5) * (1 - fall) + s * (0.05 + 0.13 * fall) * Math.sin(u * 6 + k + t * 0.7) + 0.04 * fall * Math.sin(u * 74 + k * 2.1 + t * 12);
			},
			/* greed: straight up, faster and faster */
			function (u, s, k, t) {
				var up = Math.pow(u, 2.8);
				return 0.1 + 0.86 * up + 0.035 * Math.sin(u * 15 - t * 2) * (1 - up) + s * (0.05 + 0.11 * u) * Math.sin(u * 5 - t * 1.5 + k * 0.5);
			},
			/* bias: two stories told from the same chart */
			function (u, s, k, t) {
				var side = k % 2 ? 1 : -1, part = smooth(0.2, 0.74, u);
				return 0.5 + side * 0.36 * part + 0.08 * Math.sin(u * 9 + 0.5) * (1 - part) + s * 0.07 * Math.sin(u * 7 + k + t * 0.6);
			},
			/* calm: one clear line */
			function (u, s, k, t) { return 0.22 + 0.5 * u + 0.12 * Math.sin(u * 8.4 + 0.4) + s * 0.014 * Math.sin(u * 9 + t * 0.6 + k); }
		];
		var tint = function (i, k) {
			return HUE.mood[i < 3 ? i : (i === 4 ? 5 : (k % 2 ? 3 : 4))];
		};

		var fit = function () {
			root.classList.toggle('has-mind', window.innerHeight >= 560);
			var b = cv.getBoundingClientRect();
			w = b.width; h = b.height;
			if (w < 50 || h < 50) { w = 0; return; }
			var phone = w < 700;
			dpr = Math.min(window.devicePixelRatio || 1, phone ? 2 : 1.5);
			cv.width = Math.round(w * dpr); cv.height = Math.round(h * dpr);
			lines = phone ? 18 : 28; dots = phone ? 42 : 76;
			top = 0;
			slides.forEach(function (s) { top = Math.max(top, s.offsetTop + s.offsetHeight); });
			top += 18;
			tall = Math.max(120, h - (phone ? 118 : 124) - top);
		};
		var draw = function (now) {
			var t = now / 1000, i = Math.min(3, Math.floor(q)), f = smooth(0.24, 0.8, q - i), a = mood[i], b = mood[i + 1];
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
			ctx.clearRect(0, 0, w, h);
			ctx.globalCompositeOperation = HUE.mix;
			ctx.lineJoin = ctx.lineCap = 'round';
			ctx.lineWidth = 1.2;
			hand.f += (hand.to - hand.f) * 0.08;
			var trace = function (s, k) {
				var px, py, n, u, x, y;
				ctx.beginPath();
				for (n = 0; n <= dots; n++) {
					u = n / dots;
					x = -10 + u * (w + 20);
					y = top + (1 - (a(u, s, k, t) * (1 - f) + b(u, s, k, t) * f)) * tall;
					if (hand.f > 0.01) {
						var dx = x - hand.x, dy = y - hand.y, d2 = dx * dx + dy * dy;
						y += dy / (Math.sqrt(d2) + 1) * Math.exp(-d2 / 11000) * hand.f * 54;
					}
					if (!n) { ctx.moveTo(x, y); } else { ctx.quadraticCurveTo(px, py, (px + x) / 2, (py + y) / 2); }
					px = x; py = y;
				}
				ctx.stroke();
			};
			for (var k = 0; k < lines; k++) {
				var c = tint(i, k), d = tint(i + 1, k), m = [0, 1, 2, 3].map(function (j) { return c[j] + (d[j] - c[j]) * f; });
				ctx.strokeStyle = 'rgba(' + Math.round(m[0]) + ',' + Math.round(m[1]) + ',' + Math.round(m[2]) + ',' + m[3].toFixed(3) + ')';
				trace((k / (lines - 1) - 0.5) * 2, k);
			}
			var calm = i === 3 ? f : 0;
			if (calm > 0.01) {
				ctx.globalAlpha = calm;
				ctx.strokeStyle = 'rgba(91,140,255,.2)'; ctx.lineWidth = 12; trace(0, 0);
				ctx.strokeStyle = HUE.calm; ctx.lineWidth = 2.4; trace(0, 0);
				ctx.globalCompositeOperation = 'source-over';
				var u = 0.1 + 0.72 * smooth(3.3, 4, q), x = -10 + u * (w + 20), y = top + (1 - mood[4](u, 0, 0, t)) * tall, r = w < 700 ? 22 : 34;
				var g = ctx.createRadialGradient(x, y, r * 0.8, x, y, r * 2);
				g.addColorStop(0, 'rgba(91,140,255,.5)'); g.addColorStop(1, 'rgba(91,140,255,0)');
				ctx.fillStyle = g; ctx.beginPath(); ctx.arc(x, y, r * 2, 0, 6.2832); ctx.fill();
				g = ctx.createRadialGradient(x, y - r * 0.45, r * 0.1, x, y, r);
				g.addColorStop(0, HUE.ball[0]); g.addColorStop(1, HUE.ball[1]);
				ctx.fillStyle = g; ctx.beginPath(); ctx.arc(x, y, r, 0, 6.2832); ctx.fill();
				ctx.strokeStyle = HUE.ballLine; ctx.lineWidth = 1.5; ctx.stroke();
				ctx.fillStyle = 'rgba(255,154,77,.32)'; ctx.beginPath(); ctx.arc(x, y, r * 0.36, 0, 6.2832); ctx.fill();
				ctx.fillStyle = HUE.amber; ctx.beginPath(); ctx.arc(x, y, r * 0.18, 0, 6.2832); ctx.fill();
				ctx.globalAlpha = 1;
			}
			slides.forEach(function (s, j) {
				var o = clamp(1 - (Math.abs(q - j) - 0.24) / 0.2, 0, 1);
				s.style.opacity = o;
				s.style.transform = 'translateY(' + ((j - q) * 54).toFixed(1) + 'px)';
			});
		};
		var frame = function (now) {
			if (!running) { return; }
			var dt = Math.min(60, now - last);
			last = now;
			q += (aim - q) * (1 - Math.exp(-dt / 110));
			if (w && root.classList.contains('has-mind')) { draw(now); }
			window.requestAnimationFrame(frame);
		};
		var play = function () {
			var go = seen && !document.hidden;
			if (go && !running) { running = true; last = performance.now(); window.requestAnimationFrame(frame); }
			if (!go) { running = false; }
		};
		jobs.push(function () {
			var b = sec.getBoundingClientRect();
			aim = clamp(clamp(-b.top / Math.max(1, b.height - window.innerHeight), 0, 1) * 4.5 - 0.22, 0, 4);
		});
		repaint.push(function () { if (w && root.classList.contains('has-mind')) { draw(performance.now()); } });
		fit();
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(fit); }
		if ('ResizeObserver' in window) { new ResizeObserver(fit).observe(pin); } else { window.addEventListener('resize', fit); }
		window.addEventListener('resize', function () {
			root.classList.toggle('has-mind', window.innerHeight >= 560);
			if (!root.classList.contains('has-mind')) { slides.forEach(function (s) { s.style.opacity = s.style.transform = ''; }); }
		});
		pin.addEventListener('pointermove', function (e) {
			var b = cv.getBoundingClientRect();
			hand.x = e.clientX - b.left; hand.y = e.clientY - b.top; hand.to = 1;
		}, { passive: true });
		pin.addEventListener('pointerleave', function () { hand.to = 0; });
		document.addEventListener('visibilitychange', play);
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (en) { seen = en[0].isIntersecting; play(); }).observe(sec);
		} else { seen = true; play(); }
	})();

	/* ------------------------------------------------------------------ 3b. The market map: every topic is a tile with its own living drawing */
	(function () {
		var map = one('.map');
		if (!map || !document.createElement('canvas').getContext) { return; }
		var ICE, BLUE, AMB, PI2 = 6.2832;
		var dye = function () { ICE = HUE.ice; BLUE = HUE.blue; AMB = HUE.amb; };
		dye();
		var frac = function (v) { return v - Math.floor(v); };
		var line = function (c, n, f, color, width) {
			c.beginPath();
			for (var i = 0; i <= n; i++) { var p = f(i / n); if (i) { c.lineTo(p[0], p[1]); } else { c.moveTo(p[0], p[1]); } }
			c.strokeStyle = color; c.lineWidth = width; c.stroke();
		};
		var glow = function (c, n, f, color, a, width) { line(c, n, f, color + a * 0.2 + ')', width * 5); line(c, n, f, color + a + ')', width); };
		var disc = function (c, x, y, r, color) { c.beginPath(); c.arc(x, y, r, 0, PI2); c.fillStyle = color; c.fill(); };
		var spark = function (c, x, y, r) { disc(c, x, y, r * 2.8, AMB + '.2)'); disc(c, x, y, r, HUE.amber); };

		/* W, H: free space above the label. t: this tile's own clock. e: 0 resting .. 1 pointed at. */
		var art = {
			candles: function (c, W, H, t, e) {
				var s = clamp(W / 17, 12, 24), off = t * 0.7, first = Math.floor(off), edge = W * 0.84, x, i, y0, y1, live;
				var price = function (k) { return 0.5 + 0.27 * Math.sin(k * 0.36) + 0.13 * Math.sin(k * 0.87 + 1) + 0.06 * Math.sin(k * 2.3); };
				var Y = function (p) { return H * (0.98 - 0.86 * p); };
				for (i = first; (x = (i - off) * s + s * 0.2) < edge; i++) {
					var o = price(i - 1), z = price(i), done = clamp((edge - x) / s, 0, 1);
					z = o + (z - o) * done + (1 - done) * 0.05 * Math.sin(t * 9);
					var up = z >= o, tail = 0.035 + 0.05 * Math.abs(Math.sin(i * 7.1));
					y0 = Y(Math.max(o, z)); y1 = Y(Math.min(o, z));
					c.fillStyle = up ? ICE + (0.88 + 0.12 * e) + ')' : BLUE + (0.62 + 0.3 * e) + ')';
					c.fillRect(x + s * 0.28 - 0.6, Y(Math.max(o, z) + tail * done), 1.2, Y(Math.min(o, z) - tail * done) - Y(Math.max(o, z) + tail * done));
					c.fillRect(x, y0, s * 0.56, Math.max(2, y1 - y0));
					live = [x + s * 0.28, Y(z)];
				}
				c.setLineDash([2, 6]);
				line(c, 1, function (u) { return [live[0] + 8 + u * (W - live[0]), live[1]]; }, AMB + '.75)', 1.4);
				c.setLineDash([]);
				spark(c, live[0], live[1], 3.4);
			},
			chain: function (c, W, H, t, e) {
				var n = W > 240 ? 15 : 10, R = Math.sqrt(W * H / n) * 1.55, p = [], i, j, k = 0;
				for (i = 0; i < n; i++) { p.push([W * (0.07 + 0.86 * frac(i * 0.7549 + 0.12)) + 9 * Math.sin(t * 0.5 + i * 2), H * (0.14 + 0.78 * frac(i * 0.5698 + 0.35)) + 8 * Math.cos(t * 0.42 + i * 3)]); }
				for (i = 0; i < n; i++) {
					for (j = i + 1; j < n; j++) {
						var d = Math.hypot(p[i][0] - p[j][0], p[i][1] - p[j][1]);
						if (d > R) { continue; }
						line(c, 1, function (u) { return u ? p[j] : p[i]; }, ICE + ((1 - d / R) * (0.5 + 0.4 * e) + 0.08).toFixed(3) + ')', 1.1);
						if (k++ % 3 === 0) { var f = frac(t * 0.36 + k * 0.37); disc(c, p[i][0] + (p[j][0] - p[i][0]) * f, p[i][1] + (p[j][1] - p[i][1]) * f, 2, AMB + '.95)'); }
					}
				}
				p.forEach(function (q, m) {
					var r = m % 4 ? 4 : 7.5;
					c.save(); c.translate(q[0], q[1]); c.rotate(0.785);
					c.fillStyle = HUE.plate; c.strokeStyle = ICE + (0.7 + 0.3 * e) + ')'; c.lineWidth = 1.4;
					c.fillRect(-r, -r, r * 2, r * 2); c.strokeRect(-r, -r, r * 2, r * 2);
					c.restore();
					if (!(m % 4)) { disc(c, q[0], q[1], 2.4, ICE + '1)'); }
				});
			},
			pair: function (c, W, H, t, e) {
				var a = function (u) { return 0.52 + 0.24 * Math.sin(u * 6 + t * 0.6) + 0.08 * Math.sin(u * 15 - t * 0.9); };
				var A = function (u) { return [u * W, H * a(u)]; }, B = function (u) { return [u * W, H * (1.06 - a(u) + 0.03 * Math.sin(u * 21 + t))]; };
				var last = 0, i, u, g = 48;
				c.beginPath();
				for (i = 0; i <= g; i++) { u = A(i / g); if (i) { c.lineTo(u[0], u[1]); } else { c.moveTo(u[0], u[1]); } }
				for (i = g; i >= 0; i--) { u = B(i / g); c.lineTo(u[0], u[1]); }
				c.fillStyle = BLUE + (0.1 + 0.1 * e) + ')'; c.fill();
				glow(c, g, A, ICE, 0.7 + 0.3 * e, 1.8); glow(c, g, B, AMB, 0.6 + 0.3 * e, 1.6);
				for (i = 0; i <= g; i++) {
					u = A(i / g)[1] - B(i / g)[1];
					if (last * u < 0) { disc(c, i / g * W, A(i / g)[1], 7, HUE.faint); disc(c, i / g * W, A(i / g)[1], 2.8, HUE.dot); }
					last = u;
				}
			},
			trend: function (c, W, H, t, e) {
				var go = frac(t * 0.13) * 1.35, p = Math.min(1, go), a = 1 - clamp((go - 1.2) / 0.15, 0, 1), tri = function (u) { return Math.abs(frac(u * 3.5) * 2 - 1); };
				var low = function (u) { return [W * (0.06 + 0.88 * u), H * (0.95 - 0.52 * u)]; }, high = function (u) { var q = low(u); return [q[0], q[1] - H * 0.36]; };
				var path = function (u) { var q = low(u), k = tri(u + 1 / 7); return [q[0], q[1] - H * 0.36 * k - H * 0.02 * Math.sin(u * 70)]; };
				c.setLineDash([2, 6]);
				line(c, 1, low, ICE + '.55)', 1.3); line(c, 1, high, ICE + '.55)', 1.3);
				c.setLineDash([]);
				c.globalAlpha *= a;
				glow(c, 90, function (u) { return path(u * p); }, ICE, 0.75 + 0.25 * e, 2);
				for (var k = 1; k < 7; k++) { var u = k / 7; if (u < p) { var z = path(u); c.beginPath(); c.arc(z[0], z[1], 5, 0, PI2); c.strokeStyle = AMB + '.8)'; c.lineWidth = 1.3; c.stroke(); } }
				var h = path(p); spark(c, h[0], h[1], 3.4);
			},
			basket: function (c, W, H, t, e) {
				var r = Math.min(W * 0.28, H * 0.36), x = W / 2, y = H * 0.54, parts = [0.32, 0.24, 0.18, 0.15, 0.11], a = t * 0.22, op = [0.95, 0.66, 0.46, 0.32], i;
				c.lineCap = 'butt';
				parts.forEach(function (s, k) {
					var end = a + s * PI2, m = (a + end) / 2, out = k === 4 ? 5 + 4 * Math.sin(t * 1.3) + 4 * e : 0;
					c.beginPath(); c.arc(x + Math.cos(m) * out, y + Math.sin(m) * out, r, a + 0.045, end - 0.045);
					c.strokeStyle = k === 4 ? HUE.amber : ICE + op[k] * (0.75 + 0.25 * e) + ')'; c.lineWidth = r * 0.3; c.stroke();
					a = end;
				});
				for (i = 0; i < 40; i++) { a = i / 40 * PI2 - t * 0.12; disc(c, x + Math.cos(a) * r * 1.34, y + Math.sin(a) * r * 1.34, 0.9, ICE + '.5)'); }
				disc(c, x, y, r * 0.2, ICE + (0.12 + 0.1 * Math.sin(t * 1.3)) + ')');
			},
			globe: function (c, W, H, t, e) {
				var R = Math.min(W * 0.33, H * 0.42), x = W / 2, y = H * 0.54, i, k, a = 0.42 + 0.35 * e;
				var g = c.createRadialGradient(x - R * 0.3, y - R * 0.4, R * 0.1, x, y, R);
				g.addColorStop(0, BLUE + '.34)'); g.addColorStop(1, BLUE + '.03)'); disc(c, x, y, R, g);
				c.lineWidth = 1.1;
				for (i = 0; i < 7; i++) {
					k = Math.cos(t * 0.3 + i * Math.PI / 7);
					c.beginPath(); c.ellipse(x, y, Math.abs(k) * R, R, 0, 0, PI2); c.strokeStyle = ICE + a * (0.45 + 0.4 * Math.abs(k)) + ')'; c.stroke();
				}
				[-0.6, -0.22, 0.22, 0.6].forEach(function (s) { var w = R * Math.sqrt(1 - s * s); c.beginPath(); c.ellipse(x, y + s * R, w, w * 0.14, 0, 0, PI2); c.strokeStyle = ICE + a * 0.6 + ')'; c.stroke(); });
				c.beginPath(); c.arc(x, y, R, 0, PI2); c.strokeStyle = ICE + '.85)'; c.lineWidth = 1.5; c.stroke();
				var o = t * 0.8, ox = Math.cos(o) * R * 1.34, oy = Math.sin(o) * R * 0.34, tilt = -0.32;
				c.beginPath(); c.ellipse(x, y, R * 1.34, R * 0.34, tilt, 0, PI2); c.strokeStyle = AMB + '.42)'; c.lineWidth = 1.2; c.stroke();
				if (Math.sin(o) > -0.2 || Math.abs(ox) > R) { spark(c, x + ox * Math.cos(tilt) - oy * Math.sin(tilt), y + ox * Math.sin(tilt) + oy * Math.cos(tilt), 3.2); }
			},
			mind: function (c, W, H, t, e) {
				var S = Math.min(W * 0.24, H * 0.46), P = function (u) {
					var m = smooth(0.52, 0.72, u), r = (1 - m) * S * (0.62 + 0.38 * Math.sin(u * 53 + t * 0.4)), g = u * 118 + 0.5 * Math.sin(u * 31 + t * 0.3);
					return [W * 0.72 - W * 0.78 * clamp((u - 0.5) / 0.5, 0, 1) + r * Math.sin(g), H * 0.54 + r * Math.cos(g) + m * H * 0.13 * Math.sin(u * 26 - t * 1.4)];
				};
				glow(c, 320, P, ICE, 0.62 + 0.35 * e, 1.4);
				var q = P(0.68 + 0.26 * frac(t * 0.16)); spark(c, q[0], q[1], 3.2);
			},
			stack: function (c, W, H, t, e) {
				var n = W > 240 ? 6 : 5, r = Math.min(W * 0.36 / n, 26), gap = Math.min(H * 0.082, r * 0.62), k, i, x, y, now = Math.floor(t * 0.45), f = frac(t * 0.45);
				for (k = 0; k < n; k++) {
					x = W / 2 + (k - (n - 1) / 2) * r * 2.45;
					var tall = Math.round(1 + k * 8.4 / (n - 1)), on = now % n === k, drop = 1 - Math.pow(1 - clamp(f * 2, 0, 1), 3);
					for (i = 0; i <= tall; i++) {
						var top = i === tall;
						y = H * 0.94 - i * gap;
						if (top) { if (!on) { continue; } y -= (1 - drop) * 26; c.save(); c.globalAlpha *= drop * (1 - clamp((f - 0.8) / 0.2, 0, 1)); }
						c.beginPath(); c.ellipse(x, y, r, r * 0.32, 0, 0, PI2);
						c.fillStyle = top ? HUE.amber : HUE.coin; c.fill();
						c.strokeStyle = top ? HUE.coinLine : ICE + (0.35 + 0.5 * i / tall + 0.15 * e) + ')'; c.lineWidth = 1.2; c.stroke();
						if (top) { c.restore(); }
					}
				}
			},
			lens: function (c, W, H, t, e) {
				var calm = function (u) { return H * (0.72 - 0.34 * u + 0.12 * Math.sin(u * 8)); };
				var noise = function (u) { return [u * W, calm(u) + H * 0.15 * (Math.sin(u * 90) * 0.6 + Math.sin(u * 151 + 1) * 0.5) * (0.8 + 0.2 * Math.sin(t))]; };
				var at = 0.5 + 0.28 * Math.sin(t * 0.55), r = Math.min(W * 0.2, H * 0.29), x = at * W, y = calm(at);
				line(c, 110, noise, ICE + (0.34 + 0.2 * e) + ')', 1.2);
				disc(c, x, y, r * 1.35, BLUE + '.16)'); disc(c, x, y, r, HUE.plate);
				c.save(); c.beginPath(); c.arc(x, y, r, 0, PI2); c.clip();
				glow(c, 60, function (u) { return [u * W, calm(u)]; }, ICE, 1, 2.4); c.restore();
				c.beginPath(); c.arc(x, y, r, 0, PI2); c.strokeStyle = HUE.ring; c.lineWidth = 1.6; c.stroke();
				spark(c, x, y, 3.4);
			},
			trade: function (c, W, H, t, e) {
				var go = frac(t * 0.12) * 1.4, p = Math.min(1, go), a = 1 - clamp((go - 1.25) / 0.15, 0, 1), In = 0.34, y = H * 0.66, hit = smooth(0.96, 1, p) * a;
				var path = function (u) {
					var k = clamp((u - In) / (1 - In), 0, 1), v = u < In ? H * 0.16 * Math.sin((In - u) * 13) : -H * 0.5 * Math.pow(k, 1.2) + H * 0.1 * Math.sin(k * 15) * (1 - k);
					return [W * (0.04 + 0.9 * u), y + v];
				};
				var x = path(In)[0], w = W * 0.94 - x;
				c.fillStyle = BLUE + (0.16 + 0.16 * e + 0.2 * hit) + ')'; c.fillRect(x, y - H * 0.5, w, H * 0.5);
				c.fillStyle = AMB + (0.15 + 0.08 * e) + ')'; c.fillRect(x, y, w, H * 0.22);
				c.setLineDash([2, 6]); line(c, 1, function (u) { return [x + u * w, y]; }, HUE.mark, 1.3); c.setLineDash([]);
				line(c, 1, function (u) { return [x + u * w, y - H * 0.5]; }, ICE + '.8)', 1.3); line(c, 1, function (u) { return [x + u * w, y + H * 0.22]; }, AMB + '.7)', 1.3);
				c.globalAlpha *= a;
				glow(c, 80, function (u) { return path(u * p); }, ICE, 0.95, 2);
				var h = path(p); spark(c, h[0], h[1], 3.4 + 2 * hit);
			}
		};

		var tiles = all('a', map).filter(function (a) { return art[a.getAttribute('data-art')]; }).map(function (a, i) {
			var cv = document.createElement('canvas');
			cv.setAttribute('aria-hidden', 'true');
			a.insertBefore(cv, a.firstChild);
			var o = { el: a, cv: cv, c: cv.getContext('2d'), paint: art[a.getAttribute('data-art')], t: reduce ? 6 : 6 + i * 1.7, e: 0, hot: false, W: 0 };
			a.addEventListener('pointerenter', function (ev) { if (ev.pointerType !== 'touch') { o.hot = true; } });
			a.addEventListener('pointerleave', function () { o.hot = false; });
			a.addEventListener('focus', function () { o.hot = true; });
			a.addEventListener('blur', function () { o.hot = false; });
			return o;
		});
		var seen = false, running = false, last = 0, dpr = 1;
		var show = function (o) {
			if (!o.W) { return; }
			o.c.setTransform(dpr, 0, 0, dpr, 0, 0);
			o.c.clearRect(0, 0, o.W, o.H);
			o.c.globalAlpha = 0.9 + 0.1 * o.e; o.c.lineJoin = o.c.lineCap = 'round';
			o.paint(o.c, o.W, o.A, o.t, o.e);
		};
		var fit = function () {
			dpr = Math.min(window.devicePixelRatio || 1, 2);
			tiles.forEach(function (o) {
				var w = o.el.clientWidth, h = o.el.clientHeight, a = one('b', o.el).offsetTop - 8;
				o.A = Math.max(40, a);
				if (w !== o.W || h !== o.H) { o.W = w; o.H = h; o.cv.width = Math.round(w * dpr); o.cv.height = Math.round(h * dpr); }
				show(o);
			});
		};
		var frame = function (now) {
			if (!running) { return; }
			var dt = Math.min(60, now - last) / 1000, vh = window.innerHeight, touch = window.innerWidth <= 900;
			last = now;
			var place = tiles.map(function (o) { return o.el.getBoundingClientRect(); });
			tiles.forEach(function (o, i) {
				var b = place[i];
				if (b.bottom < 0 || b.top > vh) { return; }
				var on = o.hot || (touch && b.top < vh * 0.56 && b.bottom > vh * 0.4);
				if (touch && o.near !== on) { o.near = on; o.el.classList.toggle('is-near', on); }
				o.e += ((on ? 1 : 0) - o.e) * (1 - Math.exp(-dt * 7));
				o.t += dt * (0.7 + 0.9 * o.e);
				show(o);
			});
			window.requestAnimationFrame(frame);
		};
		var play = function () {
			var go = seen && !document.hidden && !reduce;
			if (go && !running) { running = true; last = performance.now(); window.requestAnimationFrame(frame); }
			if (!go) { running = false; }
		};
		repaint.push(function () { dye(); tiles.forEach(show); });
		fit();
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(fit); }
		if ('ResizeObserver' in window) { new ResizeObserver(fit).observe(map); } else { window.addEventListener('resize', fit); }
		document.addEventListener('visibilitychange', play);
		if ('IntersectionObserver' in window) { new IntersectionObserver(function (en) { seen = en[0].isIntersecting; play(); }).observe(map); } else { seen = true; play(); }
	})();

	/* ------------------------------------------------------------------ 4. The trend line: one route from the lens to the footer.
	 * Every leg between two points is its own small drawing, so scrolling repaints only the leg being travelled.
	 * t is the moment a point is reached, measured on the same scale as the page (55% down the screen). */
	(function () {
		var main = one('main.home'), hero = one('#lens-hero');
		if (!main || !hero) { return; }
		var NS = 'http://www.w3.org/2000/svg';
		var layer = document.createElement('div');
		layer.className = 'route';
		layer.setAttribute('aria-hidden', 'true');
		main.insertBefore(layer, main.firstChild);
		var lens = document.createElement('span');
		lens.className = 'route__lens';
		var brand = one('.ft__brand'), glass = null;
		if (brand && !reduce) {
			glass = document.createElement('span');
			glass.className = 'ft__glass';
			glass.setAttribute('aria-hidden', 'true');
			glass.innerHTML = brand.innerHTML;
			brand.appendChild(glass);
			brand.classList.add('has-glass');
		}
		var legs = [], stops = [], marks = [], now = null, goal = 0, going = false, last = 0;

		var box = function (el) {
			var b = el.getBoundingClientRect(), m = main.getBoundingClientRect();
			return { l: b.left - m.left, r: b.right - m.left, t: b.top - m.top, b: b.bottom - m.top, x: b.left - m.left + b.width / 2, h: b.height };
		};
		var leg = function (p, n) {
			var dx = n.x - p.x, dy = n.y - p.y, d;
			var c1 = p.d === 'h' ? [p.x + dx * (n.d === 'h' ? 0.5 : 0.75), p.y] : [p.x, p.y + dy * 0.55];
			var c2 = n.d === 'h' ? [n.x - dx * 0.5, n.y] : [n.x, n.y - dy * 0.55];
			var l = Math.min(p.x, n.x) - 8, t = Math.min(p.y, n.y) - 8;
			d = 'M' + [p.x - l, p.y - t] + 'C' + [c1[0] - l, c1[1] - t, c2[0] - l, c2[1] - t, n.x - l, n.y - t];
			var svg = document.createElementNS(NS, 'svg');
			svg.setAttribute('width', Math.ceil(Math.abs(dx) + 16));
			svg.setAttribute('height', Math.ceil(Math.abs(dy) + 16));
			svg.style.left = l + 'px'; svg.style.top = t + 'px';
			var paths = ['ghost', 'glow', 'draw'].map(function (c) {
				var e = document.createElementNS(NS, 'path');
				e.setAttribute('class', 'route__' + c); e.setAttribute('d', d);
				svg.appendChild(e);
				return e;
			});
			layer.appendChild(svg);
			var len = paths[0].getTotalLength(), n2 = Math.max(2, Math.ceil(len / 10)), pts = [];
			for (var i = 0; i <= n2; i++) { var z = paths[0].getPointAtLength(len * i / n2); pts.push([z.x + l, z.y + t]); }
			paths[1].style.strokeDasharray = paths[2].style.strokeDasharray = len + ' ' + (len + 20);
			legs.push({ a: p.t, b: n.t, len: len, pts: pts, glow: paths[1], draw: paths[2], q: -1, run: p.run });
		};

		var build = function () {
			var vw = root.clientWidth, vh = window.innerHeight, m = main.getBoundingClientRect(), phone = vw <= 900;
			var first = one('#cats');
			if (!first || !vw) { return; }
			layer.textContent = ''; legs = []; stops = []; marks = [];
			var mid = vw / 2 - m.left, c = box(first), run = 0, pts = [];
			var R = phone ? vw - m.left - 9 : Math.min(c.r + 38, vw - m.left - 20);
			var L = phone ? 9 - m.left : Math.max(c.l - 38, 20 - m.left);
			var lead = phone ? 36 : 84;
			var go = function (x, y, t, o) { var p = o || {}; p.x = x; p.y = y; p.t = t; p.run = run; pts.push(p); };
			var past = function (sel, x) {     /* down one side of a section */
				var el = one(sel);
				if (!el) { return; }
				var b = box(el);
				go(x, b.t + 30, b.t + 30 + lead, { node: true });
				go(x, b.b - 6, b.b - 6 - lead);
			};
			var h = box(hero);
			go(mid, h.b - 90, h.b - 90);
			past('#cats', R); past('#featured', L); past('#latest', R);

			var cards = all('#paths .step'), s = cards.map(box), base, k;
			if (cards.length) {
				var pb = box(one('#paths'));
				go(R, pb.t + 30, pb.t + 30, { node: true });
				if (!phone) {
					base = s[0].t - 46 - vh * 0.2;
					s.forEach(function (b, i) { go(b.x, b.t - 46, base + vh * 0.19 * (i + 0.6), { d: 'h', card: cards[i] }); });
					k = s[s.length - 1];
					go(L, k.t + 90, base + vh * 0.19 * (s.length + 0.5));
					go(L, pb.b - 6, pb.b - 6);
				} else {
					go(mid, s[0].t - 26, s[0].t - 26);
					s.forEach(function (b, i) { marks.push({ el: cards[i], t: b.t + b.h * 0.3 }); });
					go(mid, s[s.length - 1].b + 26, s[s.length - 1].b + 26);
				}
			}
			var mind = box(one('#mind'));
			var pinned = root.classList.contains('has-mind');
			go(mid, mind.t + (pinned ? 20 : -14), mind.t + (pinned ? 20 : -14));
			run = 1;
			go(mid, mind.b + (pinned ? -26 : 12), mind.b + (pinned ? -26 : 12));
			past('#tools', R);
			var vals = all('#about .about__vals > div'), ab = box(one('#about')), foot = one('.ft');
			go(R, ab.t + 30, ab.t + 30, { node: true });
			var end = (foot ? box(foot).b : ab.b) - vh * 0.45 - 50;         /* the lowest point the lens can still reach */
			var v = vals.map(box), y = one('#about .about__vals').getBoundingClientRect().bottom - m.top - 14;
			base = Math.min(y - vh * 0.22, end - vh * 0.42);
			v.forEach(function (b, i) { go(b.x, y, base + vh * 0.1 * (i + 0.6), { d: 'h', node: true, card: vals[i] }); });
			if (v.length) { k = v[v.length - 1].x - (phone ? 42 : 110); go(k, y + (phone ? 40 : 64), base + vh * 0.1 * (v.length + 0.4)); }   /* turn down before heading for the name */
			if (brand) { go(mid, box(brand).t - 10, end); }

			for (var i = 0; i < pts.length; i++) {
				if (i && pts[i].t < pts[i - 1].t + 12) { pts[i].t = pts[i - 1].t + 12; }
				if (i && pts[i].run === pts[i - 1].run) { leg(pts[i - 1], pts[i]); }
				if (pts[i].card) { marks.push({ el: pts[i].card, t: pts[i].t }); }
			}
			pts.forEach(function (p) {
				if (!p.node) { return; }
				var n = document.createElement('i');
				n.className = 'route__node';
				n.style.left = p.x + 'px'; n.style.top = p.y + 'px';
				layer.appendChild(n);
				stops.push({ el: n, t: p.t });
			});
			if (!reduce) { layer.appendChild(lens); }
			aimAt();
			if (now === null || Math.abs(goal - now) > vh) { now = goal; }
			place();
		};
		var aimAt = function () { goal = reduce ? 1e9 : window.innerHeight * 0.55 - main.getBoundingClientRect().top; };
		var flip = function (o) { var on = now >= o.t; if (o.on !== on) { o.on = on; return true; } return false; };
		var place = function () {
			var here = null, i, g, q;
			for (i = 0; i < legs.length; i++) {
				g = legs[i];
				q = clamp((now - g.a) / (g.b - g.a), 0, 1);
				if (q !== g.q) {
					g.q = q;
					g.glow.style.strokeDashoffset = g.draw.style.strokeDashoffset = (g.len * (1 - q)).toFixed(1);
					g.glow.style.visibility = g.draw.style.visibility = q ? 'visible' : 'hidden';
				}
				if (now >= g.a && now <= g.b) { here = g; }
			}
			stops.forEach(function (o) { if (flip(o)) { o.el.classList.toggle('is-on', o.on); } });
			marks.forEach(function (o) { if (flip(o)) { o.el.classList.toggle('is-lit', o.on); } });
			if (glass && legs.length) { brand.classList.toggle('is-on', now >= legs[legs.length - 1].b - 8); }
			if (reduce) { return; }
			var o = 0;
			if (here) {
				var f = here.q * (here.pts.length - 1), n = Math.min(here.pts.length - 2, Math.floor(f)), a = here.pts[n], b = here.pts[n + 1];
				var x = a[0] + (b[0] - a[0]) * (f - n), y = a[1] + (b[1] - a[1]) * (f - n);
				var start = here.a, stop = here.b;
				legs.forEach(function (z) { if (z.run === here.run) { start = Math.min(start, z.a); stop = Math.max(stop, z.b); } });
				o = clamp(Math.min((now - start) / 70, (stop - now) / 46), 0, 1);
				lens.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,0) scale(' + (0.5 + o * 0.5).toFixed(3) + ')';
			}
			lens.style.opacity = o;
		};
		var frame = function (time) {
			var dt = Math.min(60, time - last), d = goal - now, vh = window.innerHeight;
			last = time;
			if (Math.abs(d) > vh * 1.6) { now = goal - (d > 0 ? vh : -vh) * 0.5; d = goal - now; }
			now += d * (1 - Math.exp(-dt / 90));
			if (Math.abs(goal - now) < 0.4) { now = goal; going = false; }
			place();
			if (going) { window.requestAnimationFrame(frame); }
		};
		jobs.push(function () {
			aimAt();
			if (now !== null && !going && goal !== now) { going = true; last = performance.now(); window.requestAnimationFrame(frame); }
		});
		var timer, again = function () { clearTimeout(timer); timer = setTimeout(function () { build(); ask(); }, 160); };
		build();
		window.addEventListener('load', again);
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(again); }
		if ('ResizeObserver' in window) { new ResizeObserver(again).observe(main); }
		window.addEventListener('resize', again);
	})();

	/* ------------------------------------------------------------------ 5. Compound growth, live */
	(function () {
		var lab = one('#lab');
		if (!lab) { return; }
		var inputs = all('input', lab), svg = one('svg', lab), out = {};
		all('[data-out]', lab).forEach(function (e) { out[e.getAttribute('data-out')] = e; });
		var line = one('.lab__line', svg), area = one('.lab__area', svg), paid = one('.lab__paid', svg), dot = one('.lab__dot', svg), halo = one('.lab__halo', svg);
		var fa = function (n, d) { return n.toLocaleString('fa-IR', { maximumFractionDigits: d || 0 }); };
		var money = function (m) { return m >= 1000 ? fa(m / 1000, 2) + ' میلیارد تومان' : fa(m, m < 10 ? 1 : 0) + ' میلیون تومان'; };
		var want = {}, is = null, grow = reduce ? 1 : 0, open = !!reduce, busy = false, last = 0;
		var sum = function (m, years, r) { var i = r / 1200, n = years * 12; return i < 1e-6 ? m * n : m * (Math.pow(1 + i, n) - 1) / i; };
		var read = function () {
			inputs.forEach(function (e) {
				want[e.name] = Number(e.value);
				e.style.setProperty('--v', ((e.value - e.min) / (e.max - e.min) * 100) + '%');
			});
			out.m.textContent = out.m2.textContent = money(want.m); out.y.textContent = out.y2.textContent = fa(want.y) + ' سال'; out.r.textContent = fa(want.r) + '٪';
			inputs[0].setAttribute('aria-valuetext', money(want.m));
			inputs[1].setAttribute('aria-valuetext', fa(want.y) + ' سال');
			inputs[2].setAttribute('aria-valuetext', fa(want.r) + ' درصد');
		};
		var draw = function () {
			var w = svg.clientWidth, h = svg.clientHeight, i, N = 60, x, y, d = '', at = is.y * grow, top = sum(is.m, is.y, is.r) || 1;
			if (!w) { return; }
			var py = function (v) { return h - 8 - (v / top) * (h - 34); };
			for (i = 0; i <= N; i++) {
				x = 12 + (w - 24) * grow * i / N;
				y = py(sum(is.m, at * i / N, is.r));
				d += (i ? 'L' : 'M') + x.toFixed(1) + ' ' + y.toFixed(1);
			}
			line.setAttribute('d', d);
			area.setAttribute('d', d + 'L' + x.toFixed(1) + ' ' + h + 'L12 ' + h + 'Z');
			paid.setAttribute('d', 'M12 ' + py(0).toFixed(1) + 'L' + x.toFixed(1) + ' ' + py(is.m * 12 * at).toFixed(1));
			[dot, halo].forEach(function (c) { c.setAttribute('cx', x); c.setAttribute('cy', y); });
			out.sum.textContent = out.sum2.textContent = money(sum(is.m, at, is.r));
			out.paid.textContent = money(is.m * 12 * at);
		};
		var frame = function (time) {
			var dt = Math.min(60, time - last), k = 1 - Math.exp(-dt / 90), left = 0;
			last = time;
			if (open) { grow = Math.min(1, grow + dt / 1500 * (1.15 - grow) * 2); }
			['m', 'y', 'r'].forEach(function (n) {
				is[n] += (want[n] - is[n]) * k;
				if (Math.abs(want[n] - is[n]) < 0.01) { is[n] = want[n]; } else { left = 1; }
			});
			draw();
			if (left || (open && grow < 1)) { window.requestAnimationFrame(frame); } else { busy = false; }
		};
		var run = function () { if (!busy) { busy = true; last = performance.now(); window.requestAnimationFrame(frame); } };
		lab.hidden = false;
		read();
		is = { m: want.m, y: want.y, r: want.r };
		draw();
		inputs.forEach(function (e) { e.addEventListener('input', function () { read(); open = true; run(); }); });
		window.addEventListener('resize', function () { draw(); });
		if ('IntersectionObserver' in window && !reduce) {
			var io = new IntersectionObserver(function (en) { if (en[0].isIntersecting) { io.disconnect(); open = true; run(); } }, { threshold: 0.35 });
			io.observe(lab);
		} else { open = true; run(); }
	})();

	/* ------------------------------------------------------------------ 6. Coming into focus, glow under the pointer, slow zoom */
	(function () {
		var boards = all('.map, .calc').map(function (el) { return { el: el, held: false }; });
		if (reduce || !('IntersectionObserver' in window)) { root.classList.remove('has-motion'); return; }
		var late = all('main.home .section__head, .featured__main, .featured__side .row, #latest .card, .lab__box');
		var show = function (el) { el.classList.add('is-in'); };
		late.forEach(function (el) {
			el.classList.add('rv');
			var i = el.classList.contains('card') || el.classList.contains('row') ? Array.prototype.indexOf.call(el.parentNode.children, el) % 3 : 0;
			el.style.setProperty('--d', (i * 0.09) + 's');
		});
		var io = new IntersectionObserver(function (en) {
			en.forEach(function (e) {
				if (!e.isIntersecting) { return; }
				var el = e.target, p = el.parentNode;
				io.unobserve(el);
				if (el.classList.contains('card') && p.scrollWidth > p.clientWidth + 4) { all('.card', p).forEach(show); return; }   /* swipe row on phones */
				show(el);
			});
		}, { rootMargin: '0px 0px -12% 0px' });
		late.forEach(function (el) { io.observe(el); });
		boards.forEach(function (o) { io.observe(o.el); });

		boards.forEach(function (o) {
			o.el.addEventListener('pointermove', function (e) {
				if (e.pointerType === 'touch') { return; }
				var b = o.el.getBoundingClientRect();
				o.held = true;
				o.el.style.setProperty('--mx', (e.clientX - b.left) + 'px'); o.el.style.setProperty('--my', (e.clientY - b.top) + 'px');
			}, { passive: true });
			o.el.addEventListener('pointerleave', function () { o.held = false; });
		});
		var pic = one('.featured__media');
		jobs.push(function () {
			var vh = window.innerHeight, b;
			if (pic) {
				b = pic.getBoundingClientRect();
				if (b.top < vh && b.bottom > 0) { pic.style.setProperty('--zoom', (1.12 - 0.12 * clamp((vh - b.top) / (vh * 0.8), 0, 1)).toFixed(4)); }
			}
			boards.forEach(function (o) {
				if (o.held) { return; }
				b = o.el.getBoundingClientRect();
				if (b.top > vh || b.bottom < 0) { return; }
				var p = clamp((vh - b.top) / (vh + b.height), 0, 1);
				o.el.style.setProperty('--mx', (50 + 42 * Math.sin(p * 9)).toFixed(1) + '%'); o.el.style.setProperty('--my', (p * 130 - 15).toFixed(1) + '%');
			});
		});
	})();

	window.addEventListener('scroll', ask, { passive: true });
	window.addEventListener('resize', ask);
	window.addEventListener('load', ask);
	ask();
})();
