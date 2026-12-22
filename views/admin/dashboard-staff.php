<?php
/**
 * Cashier dashboard: their own sales and commission, their shift, the counter queue.
 * Never shows cost, profit or shop-wide takings.
 *
 * @package CodereyesMobileShopManager
 *
 * @var array $cmshop From Cmshop_Dashboard::staff_data().
 */

defined( 'ABSPATH' ) || exit;

$cmshop_money = static function ( int $cents ): string {
	return Cmshop_Settings::money( Cmshop_Money::from_cents( $cents ) );
};
$cmshop_ready = (int) ( $cmshop['repairs'][ Cmshop_Repair_Status::READY ] ?? 0 );
$cmshop_shift = $cmshop['shift'];
?>
<div class="wrap cmshop-wrap cmshop-dashboard">
	<hr class="wp-header-end">
	<header class="cmshop-dayhead">
		<div>
			<h1>
				<?php
				/* translators: %s: staff member's name. */
				echo esc_html( sprintf( __( 'Hello, %s', 'codereyes-mobile-shop-manager' ), wp_get_current_user()->display_name ) );
				?>
			</h1>
			<p><?php echo esc_html( wp_date( 'l, j F' ) ); ?></p>
		</div>
		<div class="cmshop-dayhead__actions">
			<a class="button button-hero" href="<?php echo esc_url( Cmshop_View::url( 'cmshop-repairs', array( 'action' => 'new' ) ) ); ?>"><?php esc_html_e( 'Book in repair', 'codereyes-mobile-shop-manager' ); ?></a>
			<a class="button button-primary button-hero" href="<?php echo esc_url( Cmshop_View::url( 'cmshop-pos' ) ); ?>"><?php esc_html_e( 'New sale', 'codereyes-mobile-shop-manager' ); ?></a>
		</div>
	</header>

	<div class="cmshop-today cmshop-today--staff">
		<div class="cmshop-today__figures">
			<h2><?php esc_html_e( 'My sales today', 'codereyes-mobile-shop-manager' ); ?></h2>
			<p class="cmshop-today__total"><?php echo esc_html( $cmshop_money( $cmshop['today']['total'] ) ); ?></p>
			<p class="cmshop-today__meta">
				<?php
				/* translators: %d: number of sales. */
				echo esc_html( sprintf( _n( '%d sale', '%d sales', $cmshop['today']['sales'], 'codereyes-mobile-shop-manager' ), $cmshop['today']['sales'] ) );
				?>
			</p>
		</div>
		<dl class="cmshop-today__rows">
			<div>
				<dt><?php esc_html_e( 'My sales this month', 'codereyes-mobile-shop-manager' ); ?></dt>
				<dd>
					<?php echo esc_html( $cmshop_money( $cmshop['month']['total'] ) ); ?>
					<small>
						<?php
						/* translators: %d: number of sales. */
						echo esc_html( sprintf( _n( '%d sale', '%d sales', $cmshop['month']['sales'], 'codereyes-mobile-shop-manager' ), $cmshop['month']['sales'] ) );
						?>
					</small>
				</dd>
			</div>
			<?php if ( $cmshop['commission'] ) : ?>
				<div>
					<dt><?php esc_html_e( 'My commission this month', 'codereyes-mobile-shop-manager' ); ?></dt>
					<dd>
						<?php echo esc_html( $cmshop_money( $cmshop['month']['commission'] ) ); ?>
						<small>
							<?php
							/* translators: %s: commission percentage. */
							echo esc_html( sprintf( __( '%s%% of your sales', 'codereyes-mobile-shop-manager' ), $cmshop['rate'] ) );
							?>
						</small>
					</dd>
				</div>
			<?php endif; ?>
			<div class="<?php echo esc_attr( null === $cmshop_shift ? 'is-owed' : '' ); ?>">
				<dt><?php esc_html_e( 'My cash register', 'codereyes-mobile-shop-manager' ); ?></dt>
				<dd>
					<a href="<?php echo esc_url( Cmshop_View::url( 'cmshop-shifts' ) ); ?>"><?php echo esc_html( null === $cmshop_shift ? __( 'Open shift', 'codereyes-mobile-shop-manager' ) : $cmshop_money( $cmshop_shift['summary']['expected'] ) ); ?></a>
					<small><?php echo esc_html( null === $cmshop_shift ? __( 'Count the float before your first sale.', 'codereyes-mobile-shop-manager' ) : __( 'Cash that should be in your drawer', 'codereyes-mobile-shop-manager' ) ); ?></small>
				</dd>
			</div>
		</dl>
	</div>

	<section class="cmshop-panel">
		<header class="cmshop-panel__head"><h2><?php esc_html_e( 'At the counter', 'codereyes-mobile-shop-manager' ); ?></h2></header>
		<ul class="cmshop-tasks">
			<?php if ( $cmshop_ready > 0 ) : ?>
				<li class="cmshop-tasks__item cmshop-tasks__item--info">
					<span class="dashicons dashicons-smartphone" aria-hidden="true"></span>
					<a href="<?php echo esc_url( Cmshop_View::url( 'cmshop-repairs', array( 'status' => Cmshop_Repair_Status::READY ) ) ); ?>">
						<?php
						/* translators: %d: repairs ready to collect. */
						echo esc_html( sprintf( _n( '%d repair ready to collect: tell the customer', '%d repairs ready to collect: tell the customers', $cmshop_ready, 'codereyes-mobile-shop-manager' ), $cmshop_ready ) );
						?>
					</a>
				</li>
			<?php endif; ?>
			<?php if ( $cmshop['dues']['sales'] > 0 ) : ?>
				<li class="cmshop-tasks__item cmshop-tasks__item--warn">
					<span class="dashicons dashicons-money-alt" aria-hidden="true"></span>
					<a href="<?php echo esc_url( Cmshop_View::url( 'cmshop-dues' ) ); ?>">
						<?php
						/* translators: %d: customers who owe money. */
						echo esc_html( sprintf( _n( '%d customer owes money: remind or collect', '%d customers owe money: remind or collect', $cmshop['dues']['customers'], 'codereyes-mobile-shop-manager' ), $cmshop['dues']['customers'] ) );
						?>
					</a>
				</li>
			<?php endif; ?>
			<li class="cmshop-tasks__item cmshop-tasks__item--muted">
				<span class="dashicons dashicons-lock" aria-hidden="true"></span>
				<a href="<?php echo esc_url( Cmshop_View::url( 'cmshop-shifts' ) ); ?>"><?php esc_html_e( 'Count the cash drawer before you leave', 'codereyes-mobile-shop-manager' ); ?></a>
			</li>
		</ul>
	</section>
</div>
