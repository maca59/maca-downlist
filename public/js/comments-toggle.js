(function () {
	'use strict';

	function getPanel(id) {
		if (!id) {
			return null;
		}
		return document.getElementById(id);
	}

	function openPanel(panel) {
		if (!panel) {
			return;
		}

		panel.classList.add('is-open');
		panel.removeAttribute('hidden');
		panel.setAttribute('aria-hidden', 'false');
		panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
	}

	function closePanel(panel) {
		if (!panel) {
			return;
		}

		panel.classList.remove('is-open');
		panel.setAttribute('hidden', '');
		panel.setAttribute('aria-hidden', 'true');

		if (panel.id && window.location.hash === '#' + panel.id) {
			var url = window.location.pathname + window.location.search;
			if (window.history && window.history.replaceState) {
				window.history.replaceState(null, document.title, url);
			} else {
				window.location.hash = '';
			}
		}
	}

	function togglePanel(panel) {
		if (!panel) {
			return;
		}
		if (panel.classList.contains('is-open')) {
			closePanel(panel);
		} else {
			openPanel(panel);
		}
	}

	function findPanelForCloseButton(btn) {
		var panelId = btn.getAttribute('data-sf-comments-close');
		if (panelId) {
			var byId = getPanel(panelId);
			if (byId) {
				return byId;
			}
		}
		return btn.closest('.sf-file-comments');
	}

	function onDocumentClick(event) {
		var closeBtn = event.target.closest('.sf-comments-close');
		if (closeBtn) {
			event.preventDefault();
			event.stopPropagation();
			if (typeof event.stopImmediatePropagation === 'function') {
				event.stopImmediatePropagation();
			}
			closePanel(findPanelForCloseButton(closeBtn));
			return;
		}

		var toggle = event.target.closest('a.sf-comment-toggle');
		if (!toggle) {
			return;
		}

		var href = toggle.getAttribute('href');
		if (!href || href.charAt(0) !== '#') {
			return;
		}

		event.preventDefault();
		event.stopPropagation();
		togglePanel(getPanel(href.slice(1)));
	}

	function onDocumentKeydown(event) {
		if ('Escape' !== event.key && 'Esc' !== event.key) {
			return;
		}

		var openPanels = document.querySelectorAll('.sf-file-comments.is-open');
		if (!openPanels.length) {
			return;
		}

		closePanel(openPanels[openPanels.length - 1]);
	}

	function init() {
		document.querySelectorAll('.sf-file-comments.is-open').forEach(function (panel) {
			openPanel(panel);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}

	document.addEventListener('click', onDocumentClick, true);
	document.addEventListener('keydown', onDocumentKeydown);
})();
