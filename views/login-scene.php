<?php
/**
 * Decorative phone on the login page. Everything on it is the shop's own public details.
 *
 * @package CodereyesMobileShopManager
 *
 * @var array $cmshop { shop: string, address: string, phone: string }
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="cmshop-scene" aria-hidden="true">
	<div class="cmshop-phone">
		<span class="cmshop-phone__speaker"></span>
		<p class="cmshop-phone__date"><?php echo esc_html( wp_date( 'l, j F' ) ); ?></p>
		<p class="cmshop-phone__time" data-cmshop-clock="<?php echo esc_attr( (string) wp_timezone()->getOffset( new DateTimeImmutable() ) ); ?>"><?php echo esc_html( wp_date( 'g:i' ) ); ?></p>
		<div class="cmshop-phone__cards">
			<p><strong><?php echo esc_html( $cmshop['shop'] ); ?></strong><?php echo nl2br( esc_html( $cmshop['address'] ) ); ?></p>
			<?php if ( '' !== $cmshop['phone'] ) : ?>
				<p><strong><?php esc_html_e( 'Call the shop', 'codereyes-mobile-shop-manager' ); ?></strong><?php echo esc_html( $cmshop['phone'] ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</div>
