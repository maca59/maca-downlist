(function () {
	'use strict';

	function getPanel(id) {
		return id ? document.getElementById(id) : null;
	}

	function getToggleButton(panelId) {
		return document.querySelector('[data-sf-video-toggle="' + panelId + '"]');
	}

	function loadVideo(panel) {
		var video = panel.querySelector('video.sf-file-video');
		if (!video) {
			return;
		}

		var source = video.querySelector('source[data-src]');
		if (source && source.getAttribute('data-src') && !source.getAttribute('src')) {
			source.setAttribute('src', source.getAttribute('data-src'));
			video.load();
		}
	}

	function openPanel(panel) {
		if (!panel) {
			return;
		}

		panel.classList.add('is-open');
		panel.removeAttribute('hidden');
		panel.setAttribute('aria-hidden', 'false');
		loadVideo(panel);

		var toggle = getToggleButton(panel.id);
		if (toggle) {
			toggle.setAttribute('aria-expanded', 'true');
		}

		panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
	}

	function closePanel(panel) {
		if (!panel) {
			return;
		}

		var video = panel.querySelector('video.sf-file-video');
		if (video) {
			video.pause();
		}

		panel.classList.remove('is-open');
		panel.setAttribute('hidden', '');
		panel.setAttribute('aria-hidden', 'true');

		var toggle = getToggleButton(panel.id);
		if (toggle) {
			toggle.setAttribute('aria-expanded', 'false');
		}
	}

	function togglePanel(panelId) {
		var panel = getPanel(panelId);
		if (!panel) {
			return;
		}

		if (panel.hasAttribute('hidden')) {
			openPanel(panel);
		} else {
			closePanel(panel);
		}
	}

	document.addEventListener('click', function (e) {
		var toggle = e.target.closest('[data-sf-video-toggle]');
		if (toggle) {
			e.preventDefault();
			togglePanel(toggle.getAttribute('data-sf-video-toggle'));
			return;
		}

		var closeBtn = e.target.closest('[data-sf-video-close]');
		if (closeBtn) {
			e.preventDefault();
			closePanel(getPanel(closeBtn.getAttribute('data-sf-video-close')));
		}
	});
})();
