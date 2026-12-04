<?php
/**
 * AQUA MECH Site – theme for the RO shop website.
 * Products, prices and contact details come from the AQUA MECH RO Plant Manager plugin.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AMS_VERSION', '1.0.0' );

require get_template_directory() . '/inc/svg.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'ams-style', get_stylesheet_uri(), array(), AMS_VERSION );
		wp_enqueue_script( 'ams-site', get_template_directory_uri() . '/assets/site.js', array(), AMS_VERSION, true );
	}
);

/* ---------- Small helpers (safe if the plugin is switched off) ---------- */

function ams_plugin() {
	return function_exists( 'amro_settings' );
}
function ams_s( $key ) {
	if ( ! ams_plugin() ) {
		return 'shop_name' === $key ? get_bloginfo( 'name' ) : '';
	}
	$s = amro_settings();
	return isset( $s[ $key ] ) ? (string) $s[ $key ] : '';
}
function ams_name() {
	$n = ams_s( 'shop_name' );
	return $n ? $n : get_bloginfo( 'name' );
}
function ams_url( $slug = '' ) {
	return $slug ? home_url( '/' . $slug . '/' ) : home_url( '/' );
}
function ams_price( $p ) {
	return ( (float) $p > 0 && ams_plugin() ) ? amro_money( $p ) : 'Ask for price';
}
/** A setting that holds an amount: shown as money when numeric. */
function ams_amount( $key, $fallback = 'Ask us' ) {
	$v = trim( ams_s( $key ) );
	if ( '' === $v ) {
		return $fallback;
	}
	$n = str_replace( array( ',', ' ' ), '', $v );
	return is_numeric( $n ) && ams_plugin() ? amro_money( $n ) : $v;
}
function ams_tel() {
	return 'tel:' . preg_replace( '/[^\d+]/', '', ams_s( 'phone' ) );
}
function ams_wa( $text = '' ) {
	$n = preg_replace( '/\D/', '', ams_s( 'whatsapp' ) ? ams_s( 'whatsapp' ) : ams_s( 'phone' ) );
	if ( ! $n ) {
		return ams_url( 'contact' );
	}
	if ( 0 === strpos( $n, '0' ) ) {
		$n = '92' . substr( $n, 1 );
	}
	return 'https://wa.me/' . $n . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}
function ams_products( $types, $limit = 0 ) {
	return ams_plugin() ? amro_web_products( $types, $limit ) : array();
}
function ams_product_url( $p ) {
	return add_query_arg( 'id', (int) $p->id, ams_url( 'product' ) );
}
function ams_type_label( $t ) {
	$l = array( 'domestic' => 'Domestic', 'commercial' => 'Commercial', 'filter' => 'Filter', 'part' => 'Spare part' );
	return $l[ $t ] ?? '';
}
function ams_warranty() {
	$y = ams_s( 'warranty_years' );
	return $y ? $y . '-year warranty' : 'Warranty included';
}

/** Card markup for one product. */
function ams_card( $p, $cta = 'details' ) {
	$is_plant = in_array( $p->web_type, array( 'domestic', 'commercial' ), true );
	$url      = $is_plant ? ams_product_url( $p ) : ams_wa( 'Hi, I want to ask about: ' . $p->name );
	$label    = $is_plant ? ( 'commercial' === $p->web_type && (float) $p->sale_price <= 0 ? 'Get quote' : 'View details' ) : 'Enquire';
	$target   = $is_plant ? '' : ' target="_blank" rel="noopener"';
	?>
	<article class="card product" data-type="<?php echo esc_attr( $p->web_type ); ?>" data-price="<?php echo esc_attr( (float) $p->sale_price ); ?>" data-name="<?php echo esc_attr( strtolower( $p->name . ' ' . $p->code ) ); ?>">
		<a class="product-img" href="<?php echo esc_url( $url ); ?>"<?php echo $target; // phpcs:ignore ?> tabindex="-1" aria-hidden="true"><?php echo ams_svg_product( $p ); // phpcs:ignore ?></a>
		<div class="product-body">
			<span class="eyebrow"><?php echo esc_html( ams_type_label( $p->web_type ) ); ?></span>
			<h3><a href="<?php echo esc_url( $url ); ?>"<?php echo $target; // phpcs:ignore ?>><?php echo esc_html( $p->name ); ?></a></h3>
			<?php if ( $p->description ) : ?><p class="muted small"><?php echo esc_html( wp_trim_words( $p->description, 14 ) ); ?></p><?php endif; ?>
			<div class="product-foot">
				<strong><?php echo esc_html( 'commercial' === $p->web_type && (float) $p->sale_price <= 0 ? 'On quote' : ams_price( $p->sale_price ) ); ?></strong>
				<a class="btn btn-soft btn-sm" href="<?php echo esc_url( $url ); ?>"<?php echo $target; // phpcs:ignore ?>><?php echo esc_html( $label ); ?></a>
			</div>
		</div>
	</article>
	<?php
}

/** Enquiry form. $type: booking | service | callback | contact. */
function ams_form( $type, $args = array() ) {
	$args = wp_parse_args( $args, array( 'title' => '', 'intro' => '', 'item' => '', 'dark' => false ) );
	$sent = isset( $_GET['sent'] ); // phpcs:ignore
	$err  = isset( $_GET['err'] ) ? sanitize_key( $_GET['err'] ) : ''; // phpcs:ignore
	$id   = 'f-' . $type;
	?>
	<form class="card form" id="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php if ( $args['title'] ) : ?><h3><?php echo esc_html( $args['title'] ); ?></h3><?php endif; ?>
		<?php if ( $args['intro'] ) : ?><p class="muted small"><?php echo esc_html( $args['intro'] ); ?></p><?php endif; ?>
		<?php if ( $sent ) : ?>
			<div class="alert ok" role="status">Thank you! We have your request and will call you soon.</div>
		<?php elseif ( 'missing' === $err ) : ?>
			<div class="alert err" role="alert">Please enter your name and a valid phone number.</div>
		<?php elseif ( 'expired' === $err ) : ?>
			<div class="alert err" role="alert">The form expired. Please try again.</div>
		<?php endif; ?>
		<input type="hidden" name="action" value="amro_enquiry">
		<input type="hidden" name="type" value="<?php echo esc_attr( $type ); ?>">
		<?php wp_nonce_field( 'amro_enquiry', 'amro_nonce' ); ?>
		<div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
		<label for="<?php echo esc_attr( $id ); ?>-name">Your name</label>
		<input id="<?php echo esc_attr( $id ); ?>-name" name="name" required placeholder="e.g. Ali Raza" autocomplete="name">
		<label for="<?php echo esc_attr( $id ); ?>-phone">Phone number</label>
		<input id="<?php echo esc_attr( $id ); ?>-phone" name="phone" type="tel" required placeholder="03XX XXXXXXX" autocomplete="tel">
		<?php if ( 'contact' !== $type ) : ?>
			<label for="<?php echo esc_attr( $id ); ?>-addr">Address / area</label>
			<input id="<?php echo esc_attr( $id ); ?>-addr" name="address" placeholder="House, street, area" autocomplete="street-address">
		<?php endif; ?>

		<?php
		if ( 'booking' === $type ) :
			$plants = ams_products( array( 'domestic', 'commercial' ) );
			?>
			<label for="<?php echo esc_attr( $id ); ?>-item">Plant</label>
			<select id="<?php echo esc_attr( $id ); ?>-item" name="item">
				<?php foreach ( $plants as $p ) : ?><option <?php selected( $args['item'], $p->name ); ?>><?php echo esc_html( $p->name ); ?></option><?php endforeach; ?>
				<option>I already have a plant (re-installation)</option>
				<option <?php selected( '' === $args['item'] && ! $plants ); ?>>Not sure – advise me after the water test</option>
			</select>
			<div class="row2">
				<div><label for="<?php echo esc_attr( $id ); ?>-date">Preferred date</label><input id="<?php echo esc_attr( $id ); ?>-date" type="date" name="pref_date" min="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>"></div>
				<div><label for="<?php echo esc_attr( $id ); ?>-time">Preferred time</label>
					<select id="<?php echo esc_attr( $id ); ?>-time" name="pref_time"><option>Morning (9–12)</option><option>Afternoon (12–4)</option><option>Evening (4–8)</option></select></div>
			</div>
		<?php elseif ( 'service' === $type ) : ?>
			<label for="<?php echo esc_attr( $id ); ?>-item">Problem</label>
			<select id="<?php echo esc_attr( $id ); ?>-item" name="item">
				<?php foreach ( array( 'Filter change', 'Slow water flow', 'Leakage', 'Bad taste / smell', 'Plant not stopping', 'No water', 'Yearly care plan', 'Warranty claim', 'Other' ) as $o ) : ?>
					<option <?php selected( $args['item'], $o ); ?>><?php echo esc_html( $o ); ?></option>
				<?php endforeach; ?>
			</select>
			<label for="<?php echo esc_attr( $id ); ?>-msg">Details (optional)</label>
			<textarea id="<?php echo esc_attr( $id ); ?>-msg" name="message" rows="3" placeholder="Plant brand, what's happening…"></textarea>
		<?php elseif ( 'callback' === $type ) : ?>
			<label for="<?php echo esc_attr( $id ); ?>-item">What do you need?</label>
			<select id="<?php echo esc_attr( $id ); ?>-item" name="item">
				<option>New RO plant – home</option><option>New RO plant – commercial</option><option>Filter change / service</option><option>Repair</option><option>Something else</option>
			</select>
		<?php else : ?>
			<label for="<?php echo esc_attr( $id ); ?>-item">About</label>
			<select id="<?php echo esc_attr( $id ); ?>-item" name="item">
				<?php foreach ( array( 'Buying an RO plant', 'Filters & spare parts', 'Installation', 'Service & repair', 'Warranty', 'Something else' ) as $o ) : ?>
					<option <?php selected( $args['item'], $o ); ?>><?php echo esc_html( $o ); ?></option>
				<?php endforeach; ?>
			</select>
			<label for="<?php echo esc_attr( $id ); ?>-msg">Message</label>
			<textarea id="<?php echo esc_attr( $id ); ?>-msg" name="message" rows="4"></textarea>
		<?php endif; ?>

		<button class="btn btn-primary btn-block" type="submit"><?php echo esc_html( array( 'booking' => 'Request booking', 'service' => 'Request service', 'callback' => 'Request a call back', 'contact' => 'Send message' )[ $type ] ?? 'Send' ); ?></button>
		<p class="muted small center">We'll call you back to confirm.</p>
	</form>
	<?php
}

/* ---------- First-time setup when the theme is switched on ---------- */

add_action( 'after_switch_theme', 'ams_setup_site' );

function ams_setup_site() {
	$pages = array(
		'home'           => 'Home',
		'ro-plants'      => 'RO Plants',
		'filters-parts'  => 'Filters & Parts',
		'product'        => 'Product',
		'installation'   => 'Installation',
		'service-repair' => 'Service & Repair',
		'about'          => 'About',
		'contact'        => 'Contact',
	);
	$ids = array();
	foreach ( $pages as $slug => $title ) {
		$existing = get_page_by_path( $slug );
		$ids[ $slug ] = $existing ? $existing->ID : wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_name'   => $slug,
				'post_title'  => $title,
			)
		);
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );

	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	if ( ! function_exists( 'save_mod_rewrite_rules' ) ) {
		require_once ABSPATH . 'wp-admin/includes/misc.php';
	}
	flush_rewrite_rules( true );

	ams_seed_products();
}

/** Add the design's catalogue to an empty product list (prices left for the shop to fill in). */
function ams_seed_products() {
	global $wpdb;
	if ( ! ams_plugin() ) {
		return;
	}
	$t = amro_t( 'products' );
	if ( (int) $wpdb->get_var( "SELECT COUNT(*) FROM $t" ) > 0 ) { // phpcs:ignore
		return;
	}
	$items = array(
		array( 'RO-05', '5-Stage Home RO Plant', 'RO Plants', 'domestic', 'Under-sink RO plant for everyday drinking water.', "Stages: 5 (Sediment, Pre-carbon, Carbon block, RO membrane, Post-carbon)\nMounting: Under-sink\nPower: 220V" ),
		array( 'RO-06', '6-Stage RO + UV', 'RO Plants', 'domestic', 'RO plant with a UV sterilizer that kills bacteria and viruses.', "Stages: 6 (Sediment, Pre-carbon, Carbon block, RO membrane, Post-carbon, UV)\nMounting: Under-sink\nPower: 220V" ),
		array( 'RO-07', '7-Stage RO + Mineral', 'RO Plants', 'domestic', 'Wall-mounted RO plant with mineral cartridge and UV lamp — clean, great-tasting water for a family of 4–6.', "Stages: 7 (Sediment, Pre-carbon, Carbon block, RO membrane, Post-carbon, Mineral, UV)\nMounting: Wall-mounted\nPower: 220V" ),
		array( 'RO-C250', 'Commercial RO 250 LPH', 'RO Plants', 'commercial', 'For offices, schools and shops.', "Output: 250 litres per hour\nUse: Offices, schools, shops" ),
		array( 'FL-SED', 'Sediment Filter 10"', 'Filters', 'filter', 'Change every 3–6 months.', '' ),
		array( 'FL-CB', 'Carbon Block Filter', 'Filters', 'filter', 'Change every 6 months.', '' ),
		array( 'FL-PC', 'Post-carbon Filter', 'Filters', 'filter', 'Change every 6–12 months.', '' ),
		array( 'FL-SET', 'Yearly Filter Set', 'Filters', 'filter', 'All 3 filters together.', '' ),
		array( 'SP-M75', 'RO Membrane 75 GPD', 'Spare Parts', 'part', 'Change every 2–3 years.', '' ),
		array( 'SP-BP24', 'Booster Pump 24V', 'Spare Parts', 'part', 'For low water pressure.', '' ),
		array( 'SP-MIN', 'Mineral Cartridge', 'Spare Parts', 'part', 'Adds healthy minerals.', '' ),
		array( 'SP-UV11', 'UV Lamp 11W', 'Spare Parts', 'part', 'Change every year.', '' ),
	);
	foreach ( $items as $i ) {
		$wpdb->insert(
			$t,
			array(
				'code'        => $i[0],
				'name'        => $i[1],
				'category'    => $i[2],
				'web_type'    => $i[3],
				'description' => $i[4],
				'specs'       => $i[5],
				'min_stock'   => 'filter' === $i[3] ? 10 : 2,
				'created_at'  => current_time( 'mysql' ),
			)
		);
	}
	$wpdb->insert( $t, array( 'code' => 'SV-INST', 'name' => 'Installation Charges', 'category' => 'Services', 'is_service' => 1, 'web_type' => 'service', 'created_at' => current_time( 'mysql' ) ) );
	$wpdb->insert( $t, array( 'code' => 'SV-VISIT', 'name' => 'Service Visit', 'category' => 'Services', 'is_service' => 1, 'web_type' => 'service', 'created_at' => current_time( 'mysql' ) ) );
}
