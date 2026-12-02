/**
 * Larkline: classic editor everywhere.
 *
 * Every post type (journal posts, pages, listings and agents) opens in the
 * classic WordPress editor (one writing box with a Visual and a Text tab)
 * instead of the block editor. Remove this snippet to go back to the block editor.
 */

add_filter( 'use_block_editor_for_post_type', '__return_false', 20 );
add_filter( 'use_block_editor_for_post', '__return_false', 20 );
