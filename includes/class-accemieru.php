<?php
/**
 * The verification tag and the [accemieru] shortcode.
 *
 * @package Accemieru
 */

defined( 'ABSPATH' ) || exit;

/**
 * Outputs the ownership tag and the accessibility statement.
 */
class Accemieru {

	const OPTION    = 'accemieru';
	const SERVICE   = 'https://accemieru.jp';
	const TRANSIENT = 'accemieru_statement';
	const CACHE     = HOUR_IN_SECONDS;

	/**
	 * Registers the hooks.
	 */
	public static function init() {
		add_action( 'wp_head', array( __CLASS__, 'verification_tag' ), 1 );
		add_shortcode( 'accemieru', array( __CLASS__, 'shortcode' ) );
	}

	/**
	 * The saved settings.
	 *
	 * @return array{verification: string, site_key: string, credit: bool}
	 */
	public static function settings() {
		$saved = get_option( self::OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();
		return array(
			'verification' => isset( $saved['verification'] ) ? (string) $saved['verification'] : '',
			'site_key'     => isset( $saved['site_key'] ) ? (string) $saved['site_key'] : '',
			'credit'       => ! empty( $saved['credit'] ), // Off unless the administrator turns it on.
		);
	}

	/**
	 * Prints the meta tag that proves the ownership of the site on the front page.
	 */
	public static function verification_tag() {
		$token = self::settings()['verification'];
		if ( '' === $token || ! ( is_front_page() || is_home() ) ) {
			return;
		}
		printf( '<meta name="accemieru-verification" content="%s">' . "\n", esc_attr( $token ) );
	}

	/**
	 * Gets the statement from Accemieru, cached for an hour.
	 *
	 * @param bool $fresh Skip the cache.
	 * @return array|WP_Error The data, or the reason it could not be read.
	 */
	public static function fetch( $fresh = false ) {
		$settings = self::settings();
		$key      = $settings['site_key'];
		if ( '' === $key ) {
			return new WP_Error( 'accemieru_no_key', __( 'The site key is not set.', 'accemieru' ) );
		}
		$cached = $fresh ? false : get_transient( self::TRANSIENT );
		if ( is_array( $cached ) && isset( $cached['key'], $cached['credit'], $cached['data'] ) && $cached['key'] === $key && $cached['credit'] === $settings['credit'] ) {
			return $cached['data'];
		}
		$url      = add_query_arg( 'credit', $settings['credit'] ? '1' : '0', self::SERVICE . '/api/sites/' . rawurlencode( $key ) . '.json' );
		$response = wp_remote_get( $url, array( 'timeout' => 8 ) );
		if ( is_wp_error( $response ) ) {
			return $response;
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( 404 === $code ) {
			return new WP_Error( 'accemieru_not_found', __( 'Accemieru did not return the statement. Check the site key, that the site is verified, and that the plan includes the automatic statement.', 'accemieru' ) );
		}
		if ( 200 !== $code || ! is_array( $data ) || ! isset( $data['html'] ) || ! is_string( $data['html'] ) ) {
			/* translators: %d: HTTP status code. */
			return new WP_Error( 'accemieru_http', sprintf( __( 'Accemieru could not be reached (HTTP %d).', 'accemieru' ), $code ) );
		}
		// Keep only the values the plugin uses, sanitized before they are stored or returned.
		$data = array(
			'site' => isset( $data['site'] ) && is_string( $data['site'] ) ? sanitize_text_field( $data['site'] ) : '',
			'html' => wp_kses_post( $data['html'] ),
		);
		set_transient(
			self::TRANSIENT,
			array(
				'key'    => $key,
				'credit' => $settings['credit'],
				'data'   => $data,
			),
			self::CACHE
		);
		return $data;
	}

	/**
	 * Renders the [accemieru] shortcode.
	 *
	 * @return string HTML.
	 */
	public static function shortcode() {
		$data = self::fetch();
		if ( is_wp_error( $data ) ) {
			$stale = get_transient( self::TRANSIENT . '_last' );
			if ( is_array( $stale ) && isset( $stale['html'] ) ) {
				$data = $stale;
			} elseif ( current_user_can( 'manage_options' ) ) {
				return '<p class="accemieru-error">' . esc_html( $data->get_error_message() ) . ' '
					. esc_html__( 'This message is shown only to administrators.', 'accemieru' ) . '</p>';
			} else {
				return '';
			}
		} else {
			set_transient( self::TRANSIENT . '_last', $data, WEEK_IN_SECONDS );
		}
		self::style();
		// The statement is written in Japanese by Accemieru. It was sanitized before it was stored; this escapes the output.
		return wp_kses_post( $data['html'] );
	}

	/**
	 * Adds a few lines of CSS so that the results table has borders in any theme.
	 */
	public static function style() {
		$css = '.accemieru-statement table{border-collapse:collapse;width:100%}'
			. '.accemieru-statement th,.accemieru-statement td{border:1px solid currentColor;padding:.4em .6em;text-align:left;vertical-align:top}';
		wp_register_style( 'accemieru', false, array(), '1.0.1' );
		wp_add_inline_style( 'accemieru', $css );
		wp_enqueue_style( 'accemieru' );
	}
}
