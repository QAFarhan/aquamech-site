<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$item = isset( $_GET['item'] ) ? sanitize_text_field( wp_unslash( $_GET['item'] ) ) : ''; // phpcs:ignore
?>
<section class="page-head">
	<div class="wrap">
		<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ams_url() ); ?>">Home</a> / Service &amp; Repair</nav>
		<h1>Service &amp; repair</h1>
		<p class="lead-dark">Filter changes, repairs and yearly care for any RO plant — at your home.</p>
	</div>
</section>

<section class="section section-tight">
	<div class="wrap">
		<span class="eyebrow">What we do</span>
		<h2>Our services</h2>
		<div class="grid4">
			<div class="card feature"><span class="ficon"><?php echo ams_icon( 'wrench' ); // phpcs:ignore ?></span><h3>Repair</h3><p>Leaks, low flow, noisy pump or no water — usually fixed on the first visit.</p></div>
			<div class="card feature"><span class="ficon"><?php echo ams_icon( 'filter' ); // phpcs:ignore ?></span><h3>Filter change</h3><p>We bring genuine filters and change them in 20–30 minutes.</p></div>
			<div class="card feature"><span class="ficon"><?php echo ams_icon( 'clock' ); // phpcs:ignore ?></span><h3>Annual maintenance</h3><p>Yearly plan with service visits, filter changes and priority service.</p></div>
			<div class="card feature"><span class="ficon"><?php echo ams_icon( 'shield' ); // phpcs:ignore ?></span><h3>Warranty claims</h3><p>Covered fault? We fix or replace parts free of charge.</p></div>
		</div>
	</div>
</section>

<section class="section section-tint">
	<div class="wrap">
		<span class="eyebrow">Plans</span>
		<h2>Service plans</h2>
		<div class="grid3">
			<div class="card plan"><span class="eyebrow">Single visit</span><p class="plan-price"><?php echo esc_html( ams_amount( 'service_single' ) ); ?></p><ul class="checks"><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Check-up &amp; cleaning</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Parts charged separately</li></ul><a class="btn btn-soft btn-block" href="<?php echo esc_url( add_query_arg( 'item', 'Other', ams_url( 'service-repair' ) ) ); ?>#form">Choose plan</a></div>
			<div class="card plan plan-featured"><span class="eyebrow">Yearly care</span><p class="plan-price"><?php echo esc_html( ams_amount( 'service_yearly' ) ); ?><?php echo ams_s( 'service_yearly' ) ? '<small>/yr</small>' : ''; ?></p><ul class="checks"><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Regular service visits</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Filter set included</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Priority booking</li></ul><a class="btn btn-primary btn-block" href="<?php echo esc_url( add_query_arg( 'item', 'Yearly care plan', ams_url( 'service-repair' ) ) ); ?>#form">Choose plan</a></div>
			<div class="card plan"><span class="eyebrow">Commercial AMC</span><p class="plan-price">On quote</p><ul class="checks"><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Monthly visits</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> TDS reports</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Same-day breakdown service</li></ul><a class="btn btn-soft btn-block" href="<?php echo esc_url( ams_url( 'contact' ) ); ?>">Get a quote</a></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap split">
		<div>
			<span class="eyebrow">Common problems</span>
			<h2>What's wrong with my plant?</h2>
			<details class="faq" open><summary>Water flow has become very slow</summary><p>Usually blocked filters or a tired membrane. A filter change normally fixes it.</p></details>
			<details class="faq"><summary>Water tastes salty or bitter</summary><p>The RO membrane may be worn out or the post-carbon filter is due. We test TDS and tell you what needs changing.</p></details>
			<details class="faq"><summary>The plant keeps running and won't stop</summary><p>Often a faulty auto-cut switch or low tank pressure. Book a repair visit.</p></details>
			<details class="faq"><summary>Water is leaking under the sink</summary><p>Turn off the inlet valve and call us. Loose fittings or a cracked housing are quick fixes.</p></details>
		</div>
		<?php ams_form( 'service', array( 'title' => 'Book a service', 'item' => $item ) ); ?>
	</div>
</section>
<?php
get_footer();
