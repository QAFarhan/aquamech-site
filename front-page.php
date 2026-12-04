<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$plants = ams_products( array( 'domestic', 'commercial' ), 3 );
$parts  = ams_products( array( 'filter', 'part' ) );
$min    = 0;
foreach ( $parts as $p ) {
	if ( (float) $p->sale_price > 0 && ( ! $min || $p->sale_price < $min ) ) {
		$min = (float) $p->sale_price;
	}
}
?>
<section class="hero">
	<div class="wrap hero-in">
		<div class="hero-copy">
			<span class="pill">RO plants · Filters · Installation · Service</span>
			<h1>Pure water.<br>Every single drop.</h1>
			<p class="lead">Domestic and commercial RO plants, genuine spare parts and a service team that keeps your water clean — with warranty and filter-change reminders for every plant we install.</p>
			<div class="btns">
				<a class="btn btn-primary" href="<?php echo esc_url( ams_url( 'ro-plants' ) ); ?>">Browse RO plants</a>
				<a class="btn btn-ghost" href="<?php echo esc_url( ams_wa( 'Hi, I want to ask about an RO plant.' ) ); ?>" target="_blank" rel="noopener"><?php echo ams_icon( 'chat' ); // phpcs:ignore ?> Chat on WhatsApp</a>
			</div>
			<ul class="trust">
				<li><?php echo ams_icon( 'shield' ); // phpcs:ignore ?> <?php echo esc_html( ams_warranty() ); ?></li>
				<li><?php echo ams_icon( 'bell' ); // phpcs:ignore ?> Service reminders</li>
				<li><?php echo ams_icon( 'home' ); // phpcs:ignore ?> Home installation</li>
			</ul>
		</div>
		<div class="hero-form">
			<?php ams_form( 'callback', array( 'title' => 'Book a free site visit', 'intro' => "We'll call you back to confirm a time." ) ); ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="sec-head">
			<div><span class="eyebrow">Products</span><h2>RO plants &amp; spare parts</h2></div>
			<a class="btn btn-soft btn-sm" href="<?php echo esc_url( ams_url( 'ro-plants' ) ); ?>">See all plants →</a>
		</div>
		<div class="grid4">
			<?php foreach ( $plants as $p ) { ams_card( $p ); } ?>
			<?php if ( $parts ) : ?>
				<article class="card product">
					<a class="product-img" href="<?php echo esc_url( ams_url( 'filters-parts' ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo ams_svg_product( 'filter' ); // phpcs:ignore ?></a>
					<div class="product-body">
						<span class="eyebrow">Filters &amp; parts</span>
						<h3><a href="<?php echo esc_url( ams_url( 'filters-parts' ) ); ?>">Filter sets &amp; membranes</a></h3>
						<p class="muted small">Sediment, carbon, RO membrane, post-carbon, pumps and UV lamps.</p>
						<div class="product-foot"><strong><?php echo $min ? esc_html( 'From ' . ams_price( $min ) ) : 'Ask for price'; ?></strong><a class="btn btn-soft btn-sm" href="<?php echo esc_url( ams_url( 'filters-parts' ) ); ?>">View parts</a></div>
					</div>
				</article>
			<?php endif; ?>
		</div>
		<?php if ( ! $plants && ! $parts ) : ?><p class="muted">Products will appear here once they are added in the shop software.</p><?php endif; ?>
	</div>
</section>

<section class="section section-tint">
	<div class="wrap">
		<span class="eyebrow">Services</span>
		<h2>We install it, and we look after it</h2>
		<div class="grid4">
			<a class="card feature" href="<?php echo esc_url( ams_url( 'installation' ) ); ?>"><span class="ficon"><?php echo ams_icon( 'home' ); // phpcs:ignore ?></span><h3>Installation</h3><p>Site check, fitting and a water test at handover. Installation charge: <?php echo esc_html( ams_amount( 'install_home' ) ); ?>.</p></a>
			<a class="card feature" href="<?php echo esc_url( ams_url( 'service-repair' ) ); ?>"><span class="ficon"><?php echo ams_icon( 'wrench' ); // phpcs:ignore ?></span><h3>Repair &amp; maintenance</h3><p>Leaks, low flow, pump or motor problems — fixed at your home.</p></a>
			<a class="card feature" href="<?php echo esc_url( ams_url( 'filters-parts' ) ); ?>"><span class="ficon"><?php echo ams_icon( 'filter' ); // phpcs:ignore ?></span><h3>Filter replacement</h3><p>We remind you when filters are due and bring genuine replacements.</p></a>
			<a class="card feature" href="<?php echo esc_url( add_query_arg( 'item', 'Warranty claim', ams_url( 'service-repair' ) ) ); ?>#form"><span class="ficon"><?php echo ams_icon( 'shield' ); // phpcs:ignore ?></span><h3>Warranty support</h3><p>Every plant is registered with its warranty — just share your phone number.</p></a>
		</div>
	</div>
</section>

<section class="section band">
	<div class="wrap">
		<span class="eyebrow eyebrow-light">From booking to first glass</span>
		<h2>How installation works</h2>
		<ol class="steps">
			<li><span>01</span><h3>Book a visit</h3><p>Call, WhatsApp or fill the form. We confirm a time.</p></li>
			<li><span>02</span><h3>Water test &amp; advice</h3><p>We check your water and suggest the right plant.</p></li>
			<li><span>03</span><h3>Installation</h3><p>Fitted and tested at home. You get an invoice and warranty card.</p></li>
			<li><span>04</span><h3>Service reminders</h3><p>We remind you when it's time for a service or new filters.</p></li>
		</ol>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="cta">
			<div>
				<h2>Need clean water at home or office?</h2>
				<p>Visit the shop or call us — we'll recommend the right RO plant.</p>
				<?php if ( ams_s( 'address' ) || ams_s( 'hours' ) ) : ?><p class="small"><?php echo esc_html( trim( ams_s( 'address' ) . ' · ' . ams_s( 'hours' ), ' ·' ) ); ?></p><?php endif; ?>
			</div>
			<div class="btns">
				<?php if ( ams_s( 'phone' ) ) : ?><a class="btn btn-primary" href="<?php echo esc_attr( ams_tel() ); ?>">Call <?php echo esc_html( ams_s( 'phone' ) ); ?></a><?php endif; ?>
				<a class="btn btn-wa" href="<?php echo esc_url( ams_wa() ); ?>" target="_blank" rel="noopener">WhatsApp us</a>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
