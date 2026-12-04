<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore
$p  = ( $id && ams_plugin() ) ? amro_web_product( $id ) : null;
if ( ! $p ) {
	wp_safe_redirect( ams_url( 'ro-plants' ) );
	exit;
}
add_filter(
	'document_title_parts',
	function ( $t ) use ( $p ) {
		$t['title'] = $p->name;
		return $t;
	}
);
get_header();
$specs   = function_exists( 'amro_spec_lines' ) ? amro_spec_lines( $p->specs ) : array();
$stages  = array();
foreach ( $specs as $s ) {
	if ( 'stages' === strtolower( $s[0] ) && preg_match( '/\((.+)\)/', $s[1], $m ) ) {
		$stages = array_map( 'trim', explode( ',', $m[1] ) );
	}
}
$related   = ams_products( array( 'filter', 'part' ), 3 );
$is_plant  = in_array( $p->web_type, array( 'domestic', 'commercial' ), true );
$on_quote  = (float) $p->sale_price <= 0;
?>
<section class="section section-tight">
	<div class="wrap">
		<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( ams_url() ); ?>">Home</a> / <a href="<?php echo esc_url( ams_url( $is_plant ? 'ro-plants' : 'filters-parts' ) ); ?>"><?php echo $is_plant ? 'RO Plants' : 'Filters &amp; Parts'; ?></a> / <?php echo esc_html( $p->name ); ?></nav>
		<div class="pdp">
			<div class="card pdp-img"><?php echo ams_svg_product( $p ); // phpcs:ignore ?></div>
			<div class="pdp-info">
				<div class="tags"><span class="tag"><?php echo esc_html( ams_type_label( $p->web_type ) ); ?></span><?php if ( ! $p->is_service && (int) $p->stock > 0 ) : ?><span class="tag tag-green">In stock</span><?php endif; ?></div>
				<h1><?php echo esc_html( $p->name ); ?></h1>
				<?php if ( $p->description ) : ?><p class="lead-dark"><?php echo esc_html( $p->description ); ?></p><?php endif; ?>
				<p class="price"><?php echo esc_html( $on_quote ? ( 'commercial' === $p->web_type ? 'On quote' : 'Ask for price' ) : ams_price( $p->sale_price ) ); ?>
					<?php if ( $is_plant && ams_s( 'install_home' ) && 'domestic' === $p->web_type ) : ?><span class="muted small"> + installation <?php echo esc_html( ams_amount( 'install_home' ) ); ?></span><?php endif; ?></p>
				<ul class="checks">
					<li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Free water test before installation</li>
					<li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> <?php echo esc_html( ams_warranty() ); ?> on the plant</li>
					<li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Filter-change reminders</li>
					<li><?php echo ams_icon( 'check' ); // phpcs:ignore ?> Genuine spare parts always in stock</li>
				</ul>
				<div class="btns">
					<a class="btn btn-primary" href="<?php echo esc_url( add_query_arg( 'item', $p->name, ams_url( 'installation' ) ) ); ?>#form"><?php echo 'commercial' === $p->web_type ? 'Request site survey' : 'Book installation'; ?></a>
					<a class="btn btn-outline" href="<?php echo esc_url( ams_wa( 'Hi, I want to ask about: ' . $p->name ) ); ?>" target="_blank" rel="noopener"><?php echo ams_icon( 'chat' ); // phpcs:ignore ?> Ask on WhatsApp</a>
				</div>
				<div class="minis">
					<div class="card mini"><?php echo ams_icon( 'shield' ); // phpcs:ignore ?> <?php echo esc_html( ams_warranty() ); ?></div>
					<div class="card mini"><?php echo ams_icon( 'truck' ); // phpcs:ignore ?> Home installation</div>
					<div class="card mini"><?php echo ams_icon( 'bell' ); // phpcs:ignore ?> Service reminders</div>
				</div>
			</div>
		</div>

		<?php if ( $specs || $stages ) : ?>
		<div class="grid2 pdp-more">
			<?php if ( $specs ) : ?>
			<div class="card">
				<h2>Specifications</h2>
				<table class="specs">
					<?php foreach ( $specs as $s ) : ?><tr><th><?php echo esc_html( $s[0] ); ?></th><td><?php echo esc_html( $s[1] ); ?></td></tr><?php endforeach; ?>
				</table>
			</div>
			<?php endif; ?>
			<?php if ( $stages ) : ?>
			<div class="card">
				<h2><?php echo count( $stages ); ?> stages of purification</h2>
				<ol class="stages">
					<?php foreach ( $stages as $i => $st ) : ?><li><span><?php echo (int) $i + 1; ?></span><?php echo esc_html( $st ); ?></li><?php endforeach; ?>
				</ol>
			</div>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<?php if ( $related ) : ?>
			<h2 class="mt">You may also need</h2>
			<div class="grid3"><?php foreach ( $related as $r ) { ams_card( $r ); } ?></div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
