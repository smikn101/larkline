<?php
/**
 * The sub-page hero: the title and intro on the band's own colour, the photo beside them.
 *
 * Pages pass their own Pencilino field IDs. Posts and guides pass a post ID and
 * the hero shows that post's own title, excerpt and featured image instead.
 *
 * @package Larkline_Estates
 * @var array $args See defaults.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	array(
		'prefix'    => '',      // Pencilino field ID prefix, such as homes.hero.
		'scope'     => '',      // 'page' for templates shared by several pages.
		'defaults'  => array(), // caption, subtitle, title, intro, image.
		'post_id'   => 0,       // Use this post's title, excerpt and featured image.
		'subtitle'  => '',      // Plain subtitle for post heroes (already escaped by the caller).
		'subtitle_id' => '',    // Or a Pencilino field for the subtitle of a post hero.
		'before'    => '',      // Extra markup at the top of the panel.
		'position'  => '50% 55%',
		'band'      => 'pcl-bg-harbour has-grid', // Colour and pattern of the band behind the hero.
		'coords_id' => '',      // Pencilino field for a coordinates label under the subtitle.
		'coords'    => '',      // Its first value.
		'after'     => '',      // Extra markup after the intro, such as buttons.
	)
);
$d     = wp_parse_args( $args['defaults'], array( 'caption' => '', 'subtitle' => '', 'title' => '', 'accent' => '', 'intro' => '', 'image' => 0 ) );
$scope = $args['scope'] ? array( 'scope' => $args['scope'] ) : array();
$p     = $args['prefix'];
?>
<section class="page-hero-band sub-hero-band <?php echo esc_attr( $args['band'] ); ?> pcl-boxed-l">
	<div class="sub-hero">
		<div class="sub-hero-text">
			<?php echo $args['before']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by the calling template from escaped parts. ?>
			<?php if ( $args['post_id'] ) : ?>
				<?php if ( $args['subtitle_id'] ) : ?>
					<p class="pcl-sub-title sub-hero-sub label-row">
						<span><?php larkline_text( $args['subtitle_id'], array_merge( $scope, array( 'label' => 'Hero label', 'default' => $d['subtitle'] ) ) ); ?></span>
						<?php if ( $args['coords_id'] ) : ?>
							<span class="coords sub-hero-detail"><?php larkline_text( $args['coords_id'], array( 'label' => 'Coordinates', 'default' => $args['coords'] ) ); ?></span>
						<?php endif; ?>
					</p>
				<?php elseif ( $args['subtitle'] ) : ?>
					<p class="pcl-sub-title sub-hero-sub"><?php echo $args['subtitle']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the caller. ?></p>
				<?php endif; ?>
				<?php larkline_post_region_open( $args['post_id'], 'title' ); ?>
					<h1 class="display-title pcl-title-1 sub-hero-title reveal-words"><?php echo esc_html( get_the_title( $args['post_id'] ) ); ?></h1>
				<?php larkline_region_close(); ?>
				<?php if ( has_excerpt( $args['post_id'] ) ) : ?>
					<?php larkline_post_region_open( $args['post_id'], 'excerpt' ); ?>
						<p class="pcl-body-l sub-hero-body"><?php echo esc_html( get_the_excerpt( $args['post_id'] ) ); ?></p>
					<?php larkline_region_close(); ?>
				<?php endif; ?>
			<?php else : ?>
				<p class="pcl-sub-title sub-hero-sub"><?php larkline_text( $p . 'subtitle', array_merge( $scope, array( 'label' => 'Hero label', 'default' => $d['subtitle'] ) ) ); ?></p>
				<h1 class="display-title pcl-title-1 sub-hero-title reveal-words"><?php larkline_text( $p . 'title', array_merge( $scope, array( 'label' => 'Hero heading', 'default' => $d['title'], 'max_length' => 90 ) ) ); ?></h1>
				<?php if ( $d['accent'] ) { larkline_accent( $p . 'accent', $d['accent'], $scope ); } ?>
				<?php
				larkline_richtext(
					$p . 'intro',
					array_merge(
						$scope,
						array(
							'label'   => 'Hero intro',
							'default' => $d['intro'],
							'class'   => 'pcl-body-l sub-hero-body',
						)
					)
				);
				?>
			<?php endif; ?>
			<?php echo $args['after']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by the calling template from escaped parts. ?>
		</div>
		<figure class="sub-hero-photo">
			<?php
			if ( $args['post_id'] ) {
				larkline_post_region_open( $args['post_id'], 'featured_image' );
				echo get_the_post_thumbnail( $args['post_id'], 'large', array( 'fetchpriority' => 'high', 'style' => 'object-position:' . $args['position'] ) );
				larkline_region_close();
			} else {
				larkline_image(
					$p . 'image',
					array_merge(
						$scope,
						array(
							'label'           => 'Hero photo',
							'default'         => (int) $d['image'],
							'size'            => 'large',
							'aspect_ratio'    => '4/3',
							'object_fit'      => 'cover',
							'object_position' => $args['position'],
							'fetchpriority'   => 'high',
						)
					)
				);
				if ( $d['caption'] ) :
					?>
					<figcaption class="photo-badge pcl-badge-4"><?php larkline_text( $p . 'caption', array_merge( $scope, array( 'label' => 'Photo caption', 'default' => $d['caption'] ) ) ); ?></figcaption>
					<?php
				endif;
			}
			?>
		</figure>
	</div>
</section>
