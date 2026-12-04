<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$phone = ams_s( 'phone' );
$wa    = ams_s( 'whatsapp' ) ? ams_s( 'whatsapp' ) : $phone;
?>
<section class="page-head">
	<div class="wrap">
		<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ams_url() ); ?>">Home</a> / Contact</nav>
		<h1>Get in touch</h1>
		<p class="lead-dark">Call, WhatsApp or visit the shop — or send us a message and we'll call you back.</p>
	</div>
</section>
<section class="section section-tight">
	<div class="wrap split">
		<div class="contact-cards">
			<a class="card info" href="<?php echo esc_attr( $phone ? ams_tel() : '#form' ); ?>"><span class="ficon"><?php echo ams_icon( 'phone' ); // phpcs:ignore ?></span><span><strong>Call us</strong><br><?php echo esc_html( $phone ? $phone : 'Phone number coming soon' ); ?></span></a>
			<a class="card info" href="<?php echo esc_url( ams_wa( 'Hi!' ) ); ?>" target="_blank" rel="noopener"><span class="ficon"><?php echo ams_icon( 'chat' ); // phpcs:ignore ?></span><span><strong>WhatsApp</strong><br><?php echo esc_html( $wa ? $wa : 'Send us a message' ); ?></span></a>
			<?php if ( ams_s( 'map_url' ) ) : ?>
				<a class="card info" href="<?php echo esc_url( ams_s( 'map_url' ) ); ?>" target="_blank" rel="noopener"><span class="ficon"><?php echo ams_icon( 'pin' ); // phpcs:ignore ?></span><span><strong>Visit the shop</strong><br><?php echo esc_html( ams_s( 'address' ) ? ams_s( 'address' ) : 'Open in Google Maps' ); ?></span></a>
			<?php else : ?>
				<div class="card info"><span class="ficon"><?php echo ams_icon( 'pin' ); // phpcs:ignore ?></span><span><strong>Visit the shop</strong><br><?php echo esc_html( ams_s( 'address' ) ? ams_s( 'address' ) : 'Address coming soon' ); ?></span></div>
			<?php endif; ?>
			<div class="card info"><span class="ficon"><?php echo ams_icon( 'clock' ); // phpcs:ignore ?></span><span><strong>Opening hours</strong><br><?php echo esc_html( ams_s( 'hours' ) ? ams_s( 'hours' ) : 'Call us for timings' ); ?></span></div>
		</div>
		<?php ams_form( 'contact', array( 'title' => 'Send us a message' ) ); ?>
	</div>
</section>
<?php
get_footer();
