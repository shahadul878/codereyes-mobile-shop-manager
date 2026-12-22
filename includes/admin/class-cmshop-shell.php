<?php
/**
 * The shop's own sidebar on Mobile Shop screens.
 *
 * @package CodereyesMobileShopManager
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

/**
 * Replaces the WordPress menu and toolbar, on this plugin's screens only,
 * with a sidebar that carries the shop's name and logo. Settings can turn it off.
 */
final class Cmshop_Shell {

	/**
	 * Sidebar order: page slug => [group, dashicon]. Pages the user may not open are left out.
	 */
	private const PAGES = array(
		Cmshop_Admin::SLUG => array( 'counter', 'dashboard' ),
		'cmshop-pos'       => array( 'counter', 'cart' ),
		'cmshop-sales'     => array( 'counter', 'media-text' ),
		'cmshop-repairs'   => array( 'counter', 'admin-tools' ),
		'cmshop-dues'      => array( 'counter', 'clipboard' ),
		'cmshop-shifts'    => array( 'counter', 'lock' ),
		'cmshop-items'     => array( 'shop', 'smartphone' ),
		'cmshop-suppliers' => array( 'shop', 'store' ),
		'cmshop-customers' => array( 'shop', 'groups' ),
		'cmshop-staff'     => array( 'shop', 'awards' ),
		'cmshop-settings'  => array( 'shop', 'admin-generic' ),
	);

	/**
	 * Hook in.
	 */
	public function register(): void {
		add_filter( 'admin_body_class', array( $this, 'body_class' ) );
		add_action( 'in_admin_header', array( $this, 'render' ) );
	}

	/**
	 * Whether the current screen gets the sidebar. The point of sale is full screen already.
	 *
	 * @return bool
	 */
	private static function is_active(): bool {
		global $plugin_page;

		return isset( self::PAGES[ (string) $plugin_page ] ) && 'cmshop-pos' !== $plugin_page && Cmshop_Staff::can_sell() && 1 === (int) Cmshop_Settings::get( 'app_shell' );
	}

	/**
	 * Mark the page so the stylesheet hides the WordPress menu and toolbar.
	 *
	 * @param string $classes Body classes.
	 * @return string
	 */
	public function body_class( string $classes ): string {
		return self::is_active() ? $classes . ' cmshop-app' : $classes;
	}

	/**
	 * Print the sidebar.
	 */
	public function render(): void {
		if ( ! self::is_active() ) {
			return;
		}

		$cmshop = array(
			'groups'  => self::groups(),
			'current' => (string) $GLOBALS['plugin_page'],
			'shop'    => (string) Cmshop_Settings::get( 'shop_name' ),
			'logo'    => Cmshop_Settings::logo_url(),
			'user'    => wp_get_current_user(),
			// Counter staff have nothing to do in the rest of wp-admin.
			'wp'      => current_user_can( 'edit_posts' ),
		);

		include CMSHOP_DIR . 'views/admin/shell.php';
	}

	/**
	 * Links the user may open, by group. WordPress has already dropped the others from its menu.
	 *
	 * @return array<string, array[]> Group => rows of slug, label, icon.
	 */
	private static function groups(): array {
		global $submenu;

		$labels = array_column( (array) ( $submenu[ Cmshop_Admin::SLUG ] ?? array() ), 0, 2 );
		$groups = array();

		foreach ( array_intersect_key( self::PAGES, $labels ) as $slug => $page ) {
			$groups[ $page[0] ][] = array(
				'slug'  => $slug,
				'label' => (string) $labels[ $slug ],
				'icon'  => $page[1],
			);
		}

		return $groups;
	}
}
