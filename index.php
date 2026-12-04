<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<section class="page-head">
	<div class="wrap"><h1><?php echo is_singular() ? esc_html( get_the_title() ) : esc_html( wp_get_document_title() ); ?></h1></div>
</section>
<section class="section section-tight">
	<div class="wrap narrow content">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				if ( ! is_singular() ) {
					echo '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
					the_excerpt();
				} else {
					the_content();
				}
			}
		} else {
			echo '<p>Page not found. <a href="' . esc_url( ams_url() ) . '">Go to the home page</a>.</p>';
		}
		?>
	</div>
</section>
<?php
get_footer();
