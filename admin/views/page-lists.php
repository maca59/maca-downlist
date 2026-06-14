<?php
/**
 * maca DownList → Lists admin page.
 *
 * @package Maca_Downlist
 *
 * @var WP_Term[] $lists
 * @var string    $page_url
 * @var string    $sf_list_error
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="wrap maca-downlist-lists-wrap">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

	<?php if ( current_user_can( 'manage_options' ) && ! shortcode_exists( 'maca_downlist' ) ) : ?>
		<div class="notice notice-error"><p>
			<?php esc_html_e( 'maca DownList shortcodes are not registered. Update the plugin to the latest version (includes/class-maca-downlist-shortcode.php).', 'maca-downlist' ); ?>
		</p></div>
	<?php endif; ?>

	<p class="description">
		<?php esc_html_e( 'Paste the shortcode into a Shortcode block or classic editor (not a plain paragraph). Use straight quotes " like in the copy field below.', 'maca-downlist' ); ?>
	</p>

	<?php
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin notice after redirect; no state change.
	if ( isset( $_GET['maca_downlist_list_created'] ) && '1' === sanitize_key( wp_unslash( $_GET['maca_downlist_list_created'] ) ) ) :
		?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'List created.', 'maca-downlist' ); ?></p></div>
	<?php endif; ?>

	<?php if ( ! empty( $sf_list_error ) ) : ?>
		<div class="notice notice-error is-dismissible"><p><?php echo esc_html( $sf_list_error ); ?></p></div>
	<?php endif; ?>

	<h2><?php esc_html_e( 'Add New List', 'maca-downlist' ); ?></h2>
	<form method="post" action="<?php echo esc_url( $page_url ); ?>">
		<?php wp_nonce_field( 'maca_downlist_add_list', 'maca_downlist_list_nonce' ); ?>
		<input type="hidden" name="maca_downlist_list_action" value="add" />
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="maca_downlist_list_name"><?php esc_html_e( 'Name', 'maca-downlist' ); ?></label></th>
				<td>
					<input name="maca_downlist_list_name" id="maca_downlist_list_name" type="text" value="" size="40" required />
					<p class="description"><?php esc_html_e( 'The name is how it appears on your site.', 'maca-downlist' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="maca_downlist_list_slug"><?php esc_html_e( 'Slug', 'maca-downlist' ); ?></label></th>
				<td>
					<input name="maca_downlist_list_slug" id="maca_downlist_list_slug" type="text" value="" size="40" />
					<p class="description"><?php esc_html_e( 'Optional. URL-friendly version of the name.', 'maca-downlist' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="maca_downlist_list_description"><?php esc_html_e( 'Description', 'maca-downlist' ); ?></label></th>
				<td>
					<textarea name="maca_downlist_list_description" id="maca_downlist_list_description" rows="3" class="large-text"></textarea>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="sf_list_heading"><?php esc_html_e( 'Display heading', 'maca-downlist' ); ?></label></th>
				<td>
					<input type="text" name="sf_list_heading" id="sf_list_heading" class="large-text" value="" />
					<p class="description"><?php esc_html_e( 'Optional title shown above the file list on the site. Leave empty to use the list name.', 'maca-downlist' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="sf_list_intro"><?php esc_html_e( 'Intro text', 'maca-downlist' ); ?></label></th>
				<td>
					<textarea name="sf_list_intro" id="sf_list_intro" class="large-text" rows="3"></textarea>
					<p class="description"><?php esc_html_e( 'Optional short text below the heading.', 'maca-downlist' ); ?></p>
				</td>
			</tr>
		</table>
		<?php submit_button( __( 'Add New List', 'maca-downlist' ) ); ?>
	</form>

	<h2><?php esc_html_e( 'Lists', 'maca-downlist' ); ?></h2>

	<?php if ( empty( $lists ) ) : ?>
		<p><?php esc_html_e( 'No lists yet.', 'maca-downlist' ); ?></p>
	<?php else : ?>
		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Name', 'maca-downlist' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Slug', 'maca-downlist' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Shortcode', 'maca-downlist' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $lists as $term ) : ?>
					<tr>
						<td>
							<strong>
								<a href="<?php echo esc_url( Maca_Downlist_Admin::get_list_edit_url( $term->term_id ) ); ?>">
									<?php echo esc_html( $term->name ); ?>
								</a>
							</strong>
						</td>
						<td><code><?php echo esc_html( $term->slug ); ?></code></td>
						<td>
							<?php
							$maca_downlist_shortcode = Maca_Downlist_Shortcode::build_shortcode(
								$term->slug,
								array(
									'layout'  => 'list',
									'heading' => 'yes',
								)
							);
							$maca_downlist_input_id  = 'maca-downlist-shortcode-' . (int) $term->term_id;
							?>
							<label class="screen-reader-text" for="<?php echo esc_attr( $maca_downlist_input_id ); ?>">
								<?php esc_html_e( 'Shortcode for this list', 'maca-downlist' ); ?>
							</label>
							<input
								type="text"
								readonly
								class="large-text code maca-downlist-shortcode-copy"
								id="<?php echo esc_attr( $maca_downlist_input_id ); ?>"
								value="<?php echo esc_attr( $maca_downlist_shortcode ); ?>"
								onfocus="this.select();"
							/>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>
