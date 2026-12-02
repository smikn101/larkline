/**
 * Larkline: article fields.
 *
 * The Neighbourhoods field on a journal article. The agents for the chosen
 * neighbourhoods are shown under the article. Draws the box first in the main
 * column and saves it. Needs "Larkline: listings, agents and neighbourhoods".
 */

add_action( 'add_meta_boxes', 'larkline_article_fields_box', 1 );
function larkline_article_fields_box() {
	if ( taxonomy_exists( 'neighbourhood' ) ) {
		add_meta_box( 'larkline_post_hoods', 'Article details', 'larkline_article_fields_draw', 'post', 'normal', 'high' );
	}
}

add_filter( 'get_user_option_meta-box-order_post', 'larkline_article_fields_first' );
function larkline_article_fields_first( $order ) {
	return function_exists( 'larkline_fields_box_first' ) ? larkline_fields_box_first( $order, 'larkline_post_hoods' ) : $order;
}

function larkline_article_fields_draw( $post ) {
	larkline_fields_nonce( 'article' );
	?>
	<div class="lkf">
		<section class="lkf-section">
			<h3 class="lkf-section-title">Neighbourhoods</h3>
			<div class="lkf-row" style="--cols:minmax(14rem,22rem)">
				<div class="lkf-field">
					<?php
					larkline_fields_label( 'post_neighbourhoods', 'Neighbourhoods in this article' );
					larkline_fields_picker( 'post_neighbourhoods', 'post_neighbourhoods', larkline_fields_terms( 'neighbourhood' ), larkline_fields_term_ids( 'neighbourhood', $post->ID ), 'Search neighbourhoods' );
					larkline_fields_help( 'The agents for these neighbourhoods are shown under the article.' );
					?>
				</div>
			</div>
		</section>
	</div>
	<?php
}

add_action( 'save_post_post', 'larkline_article_fields_save' );
function larkline_article_fields_save( $post_id ) {
	if ( ! function_exists( 'larkline_fields_can_save' ) || ! larkline_fields_can_save( $post_id, 'article' ) ) {
		return;
	}
	larkline_fields_save_terms( $post_id, 'post_neighbourhoods', 'neighbourhood' );
}
