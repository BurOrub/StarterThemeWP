/* Antispam sugli ordini (Cloudflare Turnstile). Il lato server è in inc/checkout-turnstile.php. */
(function () {
	var cfg = window.starterTurnstile;
	if (!cfg || !window.wp || !window.wp.apiFetch) {
		return;
	}

	var box = null;
	var widget = null;
	var token = '';
	var waiting = [];

	function ready(value) {
		token = value;
		waiting.splice(0).forEach(function (resolve) {
			resolve(value);
		});
	}

	// Alla cassa il riquadro va prima del pulsante di conferma. Altrove nasce solo quando si paga con Apple Pay / Google Pay
	// e resta nascosto, salvo che Cloudflare chieda un clic.
	function place() {
		if (!window.turnstile || (box && box.isConnected)) {
			return;
		}

		var actions = document.querySelector('.wc-block-checkout__actions');
		if (cfg.cassa && !actions) {
			return;
		}

		if (widget !== null) {
			window.turnstile.remove(widget);
			token = '';
		}

		box = document.createElement('div');
		box.className = 'starter-turnstile';

		if (cfg.cassa) {
			box.style.cssText = 'margin:24px 0 8px;min-height:65px';
			actions.parentNode.insertBefore(box, actions);
		} else {
			box.style.cssText = 'position:fixed;right:16px;bottom:16px;z-index:99999';
			document.body.appendChild(box);
		}

		widget = window.turnstile.render(box, {
			sitekey: cfg.sitekey,
			language: cfg.lingua,
			theme: 'light',
			appearance: cfg.cassa ? 'always' : 'interaction-only',
			callback: ready,
			'expired-callback': function () {
				token = '';
			},
			'error-callback': function () {
				token = '';
			},
		});
	}

	// La cassa a blocchi si disegna dopo il caricamento e può ridisegnarsi: controlliamo che il riquadro ci sia.
	if (cfg.cassa) {
		setInterval(place, 500);
	}

	function getToken() {
		if (token) {
			return Promise.resolve(token);
		}

		return new Promise(function (resolve) {
			var tries = 0;
			// Lo script di Cloudflare potrebbe non essere ancora pronto: riproviamo finché il riquadro non c’è.
			var timer = setInterval(function () {
				place();
				if (++tries >= 30) {
					done('');
				}
			}, 500);
			var done = function (value) {
				clearInterval(timer);
				resolve(value);
			};
			waiting.push(done);
			place();
		});
	}

	// Ogni gettone vale per un solo invio.
	function renew() {
		token = '';
		if (widget !== null && window.turnstile) {
			window.turnstile.reset(widget);
		}
	}

	window.wp.apiFetch.use(function (options, next) {
		var method = (options.method || 'GET').toUpperCase();
		var target = options.path || options.url || '';

		if (method !== 'POST' || !/\/wc\/store(\/v1)?\/checkout(\/\d+)?\/?(\?|$)/i.test(target)) {
			return next(options);
		}

		return getToken().then(function (value) {
			var headers = Object.assign({}, options.headers, { 'X-Starter-Turnstile': value });

			return next(Object.assign({}, options, { headers: headers })).finally(function () {
				// Se il gettone non c’era, il riquadro resta com’è: chi paga può spuntarlo e riprovare.
				if (value) {
					renew();
				}
			});
		});
	});
})();
