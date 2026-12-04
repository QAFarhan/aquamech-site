<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$plants = ams_products( array( 'domestic', 'commercial' ) );
$counts = array_count_values( wp_list_pluck( $plants, 'web_type' ) );
?>
<section class="page-head">
	<div class="wrap">
		<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ams_url() ); ?>">Home</a> / RO Plants</nav>
		<h1>RO plants</h1>
		<p class="lead-dark">Home and commercial RO plants — every plant comes with installation, a free water test and <?php echo esc_html( strtolower( ams_warranty() ) ); ?>.</p>
	</div>
</section>
<section class="section section-tight">
	<div class="wrap shop">
		<aside class="card filters" aria-label="Filter plants">
			<h3>Type</h3>
			<label><input type="checkbox" class="js-type" value="domestic" checked> Domestic (home) <span class="muted">(<?php echo (int) ( $counts['domestic'] ?? 0 ); ?>)</span></label>
			<label><input type="checkbox" class="js-type" value="commercial" checked> Commercial <span class="muted">(<?php echo (int) ( $counts['commercial'] ?? 0 ); ?>)</span></label>
			<h3>Sort by</h3>
			<label class="sr" for="sort">Sort plants</label>
			<select id="sort" class="js-sort"><option value="">Popular</option><option value="low">Price: low to high</option><option value="high">Price: high to low</option></select>
			<div class="filters-help">
				<p class="small"><strong>Not sure which plant?</strong> Book a free water test and we'll advise.</p>
				<a class="btn btn-soft btn-sm" href="<?php echo esc_url( ams_url( 'installation' ) ); ?>#form">Book water test</a>
			</div>
		</aside>
		<div>
			<p class="muted small js-count"><?php echo esc_html( count( $plants ) . ' plants' ); ?></p>
			<div class="grid3 js-grid">
				<?php foreach ( $plants as $p ) { ams_card( $p ); } ?>
			</div>
			<?php if ( ! $plants ) : ?><p class="muted">No plants listed yet.</p><?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
