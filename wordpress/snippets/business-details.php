/**
 * Larkline: business details.
 *
 * One place for the office phone, email and address: Business details, in the
 * admin menu straight after the content types.
 * The theme reads them from the larkline_business option, and these shortcodes put
 * them into pages and the form's thank-you message:
 * [larkline_phone], [larkline_email], [larkline_address]
 */

function larkline_site_business_defaults() {
	return array(
		'phone'    => '604-555-0100',
		'email'    => 'hello@larkline.example',
		'street'   => 'Water Street, Gastown',
		'city'     => 'Vancouver, BC, Canada',
		'postcode' => '',
		'map_url'  => '',
	);
}

function larkline_site_business( $key ) {
	$values = wp_parse_args( (array) get_option( 'larkline_business', array() ), larkline_site_business_defaults() );
	return isset( $values[ $key ] ) ? (string) $values[ $key ] : '';
}

/* The settings and the page. */
add_action( 'admin_init', 'larkline_site_business_register' );
function larkline_site_business_register() {
	register_setting(
		'larkline_business',
		'larkline_business',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'larkline_site_business_sanitize',
			'default'           => larkline_site_business_defaults(),
		)
	);
}

function larkline_site_business_sanitize( $input ) {
	$input = (array) $input;
	return array(
		'phone'    => sanitize_text_field( $input['phone'] ?? '' ),
		'email'    => sanitize_email( $input['email'] ?? '' ),
		'street'   => sanitize_text_field( $input['street'] ?? '' ),
		'city'     => sanitize_text_field( $input['city'] ?? '' ),
		'postcode' => sanitize_text_field( $input['postcode'] ?? '' ),
		'map_url'  => esc_url_raw( $input['map_url'] ?? '' ),
	);
}

add_action( 'admin_menu', 'larkline_site_business_menu' );
function larkline_site_business_menu() {
	add_menu_page( 'Business details', 'Business details', 'manage_options', 'larkline-business', 'larkline_site_business_page', 'dashicons-building', 21 );
}

function larkline_site_business_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$v     = wp_parse_args( (array) get_option( 'larkline_business', array() ), larkline_site_business_defaults() );
	$input = function ( $key, $label, $type = 'text', $placeholder = '', $help = '', $required = false ) use ( $v ) {
		echo '<div class="lkf-field">';
		larkline_site_business_label( 'larkline_business_' . $key, $label, $required );
		printf(
			'<input type="%1$s" name="larkline_business[%2$s]" id="larkline_business_%2$s" value="%3$s" placeholder="%4$s">',
			esc_attr( $type ),
			esc_attr( $key ),
			esc_attr( $v[ $key ] ),
			esc_attr( $placeholder )
		);
		if ( $help ) {
			printf( '<p class="lkf-help">%s</p>', esc_html( $help ) );
		}
		echo '</div>';
	};
	?>
	<div class="wrap">
		<h1>Business details</h1>
		<?php settings_errors(); ?>
		<p>Used across the website: the header, the footer, the Privacy Policy and the valuation form's thank-you message.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'larkline_business' ); ?>
			<div class="lkf lkf-page">
				<section class="lkf-section">
					<h2 class="lkf-section-title">Contact</h2>
					<div class="lkf-row" style="--cols:minmax(10rem,14rem) minmax(16rem,24rem)">
						<?php
						$input( 'phone', 'Office phone', 'tel', '604-555-0100', 'Written the way it should appear', true );
						$input( 'email', 'Email', 'email', 'hello@example.com', '', true );
						?>
					</div>
				</section>
				<section class="lkf-section">
					<h2 class="lkf-section-title">Office address</h2>
					<div class="lkf-row" style="--cols:minmax(14rem,22rem) minmax(14rem,22rem) minmax(7rem,9rem)">
						<?php
						$input( 'street', 'Street', 'text', 'Water Street, Gastown', '', true );
						$input( 'city', 'City, province, country', 'text', 'Vancouver, BC, Canada', '', true );
						$input( 'postcode', 'Postal code', 'text', 'V6B 1A1' );
						?>
					</div>
					<div class="lkf-row" style="--cols:minmax(16rem,46rem)">
						<?php $input( 'map_url', 'Map link', 'url', 'https://maps.google.com/...', 'Optional. When filled in, the address in the footer opens this map.' ); ?>
					</div>
				</section>
				<?php submit_button(); ?>
			</div>
		</form>
	</div>
	<?php
}

/* A label with an optional required mark, the same as on the edit screens. */
function larkline_site_business_label( $for, $text, $required ) {
	printf(
		'<label class="lkf-label" for="%s">%s%s</label>',
		esc_attr( $for ),
		esc_html( $text ),
		$required ? '<span class="lkf-req" aria-hidden="true">*</span><span class="screen-reader-text"> (required)</span>' : ''
	);
}

/* Shortcodes for page content and the form's thank-you message. */
add_shortcode( 'larkline_phone', 'larkline_site_phone_shortcode' );
function larkline_site_phone_shortcode() {
	$phone = larkline_site_business( 'phone' );
	return $phone ? '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>' : '';
}

add_shortcode( 'larkline_email', 'larkline_site_email_shortcode' );
function larkline_site_email_shortcode() {
	$email = larkline_site_business( 'email' );
	return $email ? '<a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a>' : '';
}

add_shortcode( 'larkline_address', 'larkline_site_address_shortcode' );
function larkline_site_address_shortcode() {
	$parts = array_filter( array( larkline_site_business( 'street' ), trim( larkline_site_business( 'city' ) . ' ' . larkline_site_business( 'postcode' ) ) ) );
	return esc_html( implode( ', ', $parts ) );
}
