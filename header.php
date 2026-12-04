<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$nav = array(
	''               => 'Home',
	'ro-plants'      => 'RO Plants',
	'filters-parts'  => 'Filters & Parts',
	'installation'   => 'Installation',
	'service-repair' => 'Service & Repair',
	'about'          => 'About',
	'contact'        => 'Contact',
);
$current = is_front_page() ? '' : get_post_field( 'post_name', get_queried_object_id() );
if ( 'product' === $current ) {
	$current = 'ro-plants';
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
	<div class="wrap header-in">
		<a class="brand" href="<?php echo esc_url( ams_url() ); ?>">
			<?php if ( ams_s( 'logo' ) ) : ?>
				<img src="<?php echo esc_url( ams_s( 'logo' ) ); ?>" alt="" class="brand-logo">
			<?php else : ?>
				<span class="brand-mark"><?php echo ams_icon( 'drop' ); // phpcs:ignore ?></span>
			<?php endif; ?>
			<span><?php echo esc_html( ams_name() ); ?></span>
		</a>
		<input type="checkbox" id="navtoggle" class="navtoggle" aria-label="Open menu">
		<label for="navtoggle" class="navbtn" aria-hidden="true"><?php echo ams_icon( 'menu' ); // phpcs:ignore ?></label>
		<nav class="nav" aria-label="Main">
			<?php foreach ( $nav as $slug => $label ) : ?>
				<a href="<?php echo esc_url( ams_url( $slug ) ); ?>" <?php echo $current === $slug ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
			<span class="nav-cta">
				<?php if ( ams_s( 'phone' ) ) : ?><a class="nav-phone" href="<?php echo esc_attr( ams_tel() ); ?>"><?php echo esc_html( ams_s( 'phone' ) ); ?></a><?php endif; ?>
				<a class="btn btn-primary btn-sm" href="<?php echo esc_url( ams_url( 'installation' ) ); ?>#form">Book installation</a>
			</span>
		</nav>
	</div>
</header>
<main id="main">
