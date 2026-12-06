<?php
/**
 * Page not found.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

ob_start();
larkline_button(
	'notfound.button',
	array(
		'label'   => '404 button',
		'default' => array(
			'text' => 'Back to the homepage',
			'url'  => home_url( '/' ),
		),
		'class'   => 'pcl-btn-solid-on-dark arrow',
	)
);
$button = ob_get_clean();
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/components/page-hero',
		null,
		array(
			'band'     => 'pcl-bg-harbour has-grid',
			'prefix'   => 'notfound.',
			'position' => '50% 60%',
			'after'    => '<div class="btn-row">' . $button . '</div>',
			'defaults' => array(
				'caption'  => 'Water Street, Gastown',
				'subtitle' => 'Page not found',
				'title'    => 'This street does not seem to exist.',
				'accent'   => 'street',
				'intro'    => 'The page may have moved, or the home may have sold. Start again from the homepage, or pick up where you were going from one of these.',
				'image'    => larkline_media( 'gastown' ),
			),
		)
	);

	get_template_part(
		'template-parts/components/next-links',
		null,
		array(
			'prefix'  => 'notfound.links.',
			'heading' => 'Or try one of these',
			'links'   => array(
				array( 'id' => 'homes', 'title' => 'Browse properties', 'text' => 'Filter by neighbourhood, price and bedrooms, or switch to the map.', 'url' => home_url( '/properties/' ) ),
				array( 'id' => 'streets', 'title' => 'Choose a neighbourhood', 'text' => 'Local guides from the agents who know each street.', 'url' => home_url( '/neighbourhoods/' ) ),
				array( 'id' => 'valuation', 'title' => 'Get a free valuation', 'text' => 'Tell us about your home and an agent will call you back.', 'url' => home_url( '/#valuation' ) ),
				array( 'id' => 'journal', 'title' => 'Read the journal', 'text' => 'Short pieces on buying and selling in Vancouver.', 'url' => home_url( '/journal/' ) ),
			),
		)
	);
	?>
</main>
<?php
get_footer();
