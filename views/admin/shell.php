<?php
/**
 * Sidebar of the Mobile Shop screens.
 *
 * @package CodereyesMobileShopManager
 *
 * @var array $cmshop { groups: array, current: string, shop: string, logo: string, user: WP_User, wp: bool }
 */

defined( 'ABSPATH' ) || exit;

$cmshop_group_labels = array(
	'counter' => __( 'Counter', 'codereyes-mobile-shop-manager' ),
	'shop'    => __( 'Shop', 'codereyes-mobile-shop-manager' ),
);
?>
<a class="screen-reader-text cmshop-skip" href="#wpbody-content"><?php esc_html_e( 'Skip to main content', 'codereyes-mobile-shop-manager' ); ?></a>
<div class="cmshop-shell">
	<header class="cmshop-shell__bar">
		<button type="button" class="cmshop-shell__toggle" aria-expanded="false" aria-controls="cmshop-side">
			<span class="dashicons dashicons-menu-alt" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'codereyes-mobile-shop-manager' ); ?></span>
		</button>
		<strong><?php echo esc_html( $cmshop['shop'] ); ?></strong>
		<a href="<?php echo esc_url( Cmshop_View::url( 'cmshop-pos' ) ); ?>"><?php esc_html_e( 'New sale', 'codereyes-mobile-shop-manager' ); ?></a>
	</header>
	<aside class="cmshop-side" id="cmshop-side">
		<a class="cmshop-side__brand" href="<?php echo esc_url( Cmshop_View::url( Cmshop_Admin::SLUG ) ); ?>">
			<?php if ( '' !== $cmshop['logo'] ) : ?>
				<img src="<?php echo esc_url( $cmshop['logo'] ); ?>" alt="">
			<?php else : ?>
				<span class="cmshop-side__mark" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $cmshop['shop'], 0, 1 ) ) ); ?></span>
			<?php endif; ?>
			<span><?php echo esc_html( $cmshop['shop'] ); ?></span>
		</a>
		<nav aria-label="<?php esc_attr_e( 'Mobile Shop', 'codereyes-mobile-shop-manager' ); ?>">
			<?php foreach ( $cmshop['groups'] as $cmshop_group => $cmshop_links ) : ?>
				<h2 id="cmshop-side-<?php echo esc_attr( $cmshop_group ); ?>"><?php echo esc_html( $cmshop_group_labels[ $cmshop_group ] ); ?></h2>
				<ul aria-labelledby="cmshop-side-<?php echo esc_attr( $cmshop_group ); ?>">
					<?php foreach ( $cmshop_links as $cmshop_link ) : ?>
						<li>
							<a href="<?php echo esc_url( Cmshop_View::url( $cmshop_link['slug'] ) ); ?>"<?php echo $cmshop_link['slug'] === $cmshop['current'] ? ' aria-current="page"' : ''; ?>>
								<span class="dashicons dashicons-<?php echo esc_attr( $cmshop_link['icon'] ); ?>" aria-hidden="true"></span><?php echo esc_html( wp_strip_all_tags( $cmshop_link['label'] ) ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</nav>
		<footer class="cmshop-side__foot">
			<a class="cmshop-side__user" href="<?php echo esc_url( get_edit_profile_url() ); ?>">
				<?php echo get_avatar( $cmshop['user']->ID, 32 ); ?>
				<span><?php echo esc_html( $cmshop['user']->display_name ); ?></span>
			</a>
			<?php if ( $cmshop['wp'] ) : ?>
				<a href="<?php echo esc_url( admin_url() ); ?>"><?php esc_html_e( 'WordPress admin', 'codereyes-mobile-shop-manager' ); ?></a>
			<?php endif; ?>
			<a href="<?php echo esc_url( wp_logout_url() ); ?>"><?php esc_html_e( 'Log out', 'codereyes-mobile-shop-manager' ); ?></a>
		</footer>
	</aside>
</div>
