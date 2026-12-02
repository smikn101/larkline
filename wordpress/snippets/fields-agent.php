/**
 * Larkline: agent fields.
 *
 * The fields on an agent's edit screen: about, contact and neighbourhoods, plus a
 * read-only list of the agent's properties and guides. Registers each field, draws
 * the box first in the main column and saves it.
 * Needs "Larkline: listings, agents and neighbourhoods".
 */

add_action( 'init', 'larkline_agent_fields_register', 6 );
function larkline_agent_fields_register() {
	$fields = array(
		'agent_role'     => 'sanitize_text_field',
		'agent_line'     => 'sanitize_textarea_field',
		'agent_phone'    => 'sanitize_text_field',
		'agent_whatsapp' => 'larkline_agent_fields_digits',
		'agent_email'    => 'sanitize_email',
	);
	foreach ( $fields as $key => $sanitize ) {
		register_post_meta(
			'agent',
			$key,
			array(
				'type'              => 'string',
				'default'           => '',
				'single'            => true,
				'sanitize_callback' => $sanitize,
				'auth_callback'     => 'larkline_fields_auth',
				'show_in_rest'      => true,
			)
		);
	}
}

function larkline_agent_fields_digits( $value ) {
	return preg_replace( '/\D/', '', (string) $value );
}

add_action( 'add_meta_boxes', 'larkline_agent_fields_box', 1 );
function larkline_agent_fields_box() {
	add_meta_box( 'larkline_agent_details', 'Agent details', 'larkline_agent_fields_draw', 'agent', 'normal', 'high' );
}

add_filter( 'get_user_option_meta-box-order_agent', 'larkline_agent_fields_first' );
function larkline_agent_fields_first( $order ) {
	return larkline_fields_box_first( $order, 'larkline_agent_details' );
}

function larkline_agent_fields_draw( $post ) {
	larkline_fields_nonce( 'agent' );
	$m        = function ( $key ) use ( $post ) {
		return get_post_meta( $post->ID, $key, true );
	};
	$text     = function ( $key, $type = 'text', $placeholder = '' ) use ( $m ) {
		printf( '<input type="%1$s" name="%2$s" id="%2$s" value="%3$s" placeholder="%4$s">', esc_attr( $type ), esc_attr( $key ), esc_attr( $m( $key ) ), esc_attr( $placeholder ) );
	};
	$listings = $post->ID ? get_posts( array( 'post_type' => 'listing', 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'posts_per_page' => -1, 'meta_key' => 'listing_agent', 'meta_value' => $post->ID, 'orderby' => 'title', 'order' => 'ASC' ) ) : array(); // phpcs:ignore WordPress.DB.SlowDBQuery
	$guides   = $post->ID ? get_posts( array( 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'posts_per_page' => -1, 'meta_key' => 'guide_agent', 'meta_value' => $post->ID, 'orderby' => 'title', 'order' => 'ASC' ) ) : array(); // phpcs:ignore WordPress.DB.SlowDBQuery
	?>
	<div class="lkf">
		<section class="lkf-section">
			<h3 class="lkf-section-title">About</h3>
			<div class="lkf-row" style="--cols:minmax(12rem,18rem)">
				<div class="lkf-field"><?php larkline_fields_label( 'agent_role', 'Job title', true ); $text( 'agent_role', 'text', 'Senior agent' ); ?></div>
			</div>
			<div class="lkf-row">
				<div class="lkf-field lkf-block">
					<?php larkline_fields_label( 'agent_line', 'Personal line' ); ?>
					<p class="lkf-help">One or two sentences, in their own words. The portrait is the featured image.</p>
					<textarea name="agent_line" id="agent_line" rows="3"><?php echo esc_textarea( $m( 'agent_line' ) ); ?></textarea>
				</div>
			</div>
		</section>

		<section class="lkf-section">
			<h3 class="lkf-section-title">Contact</h3>
			<div class="lkf-row" style="--cols:minmax(9rem,12rem) minmax(9rem,12rem) minmax(14rem,22rem)">
				<div class="lkf-field"><?php larkline_fields_label( 'agent_phone', 'Phone' ); $text( 'agent_phone', 'tel', '604-555-0101' ); ?></div>
				<div class="lkf-field"><?php larkline_fields_label( 'agent_whatsapp', 'WhatsApp' ); $text( 'agent_whatsapp', 'text', '16045550111' ); larkline_fields_help( 'Digits only, with 1 in front' ); ?></div>
				<div class="lkf-field"><?php larkline_fields_label( 'agent_email', 'Email' ); $text( 'agent_email', 'email' ); ?></div>
			</div>
		</section>

		<section class="lkf-section">
			<h3 class="lkf-section-title">Neighbourhoods</h3>
			<div class="lkf-row" style="--cols:minmax(14rem,22rem)">
				<div class="lkf-field">
					<?php
					larkline_fields_label( 'agent_neighbourhoods', 'Neighbourhoods they cover' );
					larkline_fields_picker( 'agent_neighbourhoods', 'agent_neighbourhoods', larkline_fields_terms( 'neighbourhood' ), larkline_fields_term_ids( 'neighbourhood', $post->ID ), 'Search neighbourhoods' );
					larkline_fields_help( 'Their card shows on these guides and on articles about them.' );
					?>
				</div>
			</div>
		</section>

		<section class="lkf-section">
			<h3 class="lkf-section-title">On the website</h3>
			<div class="lkf-row" style="--cols:repeat(auto-fit,minmax(16rem,1fr))">
				<div class="lkf-field">
					<span class="lkf-label">Properties</span>
					<?php larkline_agent_fields_related( $listings, 'No properties yet. Choose this agent on a listing to add one.', 'listing' ); ?>
				</div>
				<div class="lkf-field">
					<span class="lkf-label">Neighbourhood guides</span>
					<?php larkline_agent_fields_related( $guides, 'Not on a guide yet. Choose this agent on a neighbourhood guide page.', 'page' ); ?>
				</div>
			</div>
		</section>
	</div>
	<?php
}

/* A read-only list of related items with edit links. */
function larkline_agent_fields_related( $items, $empty, $type ) {
	if ( ! $items ) {
		printf( '<p class="lkf-empty">%s</p>', esc_html( $empty ) );
		return;
	}
	echo '<ul class="lkf-related">';
	foreach ( $items as $item ) {
		$title = get_the_title( $item ) ? get_the_title( $item ) : '(no title)';
		$link  = current_user_can( 'edit_post', $item->ID ) ? sprintf( '<a href="%s">%s</a>', esc_url( get_edit_post_link( $item->ID ) ), esc_html( $title ) ) : esc_html( $title );
		$meta  = 'listing' === $type ? get_post_meta( $item->ID, 'listing_status', true ) : '';
		if ( 'publish' !== $item->post_status ) {
			$meta = trim( $meta . ' (' . get_post_status_object( $item->post_status )->label . ')' );
		}
		printf( '<li>%s<span class="lkf-picker-meta">%s</span></li>', $link, esc_html( $meta ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- Escaped above.
	}
	echo '</ul>';
}

add_action( 'save_post_agent', 'larkline_agent_fields_save' );
function larkline_agent_fields_save( $post_id ) {
	if ( ! function_exists( 'larkline_fields_can_save' ) || ! larkline_fields_can_save( $post_id, 'agent' ) ) {
		return;
	}
	larkline_fields_save_meta( $post_id, array( 'agent_role', 'agent_line', 'agent_phone', 'agent_whatsapp', 'agent_email' ) );
	larkline_fields_save_terms( $post_id, 'agent_neighbourhoods', 'neighbourhood' );
}
