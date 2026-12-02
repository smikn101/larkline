<?php
/**
 * The selling band: a dark photo section that sends owners to the valuation form.
 *
 * @package Larkline_Estates
 * @var array $args { prefix, scope, defaults: subtitle, title, intro, button text, image }
 */

defined( 'ABSPATH' ) || exit;

$args  = wp_parse_args( $args, array( 'prefix' => '', 'scope' => '', 'defaults' => array(), 'image_post' => 0 ) );
$d     = wp_parse_args( $args['defaults'], array( 'subtitle' => '', 'title' => '', 'accent' => 'worth', 'intro' => '', 'button' => 'Request a free valuation', 'image' => 0 ) );
$scope = $args['scope'] ? array( 'scope' => $args['scope'] ) : array();
$p     = $args['prefix'];
?>
<section class="photo-section tint-cedar pcl-bg-dark-1 pcl-boxed-l pcl-pad-tb-128 pcl-flex-column pcl-gap-20 pcl-body-on-dark">
	<div class="section-bg">
		<?php
		larkline_image(
			$p . 'image',
			array_merge(
				$scope,
				array(
					'label'        => 'Background photo',
					'default'      => (int) $d['image'],
					'size'         => 'full',
					'aspect_ratio' => '16/9',
					'object_fit'   => 'cover',
					'loading'      => 'lazy',
				)
			)
		);
		?>
	</div>
	<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( $p . 'subtitle', array_merge( $scope, array( 'label' => 'Band label', 'default' => $d['subtitle'] ) ) ); ?></p>
	<h2 class="display-title pcl-title-2 pcl-heading-on-dark reveal-words on-scroll"><?php larkline_text( $p . 'title', array_merge( $scope, array( 'label' => 'Band heading', 'default' => $d['title'], 'max_length' => 90 ) ) ); ?></h2>
	<?php larkline_accent( $p . 'accent', $d['accent'], $scope ); ?>
	<?php larkline_richtext( $p . 'intro', array_merge( $scope, array( 'label' => 'Band text', 'default' => $d['intro'], 'class' => 'pcl-body-l pcl-body-on-dark' ) ) ); ?>
	<div class="btn-row">
		<?php
		larkline_button(
			$p . 'button',
			array_merge(
				$scope,
				array(
					'label'   => 'Band button',
					'default' => array(
						'text' => $d['button'],
						'url'  => home_url( '/#valuation' ),
					),
					'class'   => 'pcl-btn-solid-on-dark arrow',
				)
			)
		);
		?>
	</div>
</section>
