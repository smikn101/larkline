/**
 * Larkline: business details.
 *
 * One place for the office phone, email and address: Settings > Business details.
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
	add_options_page( 'Business details', 'Business details', 'manage_options', 'larkline-business', 'larkline_site_business_page' );
}

function larkline_site_business_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$v     = wp_parse_args( (array) get_option( 'larkline_business', array() ), larkline_site_business_defaults() );
	$input = function ( $key, $type = 'text', $placeholder = '' ) use ( $v ) {
		printf(
			'<input type="%1$s" name="larkline_business[%2$s]" id="larkline_business_%2$s" value="%3$s" placeholder="%4$s">',
			esc_attr( $type ),
			esc_attr( $key ),
			esc_attr( $v[ $key ] ),
			esc_attr( $placeholder )
		);
	};
	?>
	<div class="wrap">
		<h1>Business details</h1>
		<p>Used across the website: the header, the footer, the Privacy Policy and the valuation form's thank-you message.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'larkline_business' ); ?>
			<div class="lk-fields lk-business">
				<fieldset class="lk-group">
					<legend>Contact</legend>
					<div class="lk-row" style="--cols:minmax(10rem,14rem) minmax(16rem,24rem)">
						<div class="lk-field"><label for="larkline_business_phone">Office phone</label><?php $input( 'phone', 'tel', '604-555-0100' ); ?><span class="lk-hint">Written the way it should appear</span></div>
						<div class="lk-field"><label for="larkline_business_email">Email</label><?php $input( 'email', 'email', 'hello@example.com' ); ?></div>
					</div>
				</fieldset>
				<fieldset class="lk-group">
					<legend>Office address</legend>
					<div class="lk-row" style="--cols:minmax(14rem,22rem) minmax(14rem,22rem) minmax(7rem,9rem)">
						<div class="lk-field"><label for="larkline_business_street">Street</label><?php $input( 'street', 'text', 'Water Street, Gastown' ); ?></div>
						<div class="lk-field"><label for="larkline_business_city">City, province, country</label><?php $input( 'city', 'text', 'Vancouver, BC, Canada' ); ?></div>
						<div class="lk-field"><label for="larkline_business_postcode">Postal code</label><?php $input( 'postcode', 'text', 'V6B 1A1' ); ?></div>
					</div>
					<div class="lk-row" style="--cols:minmax(16rem,46rem)">
						<div class="lk-field"><label for="larkline_business_map_url">Map link</label><?php $input( 'map_url', 'url', 'https://maps.google.com/...' ); ?><span class="lk-hint">Optional. When filled in, the address in the footer opens this map.</span></div>
					</div>
				</fieldset>
			</div>
			<?php submit_button(); ?>
		</form>
	</div>
	<style>
	.lk-business{max-width:62rem;margin-top:16px;padding:20px;background:#fff;border:1px solid #c3c4c7}
	.lk-fields{container-type:inline-size;display:flex;flex-direction:column;gap:16px}
	.lk-group{margin:0;padding:0;border:0;min-width:0}
	.lk-group legend{float:left;width:100%;padding:0 0 8px;font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#646970}
	.lk-group > legend + *{clear:both}
	.lk-group + .lk-group{padding-top:14px;border-top:1px solid #f0f0f1}
	.lk-row{display:grid;grid-template-columns:var(--cols,1fr);gap:12px 20px;align-items:start}
	.lk-row + .lk-row{margin-top:12px}
	.lk-field{display:flex;flex-direction:column;gap:4px;min-width:0}
	.lk-field label{font-weight:600}
	.lk-field input{width:100%;max-width:none;margin:0}
	.lk-hint{font-size:12px;color:#646970}
	@container (max-width:36rem){.lk-row{grid-template-columns:minmax(0,1fr)}}
	</style>
	<?php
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
