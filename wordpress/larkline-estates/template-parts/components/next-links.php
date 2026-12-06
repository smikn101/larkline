<?php
/**
 * A row of "where to next" link cards, used on the 404 and thank-you pages.
 *
 * @package Larkline_Estates
 * @var array $args { prefix, heading, links: array of { id, title, text, url } }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args( $args, array( 'prefix' => '', 'heading' => '', 'links' => array() ) );
$p    = $args['prefix'];
?>
<section class="pcl-bg-light-1 pcl-boxed-l pcl-pad-tb-80 pcl-flex-column pcl-gap-32" aria-labelledby="next-title">
	<h2 id="next-title" class="pcl-title-3 pcl-heading-on-light pcl-use-heading-font"><?php larkline_text( $p . 'heading', array( 'label' => 'Links heading', 'default' => $args['heading'] ) ); ?></h2>
	<ul class="next-links">
		<?php foreach ( $args['links'] as $link ) : ?>
			<li>
				<a class="next-link" href="<?php echo esc_url( $link['url'] ); ?>">
					<span class="pcl-title-5 pcl-heading-on-light pcl-use-heading-font"><?php larkline_text( $p . $link['id'] . '.title', array( 'label' => 'Link title', 'default' => $link['title'] ) ); ?></span>
					<span class="pcl-body-s pcl-body-on-light"><?php larkline_text( $p . $link['id'] . '.text', array( 'label' => 'Link text', 'default' => $link['text'] ) ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
