<?php
/**
 * A journal article card.
 *
 * @package Larkline_Estates
 * @var array $args { id: int, heading: h2|h3, variant: card|feature }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args( $args, array( 'id' => 0, 'heading' => 'h3', 'variant' => 'card' ) );
if ( ! $args['id'] ) {
	return;
}
$id      = (int) $args['id'];
$tag     = in_array( $args['heading'], array( 'h2', 'h3' ), true ) ? $args['heading'] : 'h3';
$feature = 'feature' === $args['variant'];
$cats    = get_the_category( $id );
?>
<a class="<?php echo $feature ? 'article-feature' : 'article-card'; ?>" href="<?php echo esc_url( get_permalink( $id ) ); ?>">
	<div class="photo">
		<?php larkline_post_region_open( $id, 'featured_image' ); ?>
			<?php echo get_the_post_thumbnail( $id, 'large', array( 'loading' => 'lazy' ) ); ?>
		<?php larkline_region_close(); ?>
	</div>
	<div class="article-body">
		<?php if ( $cats ) : ?>
			<?php larkline_region_open( 'wordpress', (string) get_edit_post_link( $id, 'raw' ), 'name:post_category[]' ); ?>
				<p class="<?php echo $feature ? 'pcl-sub-title pcl-subtitle-on-light' : 'pcl-body-s pcl-detail-on-light'; ?>"><?php echo esc_html( $cats[0]->name ); ?></p>
			<?php larkline_region_close(); ?>
		<?php endif; ?>
		<?php larkline_post_region_open( $id, 'title' ); ?>
			<<?php echo esc_html( $tag ); ?> class="<?php echo $feature ? 'pcl-title-2' : 'pcl-title-4'; ?> pcl-heading-on-light"><span class="listing-name"><?php echo esc_html( get_the_title( $id ) ); ?></span></<?php echo esc_html( $tag ); ?>>
		<?php larkline_region_close(); ?>
		<?php if ( has_excerpt( $id ) ) : ?>
			<?php larkline_post_region_open( $id, 'excerpt' ); ?>
				<p class="<?php echo $feature ? 'pcl-body-l' : 'pcl-body-m'; ?> pcl-body-on-light"><?php echo esc_html( get_the_excerpt( $id ) ); ?></p>
			<?php larkline_region_close(); ?>
		<?php endif; ?>
		<?php if ( $feature ) : ?>
			<span class="pcl-text-link pcl-link-on-light arrow"><?php larkline_text( 'global.journal.read_more', array( 'label' => 'Read the article link', 'default' => 'Read the article' ) ); ?></span>
		<?php endif; ?>
	</div>
</a>
