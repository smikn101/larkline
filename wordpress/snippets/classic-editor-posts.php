/**
 * Larkline: classic editor for journal posts.
 *
 * Journal posts open in the classic WordPress editor (one writing box with a
 * Visual and a Text tab) instead of the block editor. Pages, listings and
 * agents are not affected. Remove this snippet to go back to the block editor.
 */

add_filter( 'use_block_editor_for_post_type', 'larkline_site_classic_editor_for_posts', 20, 2 );
function larkline_site_classic_editor_for_posts( $use_block_editor, $post_type ) {
	return 'post' === $post_type ? false : $use_block_editor;
}
