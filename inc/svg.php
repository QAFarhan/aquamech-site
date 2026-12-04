<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ams_icon( $name ) {
	$p = array(
		'drop'    => '<path d="M12 2.5s6.5 7.2 6.5 11.7a6.5 6.5 0 0 1-13 0C5.5 9.7 12 2.5 12 2.5z"/>',
		'home'    => '<path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
		'wrench'  => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.4-.6-.6-2.4z"/>',
		'filter'  => '<rect x="8" y="3" width="8" height="18" rx="2"/><path d="M8 8h8M8 16h8"/>',
		'shield'  => '<path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
		'bell'    => '<path d="M6 16V11a6 6 0 1 1 12 0v5l2 2H4z"/><path d="M10 21h4"/>',
		'truck'   => '<path d="M3 6h11v10H3z"/><path d="M14 10h4l3 3v3h-7"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>',
		'phone'   => '<path d="M5 3h4l2 5-3 2a11 11 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2A17 17 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
		'chat'    => '<path d="M4 4h16v12H8l-4 4z"/>',
		'pin'     => '<path d="M12 21s7-6.3 7-12a7 7 0 0 0-14 0c0 5.7 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>',
		'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'check'   => '<path d="M5 12l4 4 10-10"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'star'    => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/>',
		'flask'   => '<path d="M9 3h6M10 3v6L4 19a1.5 1.5 0 0 0 1.3 2h13.4A1.5 1.5 0 0 0 20 19l-6-10V3"/><path d="M7 15h10"/>',
	);
	return '<svg class="ic" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( $p[ $name ] ?? '' ) . '</svg>';
}

/** Illustration for a product (no photos needed). */
function ams_svg_product( $p ) {
	$t     = is_object( $p ) ? $p->web_type : $p;
	$label = is_object( $p ) ? preg_replace( '/[^0-9]/', '', $p->name ) : '';
	$bg    = '<rect width="320" height="220" fill="url(#g)"/><defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f4f8fd"/><stop offset="1" stop-color="#dde8f6"/></linearGradient><linearGradient id="b" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#1f5fd1"/><stop offset=".5" stop-color="#3f86f0"/><stop offset="1" stop-color="#1a4fb3"/></linearGradient><linearGradient id="w" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#e9eef5"/><stop offset=".5" stop-color="#ffffff"/><stop offset="1" stop-color="#d9e1ec"/></linearGradient></defs><ellipse cx="160" cy="196" rx="110" ry="10" fill="#c9d6e8"/>';
	switch ( $t ) {
		case 'domestic':
			$art = '<rect x="104" y="34" width="112" height="160" rx="10" fill="url(#w)" stroke="#cfd8e4"/><rect x="118" y="52" width="84" height="74" rx="6" fill="#0f1d33"/><path d="M160 66s14 15 14 24a14 14 0 0 1-28 0c0-9 14-24 14-24z" fill="#3f86f0"/><text x="160" y="118" font-family="Arial" font-size="9" fill="#9fb6d8" text-anchor="middle">' . ( $label ? esc_html( $label ) . ' STAGE' : 'RO PLANT' ) . '</text><circle cx="142" cy="146" r="4" fill="#cfd8e4"/><circle cx="160" cy="146" r="4" fill="#cfd8e4"/><circle cx="178" cy="146" r="4" fill="#cfd8e4"/>';
			break;
		case 'commercial':
			$art = '<rect x="70" y="40" width="180" height="150" rx="6" fill="none" stroke="#9aa9bd" stroke-width="5"/>';
			for ( $i = 0; $i < 4; $i++ ) {
				$x    = 90 + $i * 38;
				$art .= '<rect x="' . $x . '" y="56" width="26" height="100" rx="13" fill="url(#b)"/><rect x="' . ( $x + 4 ) . '" y="62" width="5" height="88" rx="2.5" fill="#ffffff" opacity=".35"/>';
			}
			$art .= '<rect x="84" y="164" width="152" height="18" rx="4" fill="url(#w)" stroke="#cfd8e4"/>';
			break;
		case 'filter':
			$art = '<rect x="112" y="40" width="40" height="148" rx="12" fill="url(#w)" stroke="#cfd8e4"/><rect x="118" y="58" width="28" height="112" rx="8" fill="#f1e7d2"/><rect x="164" y="40" width="40" height="148" rx="12" fill="url(#b)"/><rect x="170" y="48" width="6" height="132" rx="3" fill="#fff" opacity=".3"/><rect x="108" y="34" width="48" height="12" rx="4" fill="#cfd8e4"/><rect x="160" y="34" width="48" height="12" rx="4" fill="#1a4fb3"/>';
			break;
		default:
			$art = '<rect x="60" y="92" width="200" height="40" rx="20" fill="url(#b)"/><rect x="70" y="98" width="180" height="6" rx="3" fill="#fff" opacity=".3"/><rect x="46" y="98" width="20" height="28" rx="4" fill="#cfd8e4"/><rect x="254" y="98" width="20" height="28" rx="4" fill="#cfd8e4"/><rect x="132" y="88" width="56" height="48" rx="3" fill="#ffffff" opacity=".9"/><text x="160" y="116" font-family="Arial" font-size="9" fill="#1a4fb3" text-anchor="middle">PART</text>';
	}
	return '<svg viewBox="0 0 320 220" role="img" aria-label="' . esc_attr( is_object( $p ) ? $p->name : 'Product' ) . '">' . $bg . $art . '</svg>';
}
