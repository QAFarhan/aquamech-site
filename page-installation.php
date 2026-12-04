<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$item = isset( $_GET['item'] ) ? sanitize_text_field( wp_unslash( $_GET['item'] ) ) : ''; // phpcs:ignore
?>
<section class="page-head">
	<div class="wrap">
		<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ams_url() ); ?>">Home</a> / Installation</nav>
		<h1>RO plant installation</h1>
		<p class="lead-dark">We test your water, fit the plant neatly and register your warranty on the spot.</p>
	</div>
</section>

<section class="section section-tight">
	<div class="wrap">
		<span class="eyebrow">How it works</span>
		<h2>From booking to your first glass</h2>
		<ol class="steps steps-light">
			<li><span>01</span><h3>Book a visit</h3><p>Fill the form, call or WhatsApp us.</p></li>
			<li><span>02</span><h3>Free water test</h3><p>We check TDS and suggest the right plant.</p></li>
			<li><span>03</span><h3>Installation</h3><p>Most installs are done in 1–2 hours.</p></li>
			<li><span>04</span><h3>Handover</h3><p>Demo, warranty card and service reminders.</p></li>
		</ol>
	</div>
</section>

<section class="section section-tint">
	<div class="wrap">
		<span class="eyebrow">Charges</span>
		<h2>Installation charges</h2>
		<div class="grid3">
			<div class="card plan"><span class="eyebrow">Home plant</span><p class="plan-price"><?php echo esc_html( ams_amount( 'install_home' ) ); ?></p><ul class="checks"><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Under-sink or wall-mounted</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Site check &amp; water test</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Fitting and standard pipes</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Demo &amp; handover</li></ul></div>
			<div class="card plan plan-featured"><span class="eyebrow">Commercial plant</span><p class="plan-price">On quote</p><ul class="checks"><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Offices, schools, factories</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Site survey</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Frame &amp; plumbing setup</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Staff training</li></ul></div>
			<div class="card plan"><span class="eyebrow">Re-installation</span><p class="plan-price"><?php echo esc_html( ams_amount( 'install_reinstall' ) ); ?></p><ul class="checks"><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Moving house? We move your plant</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Uninstall &amp; pack</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Re-fit at new home</li><li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Leak test</li></ul></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap split">
		<div>
			<span class="eyebrow">Book now</span>
			<h2>Pick a time that suits you</h2>
			<p class="lead-dark">Tell us where you are and what you need. Not sure which plant? Choose "Not sure" and we'll advise after the water test.</p>
			<ul class="checks">
				<li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Most installs done in 1–2 hours</li>
				<li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> <?php echo esc_html( ams_warranty() ); ?> registered on the spot</li>
				<li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Filter-change reminders after installation</li>
			</ul>
		</div>
		<?php ams_form( 'booking', array( 'title' => 'Book your installation', 'item' => $item ) ); ?>
	</div>
</section>

<section class="section section-tint">
	<div class="wrap narrow">
		<h2>Questions</h2>
		<details class="faq"><summary>Do I need to buy pipes or fittings?</summary><p>No — we bring standard pipes and fittings. Extra-long pipe runs are charged separately; we tell you before we start.</p></details>
		<details class="faq"><summary>Is the water test really free?</summary><p>Yes. We check your water's TDS before installing so you get the right plant.</p></details>
		<details class="faq"><summary>How long does installation take?</summary><p>Usually 1–2 hours for a home plant. Commercial plants depend on the site.</p></details>
		<details class="faq"><summary>What if something goes wrong later?</summary><p>Your plant is registered with its warranty. Call or WhatsApp us with your phone number and we'll look it up.</p></details>
	</div>
</section>
<?php
get_footer();
