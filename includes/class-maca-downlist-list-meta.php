<?php
/**
 * List (taxonomy) meta: display heading and intro text.
 *
 * @package Maca_Downlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class Maca_Downlist_List_Meta
 */
class Maca_Downlist_List_Meta {

	const META_HEADING = '_sf_list_heading';
	const META_INTRO   = '_sf_list_intro';

	/**
	 * Initialize hooks.
	 */
	public function init() {
		$tax = Maca_Downlist_Post_Types::LIST_TAXONOMY;

		add_action( "{$tax}_add_form_fields", array( $this, 'render_add_fields' ) );
		add_action( "{$tax}_edit_form_fields", array( $this, 'render_edit_fields' ), 10, 2 );
		add_action( "created_{$tax}", array( $this, 'save_term_meta' ) );
		add_action( "edited_{$tax}", array( $this, 'save_term_meta' ) );
	}

	/**
	 * Fields when creating a list.
	 */
	public function render_add_fields() {
		wp_nonce_field( 'sf_save_list_meta', 'sf_list_meta_nonce' );
		?>
		<div class="form-field">
			<label for="sf_list_heading"><?php esc_html_e( 'Display heading', 'maca-downlist' ); ?></label>
			<input type="text" name="sf_list_heading" id="sf_list_heading" value="" />
			<p class="description"><?php esc_html_e( 'Optional title shown above the file list on the site. Leave empty to use the list name.', 'maca-downlist' ); ?></p>
		</div>
		<div class="form-field">
			<label for="sf_list_intro"><?php esc_html_e( 'Intro text', 'maca-downlist' ); ?></label>
			<textarea name="sf_list_intro" id="sf_list_intro" rows="3"></textarea>
			<p class="description"><?php esc_html_e( 'Optional short text below the heading.', 'maca-downlist' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Fields when editing a list.
	 *
	 * @param WP_Term $term Term object.
	 */
	public function render_edit_fields( $term ) {
		wp_nonce_field( 'sf_save_list_meta', 'sf_list_meta_nonce' );
		$heading = get_term_meta( $term->term_id, self::META_HEADING, true );
		$intro   = get_term_meta( $term->term_id, self::META_INTRO, true );
		?>
		<tr class="form-field">
			<th scope="row"><label for="sf_list_heading"><?php esc_html_e( 'Display heading', 'maca-downlist' ); ?></label></th>
			<td>
				<input type="text" name="sf_list_heading" id="sf_list_heading" class="large-text" value="<?php echo esc_attr( $heading ); ?>" />
				<p class="description"><?php esc_html_e( 'Optional title shown above the file list on the site. Leave empty to use the list name.', 'maca-downlist' ); ?></p>
			</td>
		</tr>
		<tr class="form-field">
			<th scope="row"><label for="sf_list_intro"><?php esc_html_e( 'Intro text', 'maca-downlist' ); ?></label></th>
			<td>
				<textarea name="sf_list_intro" id="sf_list_intro" class="large-text" rows="3"><?php echo esc_textarea( $intro ); ?></textarea>
				<p class="description"><?php esc_html_e( 'Optional short text below the heading.', 'maca-downlist' ); ?></p>
			</td>
		</tr>
		<?php
	}

	/**
	 * Save term meta.
	 *
	 * @param int $term_id Term ID.
	 */
	public function save_term_meta( $term_id ) {
		if ( ! isset( $_POST['sf_list_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sf_list_meta_nonce'] ) ), 'sf_save_list_meta' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$heading = isset( $_POST['sf_list_heading'] ) ? sanitize_text_field( wp_unslash( $_POST['sf_list_heading'] ) ) : '';
		$intro   = isset( $_POST['sf_list_intro'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sf_list_intro'] ) ) : '';

		update_term_meta( $term_id, self::META_HEADING, $heading );
		update_term_meta( $term_id, self::META_INTRO, $intro );
	}

	/**
	 * Resolve list term by slug or ID.
	 *
	 * @param string|int $list_slug_or_id List identifier.
	 * @return WP_Term|null
	 */
	public static function get_list_term( $list_slug_or_id ) {
		if ( empty( $list_slug_or_id ) ) {
			return null;
		}

		$tax = Maca_Downlist_Post_Types::LIST_TAXONOMY;

		if ( is_numeric( $list_slug_or_id ) ) {
			$term = get_term( (int) $list_slug_or_id, $tax );
		} else {
			$term = get_term_by( 'slug', $list_slug_or_id, $tax );
		}

		if ( ! $term || is_wp_error( $term ) ) {
			return null;
		}

		return $term;
	}

	/**
	 * Heading and intro for frontend display.
	 *
	 * @param string|int $list_slug_or_id List identifier.
	 * @param bool       $show_heading      Whether to output a heading block.
	 * @return array{heading: string, intro: string, show_header: bool}
	 */
	public static function get_list_header( $list_slug_or_id, $show_heading = true ) {
		$empty = array(
			'heading'     => '',
			'intro'       => '',
			'show_header' => false,
		);

		if ( ! $show_heading ) {
			return $empty;
		}

		$term = self::get_list_term( $list_slug_or_id );
		if ( ! $term ) {
			return $empty;
		}

		$custom_heading = get_term_meta( $term->term_id, self::META_HEADING, true );
		$intro          = get_term_meta( $term->term_id, self::META_INTRO, true );

		$heading = $custom_heading ? $custom_heading : $term->name;

		return array(
			'heading'     => $heading,
			'intro'       => $intro,
			'show_header' => (bool) $heading || (bool) $intro,
		);
	}
}
