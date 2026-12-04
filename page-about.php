<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$story = ams_s( 'about_story' );
$areas = ams_s( 'areas' );
?>
<section class="page-head">
	<div class="wrap">
		<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ams_url() ); ?>">Home</a> / About</nav>
		<h1>Clean water is our only business</h1>
		<p class="lead-dark"><?php echo esc_html( ams_name() ); ?> sells, installs and services RO plants<?php echo $areas ? esc_html( ' across ' . $areas ) : ''; ?>.</p>
	</div>
</section>

<section class="section section-tight">
	<div class="wrap split">
		<div>
			<span class="eyebrow">Our story</span>
			<h2>A local shop that looks after you</h2>
			<?php if ( $story ) : ?>
				<?php echo wpautop( esc_html( $story ) ); // phpcs:ignore ?>
			<?php else : ?>
				<p class="lead-dark">We are a local RO plant shop. We test your water first, recommend only what you need, and stay in touch after installation so your water stays clean.</p>
			<?php endif; ?>
			<p>Today we sell and install home and commercial RO plants, stock genuine spare parts, and service plants<?php echo $areas ? esc_html( ' across ' . $areas ) : ' in our area'; ?>.</p>
		</div>
		<div class="card about-art"><?php echo ams_svg_product( 'domestic' ); // phpcs:ignore ?></div>
	</div>
</section>

<section class="section section-tint">
	<div class="wrap">
		<span class="eyebrow">What we stand for</span>
		<h2>Why customers choose us</h2>
		<div class="grid3">
			<div class="card feature"><span class="ficon"><?php echo ams_icon( 'flask' ); // phpcs:ignore ?></span><h3>Honest advice</h3><p>We test your water first and recommend only what you need.</p></div>
			<div class="card feature"><span class="ficon"><?php echo ams_icon( 'star' ); // phpcs:ignore ?></span><h3>Genuine parts</h3><p>Original filters and membranes — no cheap copies.</p></div>
			<div class="card feature"><span class="ficon"><?php echo ams_icon( 'bell' ); // phpcs:ignore ?></span><h3>On-time service</h3><p>We remind you before filters are due, so you never forget.</p></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="cta">
			<div><h2>Come and see us</h2><p><?php echo esc_html( trim( ams_s( 'address' ) . ' · ' . ams_s( 'hours' ), ' ·' ) ? trim( ams_s( 'address' ) . ' · ' . ams_s( 'hours' ), ' ·' ) : 'Call or WhatsApp us for directions.' ); ?></p></div>
			<div class="btns"><a class="btn btn-primary" href="<?php echo esc_url( ams_url( 'contact' ) ); ?>">Contact us</a></div>
		</div>
	</div>
</section>
<?php
get_footer();
