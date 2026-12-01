<?php
/**
 * The label and heading at the top of a section, with an optional link or controls on the right.
 *
 * @package Larkline_Estates
 * @var array $args { prefix, scope, subtitle, title, link: [text, url] or empty, right: markup, heading: h2|h3, reveal: bool }
 */

defined( 'ABSPATH' ) || exit;

$args  = wp_parse_args(
	$args,
	array(
		'prefix'   => '',
		'scope'    => '',
		'subtitle' => '',
		'title'    => '',
		'link'     => array(),
		'right'    => '',
		'heading'  => 'h2',
		'reveal'   => true,
	)
);
$scope = $args['scope'] ? array( 'scope' => $args['scope'] ) : array();
$tag   = in_array( $args['heading'], array( 'h2', 'h3' ), true ) ? $args['heading'] : 'h2';
?>
<div class="pcl-flex-row pcl-flex-justify-between pcl-flex-align-end pcl-flex-wrap pcl-gap-20">
	<div class="pcl-flex-column pcl-gap-12">
		<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( $args['prefix'] . 'subtitle', array_merge( $scope, array( 'label' => 'Section label', 'default' => $args['subtitle'] ) ) ); ?></p>
		<<?php echo esc_html( $tag ); ?> class="pcl-title-2 pcl-heading-on-light<?php echo $args['reveal'] ? ' reveal-words on-scroll' : ''; ?>"><?php larkline_text( $args['prefix'] . 'title', array_merge( $scope, array( 'label' => 'Section heading', 'default' => $args['title'], 'max_length' => 90 ) ) ); ?></<?php echo esc_html( $tag ); ?>>
	</div>
	<?php
	if ( $args['link'] ) {
		larkline_button(
			$args['prefix'] . 'link',
			array_merge(
				$scope,
				array(
					'label'   => 'Section link',
					'default' => $args['link'],
					'class'   => 'pcl-text-link pcl-link-on-light arrow',
				)
			)
		);
	}
	echo $args['right']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme markup built by the caller.
	?>
</div>
