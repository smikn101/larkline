<?php
/**
 * A listing card. The regular variant fills one column; the feature variant spans two.
 *
 * Every value belongs to the listing post and is marked as its own managed region.
 *
 * @package Larkline_Estates
 * @var array $args { id: int, variant: regular|feature, heading: h2|h3 }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	array(
		'id'      => 0,
		'variant' => 'regular',
		'heading' => 'h3',
		'archive' => false,
		'order'   => 0,
	)
);
if ( ! $args['id'] ) {
	return;
}

$l       = larkline_listing( $args['id'] );
$agent   = $l['agent'] ? larkline_agent( $l['agent'] ) : null;
$feature = 'feature' === $args['variant'];
$tag     = in_array( $args['heading'], array( 'h2', 'h3' ), true ) ? $args['heading'] : 'h3';
$data    = '';

if ( $args['archive'] ) {
	$data = sprintf(
		' data-hood="%s" data-type="%s" data-agent="%s" data-status="%s" data-price="%d" data-order="%d"',
		esc_attr( $l['hood'] ? $l['hood']->slug : '' ),
		esc_attr( $l['type'] ? $l['type']->slug : '' ),
		esc_attr( $agent ? get_post_field( 'post_name', $agent['id'] ) : '' ),
		esc_attr( sanitize_title( $l['status'] ) ),
		$l['price'],
		(int) $args['order']
	);
}
?>
<a class="<?php echo $feature ? 'feature' : 'listing'; ?><?php echo $l['hood'] ? ' ' . esc_attr( larkline_hood_class( $l['hood']->slug ) ) : ''; ?>" href="<?php echo esc_url( $l['url'] ); ?>"<?php echo $data; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
	<div class="<?php echo $feature ? 'feature-photo' : 'photo'; ?>">
		<?php
		larkline_post_region_open( $l['id'], 'featured_image' );
		echo get_the_post_thumbnail( $l['id'], $feature ? 'large' : 'medium_large', array( 'loading' => 'lazy' ) );
		larkline_region_close();

		larkline_post_region_open( $l['id'], 'name:listing_status', '', 'status-badge' );
		?>
			<span class="<?php echo esc_attr( larkline_status_class( $l['status'] ) ); ?>"><?php echo esc_html( $l['status'] ); ?></span>
		<?php larkline_region_close(); ?>
	</div>

	<?php if ( $feature ) : ?>
		<div class="feature-body">
			<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'global.listing.featured_label', array( 'label' => 'Featured home label', 'default' => 'Featured home' ) ); ?></p>
			<?php larkline_post_region_open( $l['id'], 'title' ); ?>
				<<?php echo esc_html( $tag ); ?> class="pcl-title-3 pcl-heading-on-light"><span class="listing-name"><?php echo esc_html( $l['title'] ); ?></span></<?php echo esc_html( $tag ); ?>>
			<?php larkline_region_close(); ?>
			<?php larkline_post_region_open( $l['id'], 'name:listing_cross_streets,name:listing_neighbourhood' ); ?>
				<p class="pcl-body-s pcl-detail-on-light"><?php echo esc_html( $l['cross'] . ( $l['hood'] ? ', ' . $l['hood']->name : '' ) ); ?></p>
			<?php larkline_region_close(); ?>
			<?php if ( has_excerpt( $l['id'] ) ) : ?>
				<?php larkline_post_region_open( $l['id'], 'excerpt' ); ?>
					<p class="pcl-body-m pcl-body-on-light"><?php echo esc_html( get_the_excerpt( $l['id'] ) ); ?></p>
				<?php larkline_region_close(); ?>
			<?php endif; ?>
			<?php larkline_post_region_open( $l['id'], 'name:listing_price' ); ?>
				<p class="pcl-title-5 pcl-heading-on-light pcl-use-heading-font tabular"><?php echo esc_html( larkline_price( $l['price'] ) ); ?></p>
			<?php larkline_region_close(); ?>
			<?php get_template_part( 'template-parts/components/specs', null, array( 'listing' => $l ) ); ?>
			<?php if ( $agent ) : ?>
				<div class="agent-chip">
					<?php larkline_post_region_open( $agent['id'], 'featured_image', '', 'avatar' ); ?>
						<?php echo get_the_post_thumbnail( $agent['id'], 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
					<?php larkline_region_close(); ?>
					<p class="pcl-body-s pcl-body-on-light"><?php larkline_text( 'global.listing.with_label', array( 'label' => 'Word before the agent name', 'default' => 'With' ) ); ?> <?php echo esc_html( $agent['name'] ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<div class="listing-body">
			<div class="meta-row pcl-body-s pcl-detail-on-light">
				<?php larkline_post_region_open( $l['id'], 'name:listing_neighbourhood,name:listing_home_type' ); ?>
					<span><?php echo esc_html( ( $l['hood'] ? $l['hood']->name : '' ) . ( $l['type'] ? ' · ' . $l['type']->name : '' ) ); ?></span>
				<?php larkline_region_close(); ?>
				<?php if ( $agent ) : ?>
					<?php larkline_post_region_open( $l['id'], 'name:listing_agent' ); ?>
						<span><?php echo esc_html( $agent['name'] ); ?></span>
					<?php larkline_region_close(); ?>
				<?php endif; ?>
			</div>
			<?php larkline_post_region_open( $l['id'], 'title' ); ?>
				<<?php echo esc_html( $tag ); ?> class="pcl-title-5 pcl-heading-on-light"><span class="listing-name"><?php echo esc_html( $l['title'] ); ?></span></<?php echo esc_html( $tag ); ?>>
			<?php larkline_region_close(); ?>
			<?php larkline_post_region_open( $l['id'], 'name:listing_price' ); ?>
				<p class="pcl-body-l pcl-heading-on-light pcl-use-heading-font tabular"><?php echo esc_html( larkline_price( $l['price'] ) ); ?></p>
			<?php larkline_region_close(); ?>
			<?php get_template_part( 'template-parts/components/specs', null, array( 'listing' => $l ) ); ?>
		</div>
	<?php endif; ?>
</a>
