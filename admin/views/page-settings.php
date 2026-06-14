<?php
/**
 * Settings page view (WordPress.org build).
 *
 * @package Maca_Downlist
 * @var string $default_layout
 * @var bool   $show_frontend_credit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap">
	<h1><?php esc_html_e( 'maca DownList Settings', 'maca-downlist' ); ?></h1>

	<form method="post" action="" id="maca-downlist-settings-form">
		<?php wp_nonce_field( 'maca_downlist_save_settings', 'maca_downlist_settings_nonce' ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="maca_downlist_default_layout"><?php esc_html_e( 'Default layout', 'maca-downlist' ); ?></label></th>
				<td>
					<select name="maca_downlist_default_layout" id="maca_downlist_default_layout">
						<option value="grid" <?php selected( $default_layout, 'grid' ); ?>><?php esc_html_e( 'Grid', 'maca-downlist' ); ?></option>
						<option value="list" <?php selected( $default_layout, 'list' ); ?>><?php esc_html_e( 'List', 'maca-downlist' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'Used when layout is not specified in the shortcode or block.', 'maca-downlist' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Front-end credit', 'maca-downlist' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="maca_downlist_show_frontend_credit" value="1" <?php checked( $show_frontend_credit ); ?> />
						<?php esc_html_e( 'Show “Powered by maca DownList” on front-end lists (opt-in)', 'maca-downlist' ); ?>
					</label>
				</td>
			</tr>
		</table>
		<?php submit_button(); ?>
	</form>

	<p class="description" style="margin-top:1.5em;">
		<?php
		printf(
			wp_kses(
				/* translators: %s: URL to the Pro product page. */
				__( 'Need download logs, video player, or guest comments? See <a href="%s">maca DownList Pro</a>.', 'maca-downlist' ),
				array(
					'a' => array(
						'href' => array(),
					),
				)
			),
			esc_url( 'https://maca.se/maca-downlist-pro/' )
		);
		?>
	</p>
</div>
