(function () {
	'use strict';

	function hasCaptchaResponse(form) {
		if (!macaDownlistComments) {
			return true;
		}

		if (macaDownlistComments.provider === 'turnstile') {
			var turnstileInput = form.querySelector('[name="cf-turnstile-response"]');
			return turnstileInput && turnstileInput.value;
		}

		var wrap = form.querySelector('.sf-recaptcha');
		if (!wrap) {
			return true;
		}

		if (typeof grecaptcha === 'undefined') {
			return false;
		}

		var widgetId = wrap.getAttribute('data-widget-id');
		if (widgetId === null || widgetId === '') {
			return false;
		}

		return !!grecaptcha.getResponse(parseInt(widgetId, 10));
	}

	function renderRecaptcha() {
		if (typeof grecaptcha === 'undefined' || typeof macaDownlistComments === 'undefined') {
			return;
		}

		document.querySelectorAll('.sf-recaptcha:not([data-rendered])').forEach(function (el) {
			var sitekey = el.getAttribute('data-sitekey') || macaDownlistComments.siteKey;
			if (!sitekey) {
				return;
			}
			var widgetId = grecaptcha.render(el, { sitekey: sitekey });
			el.setAttribute('data-widget-id', String(widgetId));
			el.setAttribute('data-rendered', '1');
		});
	}

	function renderTurnstile() {
		if (typeof turnstile === 'undefined' || typeof macaDownlistComments === 'undefined') {
			return;
		}

		document.querySelectorAll('.sf-turnstile:not([data-rendered])').forEach(function (el) {
			var sitekey = el.getAttribute('data-sitekey') || macaDownlistComments.siteKey;
			if (!sitekey) {
				return;
			}

			turnstile.render(el, { sitekey: sitekey });
			el.setAttribute('data-rendered', '1');
		});
	}

	function bindForms() {
		document.querySelectorAll('.sf-comment-form').forEach(function (form) {
			if (form.getAttribute('data-sf-bound')) {
				return;
			}
			form.setAttribute('data-sf-bound', '1');
			form.addEventListener('submit', function (e) {
				if (!hasCaptchaResponse(form)) {
					e.preventDefault();
					window.alert(
						(macaDownlistComments && macaDownlistComments.errorMsg) ||
							'Please complete the CAPTCHA.'
					);
				}
			});
		});
	}

	function init() {
		if (macaDownlistComments && macaDownlistComments.provider === 'turnstile') {
			renderTurnstile();
		} else {
			renderRecaptcha();
		}
		bindForms();
	}

	if (macaDownlistComments && macaDownlistComments.provider === 'turnstile') {
		if (typeof turnstile !== 'undefined') {
			turnstile.ready(init);
		} else {
			document.addEventListener('DOMContentLoaded', init);
		}
	} else if (typeof grecaptcha !== 'undefined') {
		grecaptcha.ready(init);
	} else {
		document.addEventListener('DOMContentLoaded', init);
	}
})();
