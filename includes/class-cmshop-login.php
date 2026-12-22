<?php
/**
 * The shop's own look on the WordPress login page, and where counter staff land.
 *
 * @package CodereyesMobileShopManager
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

/**
 * Only changes how wp-login.php looks, and only when the shop turns it on in
 * Settings. The form, its checks and other plugins' login steps are untouched.
 */
final class Cmshop_Login {

	/**
	 * Hook in.
	 */
	public function register(): void {
		add_filter( 'login_redirect', array( $this, 'redirect' ), 10, 3 );
		add_action( 'login_init', array( $this, 'style' ) );
	}

	/**
	 * Send counter staff to the shop instead of their WordPress profile.
	 *
	 * @param string           $url       Where WordPress would go.
	 * @param string           $requested Page asked for ('' when none).
	 * @param WP_User|WP_Error $user      Who logged in.
	 * @return string
	 */
	public function redirect( $url, $requested, $user ): string {
		$is_cashier = $user instanceof WP_User && user_can( $user, Cmshop_Installer::CAP_SELL ) && ! user_can( $user, 'edit_posts' );

		return $is_cashier && in_array( (string) $requested, array( '', admin_url() ), true ) ? admin_url( 'admin.php?page=cmshop' ) : (string) $url;
	}

	/**
	 * Add the shop's look. Skipped in the small "session expired" window.
	 */
	public function style(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
		if ( 1 !== (int) Cmshop_Settings::get( 'login_page' ) || isset( $_REQUEST['interim-login'] ) ) {
			return;
		}

		add_action( 'login_enqueue_scripts', array( $this, 'assets' ) );
		add_action( 'login_header', array( $this, 'scene' ) );
		add_filter( 'login_headerurl', 'home_url', 10, 0 );
		add_filter(
			'login_headertext',
			static function (): string {
				return esc_html( (string) Cmshop_Settings::get( 'shop_name' ) );
			}
		);
		add_filter(
			'login_body_class',
			static function ( array $classes ): array {
				return array_merge( $classes, array( 'cmshop-login' ) );
			}
		);
	}

	/**
	 * Stylesheet, clock and logo.
	 */
	public function assets(): void {
		wp_enqueue_style( 'cmshop-login', CMSHOP_URL . 'assets/css/login.css', array( 'login' ), CMSHOP_VERSION );
		wp_enqueue_script( 'cmshop-login', CMSHOP_URL . 'assets/js/login.js', array(), CMSHOP_VERSION, true );

		$logo = Cmshop_Settings::logo_url();

		if ( '' !== $logo ) {
			wp_add_inline_style( 'cmshop-login', sprintf( '.cmshop-login #login > h1 a{background-image:url("%s");background-position:left center;background-size:contain;height:56px;text-indent:-9999px}', esc_url( $logo ) ) );
		}
	}

	/**
	 * The phone beside the form: time, date and how to reach the shop.
	 */
	public function scene(): void {
		$cmshop = array(
			'shop'    => (string) Cmshop_Settings::get( 'shop_name' ),
			'address' => (string) Cmshop_Settings::get( 'shop_address' ),
			'phone'   => (string) Cmshop_Settings::get( 'shop_phone' ),
		);

		include CMSHOP_DIR . 'views/login-scene.php';
	}
}
