<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$parts  = ams_products( array( 'filter', 'part' ) );
$counts = array_count_values( wp_list_pluck( $parts, 'web_type' ) );
?>
<section class="page-head">
	<div class="wrap">
		<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ams_url() ); ?>">Home</a> / Filters &amp; Parts</nav>
		<h1>Filters &amp; spare parts</h1>
		<p class="lead-dark">Genuine filters, membranes, pumps and UV lamps — for our plants and most other brands. We can also fit them for you.</p>
	</div>
</section>
<section class="section section-tight">
	<div class="wrap">
		<div class="toolbar">
			<div class="chips" role="group" aria-label="Show">
				<button type="button" class="chip is-on js-chip" data-type="">All (<?php echo count( $parts ); ?>)</button>
				<button type="button" class="chip js-chip" data-type="filter">Filters (<?php echo (int) ( $counts['filter'] ?? 0 ); ?>)</button>
				<button type="button" class="chip js-chip" data-type="part">Spare parts (<?php echo (int) ( $counts['part'] ?? 0 ); ?>)</button>
			</div>
			<label class="sr" for="psearch">Search parts</label>
			<input id="psearch" type="search" class="js-search" placeholder="Search by part or plant brand">
		</div>
		<div class="grid4 js-grid">
			<?php foreach ( $parts as $p ) { ams_card( $p ); } ?>
		</div>
		<?php if ( ! $parts ) : ?><p class="muted">No parts listed yet.</p><?php endif; ?>
		<div class="card note">
			<div><h3>Need a filter change at home?</h3><p class="muted">We bring the right filters and change them in 20–30 minutes.</p></div>
			<a class="btn btn-primary" href="<?php echo esc_url( add_query_arg( 'item', 'Filter change', ams_url( 'service-repair' ) ) ); ?>#form">Book a filter change</a>
		</div>
	</div>
</section>
<?php
get_footer();
