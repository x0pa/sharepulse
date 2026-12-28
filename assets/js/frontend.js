(function () {
	'use strict';

	var cfg = window.sharePulseConfig || {};

	// Copy link handler.
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-sp-copy]');
		if (!btn) return;
		e.preventDefault();
		var url = btn.getAttribute('data-sp-copy') || window.location.href;
		var label = btn.querySelector('.sp-label');
		var original = label ? label.textContent : '';

		function done() {
			if (label) {
				label.textContent = cfg.copiedText || 'Copied!';
				setTimeout(function () {
					label.textContent = original;
				}, 1800);
			}
		}

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(url).then(done).catch(done);
		} else {
			done();
		}
	});

	// Close handlers for fly-in and popup.
	document.addEventListener('click', function (e) {
		var closeBtn = e.target.closest('[data-sp-close]');
		if (!closeBtn) return;
		var target = closeBtn.getAttribute('data-sp-close');
		var el = document.getElementById('sp-' + target);
		if (el) {
			el.setAttribute('hidden', '');
			el.setAttribute('aria-hidden', 'true');
		}
	});

	// Popup trigger (exit-intent or scroll).
	var popup = document.getElementById('sp-popup');
	if (popup && cfg.popup && cfg.popup.enabled) {
		var popupShown = false;
		function showPopup() {
			if (popupShown) return;
			popupShown = true;
			popup.removeAttribute('hidden');
			popup.setAttribute('aria-hidden', 'false');
		}

		if (cfg.popup.trigger === 'exit') {
			document.addEventListener('mouseleave', function (e) {
				if (e.clientY <= 0) showPopup();
			});
		} else {
			var pPct = parseInt(cfg.popup.scroll_percent, 10) || 60;
			window.addEventListener('scroll', function () {
				var docH = document.documentElement.scrollHeight - window.innerHeight;
				if (docH > 0 && (window.scrollY / docH) * 100 >= pPct) {
					showPopup();
				}
			}, { passive: true });
		}
	}

	// Fly-in trigger (scroll).
	var flyin = document.getElementById('sp-flyin');
	if (flyin && cfg.flyin && cfg.flyin.enabled) {
		var flyinShown = false;
		var fPct = parseInt(cfg.flyin.scroll_percent, 10) || 40;
		window.addEventListener('scroll', function () {
			if (flyinShown) return;
			var docH = document.documentElement.scrollHeight - window.innerHeight;
			if (docH > 0 && (window.scrollY / docH) * 100 >= fPct) {
				flyinShown = true;
				flyin.removeAttribute('hidden');
				flyin.setAttribute('aria-hidden', 'false');
			}
		}, { passive: true });
	}

	// On-media image overlays.
	var mediaTpl = document.getElementById('sp-media-template');
	if (mediaTpl && cfg.media && cfg.media.enabled) {
		var minW = parseInt(cfg.media.min_width, 10) || 300;
		var minH = parseInt(cfg.media.min_height, 10) || 200;
		var imgs = document.querySelectorAll('.entry-content img, article img');

		imgs.forEach(function (img) {
			if (img.closest('.sp-media-wrap')) return;
			function attach() {
				if (img.naturalWidth < minW || img.naturalHeight < minH) return;
				var wrap = document.createElement('span');
				wrap.className = 'sp-media-wrap';
				img.parentNode.insertBefore(wrap, img);
				wrap.appendChild(img);
				wrap.appendChild(mediaTpl.content.cloneNode(true));
			}
			if (img.complete) {
				attach();
			} else {
				img.addEventListener('load', attach, { once: true });
			}
		});
	}

	// Async cached share counts.
	if (cfg.countsEnable && cfg.ajaxUrl) {
		var bars = document.querySelectorAll('.sp-bar[data-sp-counts="1"]');
		if (bars.length) {
			var pageUrl = bars[0].getAttribute('data-sp-url') || window.location.href;
			var body = new URLSearchParams({
				action: 'sharepulse_counts',
				nonce: cfg.nonce || '',
				url: pageUrl
			});

			fetch(cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString()
			})
				.then(function (r) { return r.json(); })
				.then(function (res) {
					if (!res || !res.success || !res.data) return;
					var total = res.data.total || 0;
					var nets = res.data.networks || {};
					document.querySelectorAll('[data-sp-total="1"]').forEach(function (el) {
						el.textContent = String(total);
					});
					Object.keys(nets).forEach(function (slug) {
						document.querySelectorAll('[data-sp-net-count="' + slug + '"]').forEach(function (el) {
							el.textContent = String(nets[slug]);
						});
					});
				})
				.catch(function () {});
		}
	}
})();
