<?php
/**
 * Page not found.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<section class="pcl-bg-light-1 pcl-boxed-m pcl-pad-tb-128 pcl-flex-column pcl-gap-24 pcl-flex-align-start">
		<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'notfound.subtitle', array( 'label' => '404 label', 'default' => 'Page not found' ) ); ?></p>
		<h1 class="display-title pcl-title-1 pcl-heading-on-light"><?php larkline_text( 'notfound.title', array( 'label' => '404 heading', 'default' => 'This street does not seem to exist.' ) ); ?></h1>
		<?php larkline_accent( 'notfound.accent', 'street' ); ?>
		<?php larkline_richtext( 'notfound.text', array( 'label' => '404 text', 'default' => 'The page may have moved, or the home may have sold. Start again from the homepage, or search below.', 'class' => 'pcl-body-l pcl-body-on-light' ) ); ?>
		<?php
		larkline_button(
			'notfound.button',
			array(
				'label'   => '404 button',
				'default' => array(
					'text' => 'Back to the homepage',
					'url'  => home_url( '/' ),
				),
				'class'   => 'pcl-btn-solid arrow',
			)
		);
		?>
		<?php get_search_form(); ?>
	</section>
</main>
<?php
get_footer();
