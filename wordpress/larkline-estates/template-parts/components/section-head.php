<?php
/**
 * The label and heading at the top of a section, with an optional link or controls on the right.
 *
 * The heading is set in capitals with one word in italics (the accent word, its own field),
 * so the headings read as part of the design. Coordinates can sit next to the label.
 *
 * @package Larkline_Estates
 * @var array $args { prefix, scope, subtitle, title, accent, link: [text, url] or empty, right: markup, heading: h2|h3, reveal: bool, tone: light|dark, coords: bool }
 */

defined( 'ABSPATH' ) || exit;

$args  = wp_parse_args(
	$args,
	array(
		'prefix'   => '',
		'scope'    => '',
		'subtitle' => '',
		'title'    => '',
		'accent'   => '',
		'link'     => array(),
		'right'    => '',
		'heading'  => 'h2',
		'reveal'   => true,
		'tone'     => 'light',
		'coords'   => false,
	)
);
$scope = $args['scope'] ? array( 'scope' => $args['scope'] ) : array();
$tag   = in_array( $args['heading'], array( 'h2', 'h3' ), true ) ? $args['heading'] : 'h2';
$on    = 'dark' === $args['tone'] ? 'on-dark' : 'on-light';
?>
<div class="section-head pcl-flex-row pcl-flex-justify-between pcl-flex-align-end pcl-flex-wrap pcl-gap-20" data-accent-group>
	<div class="pcl-flex-column pcl-gap-12">
		<p class="pcl-sub-title pcl-subtitle-<?php echo esc_attr( $on ); ?> label-row">
			<span><?php larkline_text( $args['prefix'] . 'subtitle', array_merge( $scope, array( 'label' => 'Section label', 'default' => $args['subtitle'] ) ) ); ?></span>
			<?php if ( $args['coords'] ) : ?>
				<span class="coords pcl-detail-<?php echo esc_attr( $on ); ?>"><?php larkline_text( 'global.coords.city', array( 'label' => 'Vancouver coordinates next to section labels', 'default' => '49.28° N, 123.12° W' ) ); ?></span>
			<?php endif; ?>
		</p>
		<<?php echo esc_html( $tag ); ?> class="display-title pcl-title-2 pcl-heading-<?php echo esc_attr( $on ); ?><?php echo $args['reveal'] ? ' reveal-words on-scroll' : ''; ?>"><?php larkline_text( $args['prefix'] . 'title', array_merge( $scope, array( 'label' => 'Section heading', 'default' => $args['title'], 'max_length' => 90 ) ) ); ?></<?php echo esc_html( $tag ); ?>>
		<?php if ( $args['accent'] ) : ?>
			<span class="pencil-reveal" data-accent hidden><?php larkline_text( $args['prefix'] . 'accent', array_merge( $scope, array( 'label' => 'Word of the heading in italics', 'default' => $args['accent'], 'max_length' => 30 ) ) ); ?></span>
		<?php endif; ?>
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
					'class'   => 'pcl-text-link pcl-link-' . $on . ' arrow',
				)
			)
		);
	}
	echo $args['right']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme markup built by the caller.
	?>
</div>
