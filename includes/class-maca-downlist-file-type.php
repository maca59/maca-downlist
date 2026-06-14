<?php
/**
 * File type labels and icons for display.
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_File_Type
 */
class Maca_Downlist_File_Type {

	/**
	 * Resolve display info for an attachment.
	 *
	 * @param int $attachment_id Media attachment ID.
	 * @return array|null Keys: extension, label, icon.
	 */
	public static function get_info( $attachment_id ) {
		$attachment_id = absint( $attachment_id );
		if ( ! $attachment_id ) {
			return null;
		}

		$path = get_attached_file( $attachment_id );
		if ( ! $path ) {
			return null;
		}

		$checked   = wp_check_filetype( basename( $path ) );
		$extension = isset( $checked['ext'] ) ? strtolower( (string) $checked['ext'] ) : '';

		if ( ! $extension ) {
			$mime = get_post_mime_type( $attachment_id );
			if ( $mime ) {
				$extension = self::extension_from_mime( $mime );
			}
		}

		if ( ! $extension ) {
			return null;
		}

		$icon = self::icon_for_extension( $extension );

		return array(
			'extension' => strtoupper( $extension ),
			'label'     => self::label_for_extension( $extension ),
			'icon'      => $icon,
		);
	}

	/**
	 * Output inline SVG icon markup (safe, fixed set).
	 *
	 * @param string $icon Icon key.
	 * @return string
	 */
	public static function get_icon_svg( $icon ) {
		$icons = array(
			'pdf'        => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 2h7l5 5v15H7V2z"/><path d="M14 2v6h6M9 13h6M9 17h4"/></svg>',
			'word'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 2h7l5 5v15H7V2z"/><path d="M14 2v6h6M8 12l2 6 2-6 2 6 2-6"/></svg>',
			'excel'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 2h7l5 5v15H7V2z"/><path d="M14 2v6h6M9 12h6M9 16h6M12 12v8"/></svg>',
			'powerpoint' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 2h7l5 5v15H7V2z"/><path d="M14 2v6h6M10 18a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/></svg>',
			'image'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.5"/><path d="M21 17l-5-5-4 4-2-2-5 5"/></svg>',
			'video'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="6" width="14" height="12" rx="2"/><path d="M17 10l4-2v8l-4-2"/></svg>',
			'audio'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M11 5v14l-4-2V7l4-2z"/><path d="M15 9a3 3 0 0 1 0 6"/><path d="M18 7a6 6 0 0 1 0 10"/></svg>',
			'archive'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 4h16v4H4zM4 10h16v4H4zM4 16h16v4H4z"/></svg>',
			'text'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 2h7l5 5v15H7V2z"/><path d="M14 2v6h6M9 13h6M9 17h4"/></svg>',
			'generic'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 2h7l5 5v15H7V2z"/><path d="M14 2v6h6"/></svg>',
		);

		$icon = isset( $icons[ $icon ] ) ? $icon : 'generic';

		return $icons[ $icon ];
	}

	/**
	 * Allowed HTML for inline SVG icons.
	 *
	 * @return array
	 */
	public static function get_icon_svg_allowed_html() {
		return array(
			'svg'    => array(
				'xmlns'           => true,
				'viewbox'         => true,
				'viewBox'         => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
				'aria-hidden'     => true,
				'role'            => true,
				'width'           => true,
				'height'          => true,
			),
			'path'   => array(
				'd'     => true,
				'fill'  => true,
				'stroke' => true,
			),
			'rect'   => array(
				'x'      => true,
				'y'      => true,
				'width'  => true,
				'height' => true,
				'rx'     => true,
			),
			'circle' => array(
				'cx' => true,
				'cy' => true,
				'r'  => true,
			),
		);
	}

	/**
	 * @param string $mime MIME type.
	 * @return string
	 */
	private static function extension_from_mime( $mime ) {
		$map = array(
			'application/pdf'                                                          => 'pdf',
			'application/msword'                                                       => 'doc',
			'application/vnd.openxmlformats-officedocument.wordprocessingml.document'  => 'docx',
			'application/vnd.ms-excel'                                                 => 'xls',
			'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'        => 'xlsx',
			'application/vnd.ms-powerpoint'                                            => 'ppt',
			'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
			'application/zip'                                                          => 'zip',
			'text/plain'                                                               => 'txt',
		);

		return isset( $map[ $mime ] ) ? $map[ $mime ] : '';
	}

	/**
	 * @param string $extension Lowercase extension.
	 * @return string
	 */
	private static function icon_for_extension( $extension ) {
		$groups = array(
			'pdf'        => array( 'pdf' ),
			'word'       => array( 'doc', 'docx', 'odt', 'rtf' ),
			'excel'      => array( 'xls', 'xlsx', 'ods', 'csv' ),
			'powerpoint' => array( 'ppt', 'pptx', 'odp' ),
			'image'      => array( 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'ico', 'avif' ),
			'video'      => array( 'mp4', 'mov', 'avi', 'webm', 'mkv', 'm4v', 'wmv' ),
			'audio'      => array( 'mp3', 'wav', 'ogg', 'm4a', 'flac', 'aac' ),
			'archive'    => array( 'zip', 'rar', '7z', 'tar', 'gz', 'bz2' ),
			'text'       => array( 'txt', 'md', 'log' ),
		);

		foreach ( $groups as $icon => $extensions ) {
			if ( in_array( $extension, $extensions, true ) ) {
				return $icon;
			}
		}

		return 'generic';
	}

	/**
	 * @param string $extension Lowercase extension.
	 * @return string
	 */
	private static function label_for_extension( $extension ) {
		$labels = array(
			'pdf'  => __( 'PDF', 'maca-downlist' ),
			'doc'  => __( 'Word document', 'maca-downlist' ),
			'docx' => __( 'Word document', 'maca-downlist' ),
			'odt'  => __( 'Word document', 'maca-downlist' ),
			'rtf'  => __( 'Rich text document', 'maca-downlist' ),
			'xls'  => __( 'Excel spreadsheet', 'maca-downlist' ),
			'xlsx' => __( 'Excel spreadsheet', 'maca-downlist' ),
			'ods'  => __( 'Spreadsheet', 'maca-downlist' ),
			'csv'  => __( 'CSV file', 'maca-downlist' ),
			'ppt'  => __( 'PowerPoint presentation', 'maca-downlist' ),
			'pptx' => __( 'PowerPoint presentation', 'maca-downlist' ),
			'odp'  => __( 'Presentation', 'maca-downlist' ),
			'zip'  => __( 'ZIP archive', 'maca-downlist' ),
			'rar'  => __( 'RAR archive', 'maca-downlist' ),
			'7z'   => __( '7z archive', 'maca-downlist' ),
			'tar'  => __( 'Archive', 'maca-downlist' ),
			'gz'   => __( 'Archive', 'maca-downlist' ),
			'bz2'  => __( 'Archive', 'maca-downlist' ),
			'mp3'  => __( 'Audio file', 'maca-downlist' ),
			'wav'  => __( 'Audio file', 'maca-downlist' ),
			'ogg'  => __( 'Audio file', 'maca-downlist' ),
			'm4a'  => __( 'Audio file', 'maca-downlist' ),
			'flac' => __( 'Audio file', 'maca-downlist' ),
			'aac'  => __( 'Audio file', 'maca-downlist' ),
			'mp4'  => __( 'Video file', 'maca-downlist' ),
			'mov'  => __( 'Video file', 'maca-downlist' ),
			'avi'  => __( 'Video file', 'maca-downlist' ),
			'webm' => __( 'Video file', 'maca-downlist' ),
			'mkv'  => __( 'Video file', 'maca-downlist' ),
			'm4v'  => __( 'Video file', 'maca-downlist' ),
			'wmv'  => __( 'Video file', 'maca-downlist' ),
			'jpg'  => __( 'Image', 'maca-downlist' ),
			'jpeg' => __( 'Image', 'maca-downlist' ),
			'png'  => __( 'Image', 'maca-downlist' ),
			'gif'  => __( 'Image', 'maca-downlist' ),
			'webp' => __( 'Image', 'maca-downlist' ),
			'svg'  => __( 'Image', 'maca-downlist' ),
			'bmp'  => __( 'Image', 'maca-downlist' ),
			'ico'  => __( 'Image', 'maca-downlist' ),
			'avif' => __( 'Image', 'maca-downlist' ),
			'txt'  => __( 'Text file', 'maca-downlist' ),
			'md'   => __( 'Text file', 'maca-downlist' ),
			'log'  => __( 'Text file', 'maca-downlist' ),
		);

		if ( isset( $labels[ $extension ] ) ) {
			return $labels[ $extension ];
		}

		/* translators: %s: file extension such as PDF */
		return sprintf( __( '%s file', 'maca-downlist' ), strtoupper( $extension ) );
	}
}
