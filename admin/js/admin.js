(function ($) {
	'use strict';

	var thumbFrame;
	var downloadFrame;

	function escapeHtml(text) {
		return String(text)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function setThumbPreview(id, url) {
		$('#maca_downlist_thumbnail_id').val(id || '');

		if (!id) {
			$('#maca-downlist-thumb-preview').empty();
			$('.maca-downlist-remove-media[data-target="thumb"]').hide();
			return;
		}

		if (!url && window.wp && wp.media && wp.media.attachment) {
			wp.media.attachment(id).fetch().done(function () {
				var fetched = wp.media.attachment(id).get('url');
				setThumbPreview(id, fetched || '');
			});
			return;
		}

		if (url) {
			$('#maca-downlist-thumb-preview').html('<img src="' + escapeHtml(url) + '" alt="" />');
			$('.maca-downlist-remove-media[data-target="thumb"]').show();
		}
	}

	function setDownloadPreview(attachment) {
		var id = attachment ? attachment.id : 0;
		$('#maca_downlist_download_attachment_id').val(id || '');

		if (!id) {
			$('#maca-downlist-download-preview').empty();
			$('.maca-downlist-remove-media[data-target="download"]').hide();
			$('.maca-downlist-select-media[data-target="download"]').text(macaDownlistAdmin.selectFileBtn);
			return;
		}

		var filename = attachment.filename || attachment.title || '';
		var url = attachment.url || '';
		var html = '<p class="sf-file-name-row"><strong>' + escapeHtml(macaDownlistAdmin.filenameLabel) + ':</strong> <span class="sf-filename">' + escapeHtml(filename) + '</span></p>';
		if (url) {
			html += '<p class="sf-file-preview-row"><a href="' + escapeHtml(url) + '" class="sf-preview-link" target="_blank" rel="noopener">' + escapeHtml(macaDownlistAdmin.previewFile) + '</a></p>';
		}
		$('#maca-downlist-download-preview').html(html);
		$('.maca-downlist-remove-media[data-target="download"]').show();
		$('.maca-downlist-select-media[data-target="download"]').text(macaDownlistAdmin.replaceFile);
	}

	function openThumbFrame() {
		if (thumbFrame) {
			thumbFrame.open();
			return;
		}

		thumbFrame = wp.media({
			title: macaDownlistAdmin.selectThumbnail,
			button: { text: macaDownlistAdmin.useImage },
			library: { type: 'image' },
			multiple: false
		});

		thumbFrame.on('select', function () {
			var attachment = thumbFrame.state().get('selection').first().toJSON();
			setThumbPreview(attachment.id, attachment.url);
		});

		thumbFrame.open();
	}

	function openDownloadFrame() {
		if (downloadFrame) {
			downloadFrame.open();
			return;
		}

		downloadFrame = wp.media({
			title: macaDownlistAdmin.selectFile,
			button: { text: macaDownlistAdmin.useFile },
			multiple: false
		});

		downloadFrame.on('select', function () {
			var attachment = downloadFrame.state().get('selection').first().toJSON();
			setDownloadPreview(attachment);
		});

		downloadFrame.open();
	}

	$(function () {
		var thumbId = parseInt(macaDownlistAdmin.thumbId, 10) || 0;
		var downloadId = parseInt(macaDownlistAdmin.downloadId, 10) || 0;

		if (thumbId) {
			setThumbPreview(thumbId, '');
		}
		if (downloadId && wp.media && wp.media.attachment) {
			wp.media.attachment(downloadId).fetch().done(function () {
				setDownloadPreview(wp.media.attachment(downloadId).toJSON());
			});
		}

		$(document).on('click', '.maca-downlist-select-media', function (e) {
			e.preventDefault();
			var target = $(this).data('target');
			if (target === 'thumb') {
				openThumbFrame();
			} else if (target === 'download') {
				openDownloadFrame();
			}
		});

		$(document).on('click', '.maca-downlist-remove-media', function (e) {
			e.preventDefault();
			var target = $(this).data('target');
			if (target === 'thumb') {
				setThumbPreview(0, '');
			} else if (target === 'download') {
				setDownloadPreview(null);
			}
		});
	});
})(jQuery);
