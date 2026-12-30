<?php
/**
 * The settings page: "Settings > Accemieru".
 *
 * @package Accemieru
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings, connection check and the draft accessibility page.
 */
class Accemieru_Settings {

	const PAGE = 'accemieru';

	/**
	 * Registers the hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_post_accemieru_draft', array( __CLASS__, 'create_draft' ) );
		add_action( 'update_option_' . Accemieru::OPTION, array( __CLASS__, 'clear_cache' ) );
		add_action( 'add_option_' . Accemieru::OPTION, array( __CLASS__, 'clear_cache' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/accemieru.php' ), array( __CLASS__, 'action_link' ) );
	}

	/**
	 * Adds the page under Settings.
	 */
	public static function menu() {
		add_options_page( __( 'Accemieru', 'accemieru' ), __( 'Accemieru', 'accemieru' ), 'manage_options', self::PAGE, array( __CLASS__, 'page' ) );
	}

	/**
	 * Adds a "Settings" link on the plugins screen.
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public static function action_link( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'Settings', 'accemieru' ) . '</a>' );
		return $links;
	}

	/**
	 * Registers the option.
	 */
	public static function register() {
		register_setting(
			self::PAGE,
			Accemieru::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => array(),
			)
		);
	}

	/**
	 * Keeps only the characters the values can contain.
	 *
	 * @param mixed $input Submitted values.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = static function ( $name ) use ( $input ) {
			$value = isset( $input[ $name ] ) && is_scalar( $input[ $name ] ) ? trim( wp_unslash( (string) $input[ $name ] ) ) : '';
			if ( preg_match( '/content="([^"]*)"/', $value, $match ) ) { // The whole meta tag was pasted.
				$value = $match[1];
			}
			return substr( preg_replace( '/[^A-Za-z0-9_-]/', '', $value ), 0, 64 );
		};
		return array(
			'verification' => $clean( 'verification' ),
			'site_key'     => $clean( 'site_key' ),
			'credit'       => ! empty( $input['credit'] ),
		);
	}

	/**
	 * Drops the cached statement so that new settings take effect at once.
	 */
	public static function clear_cache() {
		delete_transient( Accemieru::TRANSIENT );
		delete_transient( Accemieru::TRANSIENT . '_last' );
	}

	/**
	 * Creates a draft page with a sample text and the shortcode, then opens it in the editor.
	 */
	public static function create_draft() {
		if ( ! current_user_can( 'publish_pages' ) ) {
			wp_die( esc_html__( 'You are not allowed to create pages.', 'accemieru' ) );
		}
		check_admin_referer( 'accemieru_draft' );
		// The statement on the page is written in Japanese by Accemieru, so the page title and the note are Japanese.
		$text  = '<!-- wp:shortcode -->[accemieru]<!-- /wp:shortcode -->';
		$text .= '<!-- wp:paragraph --><p>〔制定日・改定日〕</p><!-- /wp:paragraph -->';
		$page  = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => 'アクセシビリティについて',
				'post_content' => $text,
			),
			true
		);
		if ( is_wp_error( $page ) ) {
			wp_die( esc_html( $page->get_error_message() ) );
		}
		wp_safe_redirect( get_edit_post_link( $page, 'raw' ) );
		exit;
	}

	/**
	 * Prints the settings page.
	 */
	public static function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$settings = Accemieru::settings();
		$home     = home_url( '/' );
		$check    = add_query_arg( 'url', rawurlencode( $home ), Accemieru::SERVICE . '/' ) . '#check';
		$signup   = add_query_arg( 'site', rawurlencode( $home ), Accemieru::SERVICE . '/signup/' );
		$status   = '' === $settings['site_key'] ? null : Accemieru::fetch();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Accemieru', 'accemieru' ); ?></h1>
			<p><?php esc_html_e( 'Accemieru checks the pages of your site against the Japanese web accessibility standard JIS X 8341-3 with axe-core, keeps a record of the criteria you checked by hand, and makes the accessibility policy and test results you publish.', 'accemieru' ); ?></p>

			<h2><?php esc_html_e( '1. Check this site for free', 'accemieru' ); ?></h2>
			<p><?php esc_html_e( 'See the results of your front page for the 38 success criteria of JIS X 8341-3. No account is needed.', 'accemieru' ); ?></p>
			<p><a class="button" href="<?php echo esc_url( $check ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Check on accemieru.jp', 'accemieru' ); ?></a></p>

			<h2><?php esc_html_e( '2. Register the site and keep the statement up to date', 'accemieru' ); ?></h2>
			<ol>
				<li>
				<?php
				printf(
					/* translators: %s: link to the sign-up page. */
					esc_html__( '%s and add this site. Accounts are free.', 'accemieru' ),
					'<a href="' . esc_url( $signup ) . '" target="_blank" rel="noopener">' . esc_html__( 'Sign up for Accemieru', 'accemieru' ) . '</a>'
				);
				?>
				</li>
				<li><?php esc_html_e( 'Paste the meta tag shown for the ownership check below, save, and press "Check the meta tag" on Accemieru.', 'accemieru' ); ?></li>
				<li><?php esc_html_e( 'With a paid plan, the whole site is checked every week. Paste the site key below, then put [accemieru] on your accessibility page. The statement follows each new check and the criteria you record.', 'accemieru' ); ?></li>
			</ol>

			<form method="post" action="options.php">
				<?php settings_fields( self::PAGE ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="accemieru-verification"><?php esc_html_e( 'Ownership check (meta tag)', 'accemieru' ); ?></label></th>
						<td><input type="text" class="regular-text" id="accemieru-verification" name="<?php echo esc_attr( Accemieru::OPTION ); ?>[verification]" value="<?php echo esc_attr( $settings['verification'] ); ?>">
						<p class="description"><?php esc_html_e( 'Paste the whole meta tag or only its content value. It is added to the head of the front page.', 'accemieru' ); ?></p></td>
					</tr>
					<tr>
						<th scope="row"><label for="accemieru-site-key"><?php esc_html_e( 'Site key', 'accemieru' ); ?></label></th>
						<td><input type="text" class="regular-text" id="accemieru-site-key" name="<?php echo esc_attr( Accemieru::OPTION ); ?>[site_key]" value="<?php echo esc_attr( $settings['site_key'] ); ?>">
						<p class="description"><?php esc_html_e( 'The value of data-site in the embed tag shown on the site page of Accemieru (paid plans).', 'accemieru' ); ?></p></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Credit', 'accemieru' ); ?></th>
						<td><label><input type="checkbox" name="<?php echo esc_attr( Accemieru::OPTION ); ?>[credit]" value="1" <?php checked( $settings['credit'] ); ?>> <?php esc_html_e( 'Show "This page is made with Accemieru" under the statement', 'accemieru' ); ?></label></td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>

			<?php if ( null !== $status ) : ?>
				<h2><?php esc_html_e( 'Connection', 'accemieru' ); ?></h2>
				<?php if ( is_wp_error( $status ) ) : ?>
					<div class="notice notice-error inline"><p><?php echo esc_html( $status->get_error_message() ); ?></p></div>
				<?php else : ?>
					<div class="notice notice-success inline"><p>
					<?php
					/* translators: %s: host name of the site. */
					echo esc_html( sprintf( __( 'Connected. The statement for %s was received.', 'accemieru' ), $status['site'] ) );
					?>
					</p></div>
				<?php endif; ?>
			<?php endif; ?>

			<h2><?php esc_html_e( '3. Make the accessibility page', 'accemieru' ); ?></h2>
			<p><?php esc_html_e( 'Creates a draft page with [accemieru]. Edit the text in brackets, publish it, and link it from the footer.', 'accemieru' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="accemieru_draft">
				<?php wp_nonce_field( 'accemieru_draft' ); ?>
				<?php submit_button( __( 'Create a draft page', 'accemieru' ), 'secondary', 'submit', false ); ?>
			</form>
			<p class="description"><?php esc_html_e( 'Accemieru checks only pages that can be opened without logging in. Automatic checks find only part of the problems; the remaining criteria need to be checked by people.', 'accemieru' ); ?></p>
		</div>
		<?php
	}
}
