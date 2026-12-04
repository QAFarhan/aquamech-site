<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$addr  = ams_s( 'address' );
$hours = ams_s( 'hours' );
?>
</main>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div>
			<a class="brand brand-light" href="<?php echo esc_url( ams_url() ); ?>"><span class="brand-mark"><?php echo ams_icon( 'drop' ); // phpcs:ignore ?></span><span><?php echo esc_html( ams_name() ); ?></span></a>
			<p>RO plants, filters, installation and service.</p>
			<?php if ( $addr || $hours ) : ?><p class="small"><?php echo esc_html( trim( $addr . ' · ' . $hours, ' ·' ) ); ?></p><?php endif; ?>
		</div>
		<div>
			<h4>Products</h4>
			<a href="<?php echo esc_url( ams_url( 'ro-plants' ) ); ?>">RO plants</a>
			<a href="<?php echo esc_url( ams_url( 'filters-parts' ) ); ?>">Filters &amp; parts</a>
		</div>
		<div>
			<h4>Services</h4>
			<a href="<?php echo esc_url( ams_url( 'installation' ) ); ?>">Installation</a>
			<a href="<?php echo esc_url( ams_url( 'service-repair' ) ); ?>">Service &amp; repair</a>
			<a href="<?php echo esc_url( add_query_arg( 'item', 'Warranty claim', ams_url( 'service-repair' ) ) ); ?>#form">Warranty claim</a>
		</div>
		<div>
			<h4>Shop</h4>
			<a href="<?php echo esc_url( ams_url( 'about' ) ); ?>">About us</a>
			<a href="<?php echo esc_url( ams_url( 'contact' ) ); ?>">Contact</a>
			<?php if ( ams_s( 'phone' ) ) : ?><a href="<?php echo esc_attr( ams_tel() ); ?>">Call <?php echo esc_html( ams_s( 'phone' ) ); ?></a><?php endif; ?>
		</div>
	</div>
	<div class="wrap footer-bottom">
		<span>© <?php echo esc_html( current_time( 'Y' ) . ' ' . ams_name() ); ?>. All rights reserved.</span>
		<span>Prices in PKR · Taxes as applicable</span>
	</div>
</footer>
<a class="wa-float" href="<?php echo esc_url( ams_wa( 'Hi, I have a question about RO plants.' ) ); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?php echo ams_icon( 'chat' ); // phpcs:ignore ?></a>
<?php wp_footer(); ?>
</body>
</html>
