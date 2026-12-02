/**
 * Larkline: neighbourhood guide fields.
 *
 * The agent for a neighbourhood guide page (pages using the Neighbourhood guide
 * template). Registers the field, draws the box first in the main column and saves it.
 * Needs "Larkline: listings, agents and neighbourhoods".
 */

add_action( 'init', 'larkline_guide_fields_register', 6 );
function larkline_guide_fields_register() {
	register_post_meta(
		'page',
		'guide_agent',
		array(
			'type'              => 'integer',
			'default'           => 0,
			'single'            => true,
			'sanitize_callback' => 'larkline_guide_fields_agent',
			'auth_callback'     => 'larkline_guide_fields_auth',
			'show_in_rest'      => true,
		)
	);
}

function larkline_guide_fields_agent( $value ) {
	$value = absint( $value );
	return $value && 'agent' === get_post_type( $value ) ? $value : 0;
}

function larkline_guide_fields_auth( $allowed, $meta_key, $post_id ) {
	return current_user_can( 'edit_post', $post_id );
}

function larkline_guide_fields_is_guide( $post ) {
	return $post && 'page-templates/template-neighbourhood.php' === get_page_template_slug( $post );
}

add_action( 'add_meta_boxes', 'larkline_guide_fields_box', 1, 2 );
function larkline_guide_fields_box( $post_type, $post ) {
	if ( 'page' === $post_type && larkline_guide_fields_is_guide( $post ) && post_type_exists( 'agent' ) ) {
		add_meta_box( 'larkline_guide_details', 'Neighbourhood guide', 'larkline_guide_fields_draw', 'page', 'normal', 'high' );
	}
}

add_filter( 'get_user_option_meta-box-order_page', 'larkline_guide_fields_first' );
function larkline_guide_fields_first( $order ) {
	return function_exists( 'larkline_fields_box_first' ) ? larkline_fields_box_first( $order, 'larkline_guide_details' ) : $order;
}

function larkline_guide_fields_draw( $post ) {
	larkline_fields_nonce( 'guide' );
	?>
	<div class="lkf">
		<section class="lkf-section">
			<h3 class="lkf-section-title">The guide</h3>
			<div class="lkf-row" style="--cols:minmax(12rem,18rem)">
				<div class="lkf-field">
					<?php
					larkline_fields_label( 'guide_agent', 'Agent for this neighbourhood', true );
					larkline_fields_select( 'guide_agent', larkline_fields_agents(), get_post_meta( $post->ID, 'guide_agent', true ), 'Choose an agent' );
					larkline_fields_help( 'Their card and contact details show on the guide.' );
					?>
				</div>
			</div>
			<p class="lkf-help">The page slug matches the neighbourhood, so its properties appear on the guide. The featured image is the hero photo and the tile on the homepage. The excerpt is the short line on the tile.</p>
		</section>
	</div>
	<?php
}

add_action( 'save_post_page', 'larkline_guide_fields_save' );
function larkline_guide_fields_save( $post_id ) {
	if ( ! function_exists( 'larkline_fields_can_save' ) || ! larkline_fields_can_save( $post_id, 'guide' ) ) {
		return;
	}
	larkline_fields_save_meta( $post_id, array( 'guide_agent' ) );
}
