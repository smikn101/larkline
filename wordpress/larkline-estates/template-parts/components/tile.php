<?php
/**
 * A neighbourhood tile. A guide page brings its own title, short text and photo;
 * a neighbourhood without a guide shows its name and links to its homes.
 *
 * @package Larkline_Estates
 * @var array $args { page_id: int, term: WP_Term|null, show_agent: bool }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	array(
		'page_id'    => 0,
		'term'       => null,
		'show_agent' => true,
		'heading'    => 'h3',
	)
);
$tag = in_array( $args['heading'], array( 'h2', 'h3' ), true ) ? $args['heading'] : 'h3';

if ( $args['page_id'] ) :
	$page_id  = (int) $args['page_id'];
	$agent_id = larkline_guide_agent( $page_id );
	?>
	<?php $slug = get_post_field( 'post_name', $page_id ); ?>
	<a class="tile <?php echo esc_attr( larkline_hood_class( $slug ) ); ?>" href="<?php echo esc_url( get_permalink( $page_id ) ); ?>">
		<?php larkline_post_region_open( $page_id, 'featured_image', '', 'tile-media' ); ?>
			<?php echo get_the_post_thumbnail( $page_id, 'medium_large', array( 'loading' => 'lazy', 'draggable' => 'false', 'alt' => '' ) ); ?>
		<?php larkline_region_close(); ?>
		<p class="tile-coords coords"><?php larkline_text( 'global.coords.' . $slug, array( 'label' => 'Coordinates of ' . get_the_title( $page_id ), 'default' => larkline_hood_coords( $slug ) ) ); ?></p>
		<?php larkline_post_region_open( $page_id, 'title' ); ?>
			<<?php echo esc_html( $tag ); ?> class="pcl-title-4 pcl-heading-on-dark"><?php echo esc_html( get_the_title( $page_id ) ); ?></<?php echo esc_html( $tag ); ?>>
		<?php larkline_region_close(); ?>
		<?php if ( has_excerpt( $page_id ) ) : ?>
			<?php larkline_post_region_open( $page_id, 'excerpt' ); ?>
				<p class="pcl-body-s pcl-body-on-dark"><?php echo esc_html( get_the_excerpt( $page_id ) ); ?></p>
			<?php larkline_region_close(); ?>
		<?php endif; ?>
		<?php if ( $args['show_agent'] && $agent_id ) : ?>
			<p class="agent-line pcl-body-s pcl-detail-on-dark"><?php echo esc_html( get_the_title( $agent_id ) ); ?> <?php larkline_text( 'global.tile.agent_suffix', array( 'label' => 'Words after the agent name on a tile', 'default' => 'knows these streets' ) ); ?></p>
		<?php endif; ?>
	</a>
	<?php
elseif ( $args['term'] instanceof WP_Term ) :
	$term = $args['term'];
	?>
	<a class="tile <?php echo esc_attr( larkline_hood_class( $term->slug ) ); ?>" href="<?php echo esc_url( larkline_hood_url( $term ) ); ?>">
		<?php larkline_region_open( 'wordpress', admin_url( 'edit-tags.php?taxonomy=neighbourhood&post_type=listing' ), 'name:name' ); ?>
			<<?php echo esc_html( $tag ); ?> class="pcl-title-4 pcl-heading-on-dark"><?php echo esc_html( $term->name ); ?></<?php echo esc_html( $tag ); ?>>
		<?php larkline_region_close(); ?>
		<p class="pcl-body-s pcl-body-on-dark"><?php larkline_text( 'global.tile.see_homes', array( 'label' => 'Tile link for neighbourhoods without a guide', 'default' => 'See properties here' ) ); ?></p>
	</a>
	<?php
endif;
