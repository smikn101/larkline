<?php
/**
 * Template Name: Thank you
 *
 * Where the valuation form sends people after they submit. Not indexed.
 * The form adds ?area=Neighbourhood so the page can name the agent who will call.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

$agent = 0;
$hood  = '';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display of a neighbourhood name.
$asked = isset( $_GET['area'] ) ? sanitize_text_field( wp_unslash( $_GET['area'] ) ) : '';
if ( $asked && taxonomy_exists( 'neighbourhood' ) ) {
	$term = get_term_by( 'name', $asked, 'neighbourhood' );
	if ( ! $term ) {
		$term = get_term_by( 'slug', sanitize_title( $asked ), 'neighbourhood' );
	}
	if ( $term && ! is_wp_error( $term ) ) {
		$hood   = $term->name;
		$agents = get_posts(
			array(
				'post_type'      => 'agent',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- One small query.
					array(
						'taxonomy' => 'neighbourhood',
						'terms'    => $term->term_id,
					),
				),
			)
		);
		$agent  = $agents ? (int) $agents[0] : 0;
	}
}

ob_start();
larkline_button(
	'thanks.button',
	array(
		'label'   => 'Thank you button',
		'default' => array(
			'text' => 'Browse properties',
			'url'  => home_url( '/properties/' ),
		),
		'class'   => 'pcl-btn-solid-on-dark arrow',
	)
);
$button = ob_get_clean();

$office = larkline_business( 'phone' );
$phone  = $office
	? '<p class="pcl-body-m sub-hero-body">' . esc_html__( 'If you would rather talk now, the office is on', 'larkline-estates' ) . ' <a class="sub-hero-link" href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $office ) ) . '">' . esc_html( $office ) . '</a>.</p>'
	: '';

$line = $agent && $hood
	? sprintf(
		/* translators: 1: agent name, 2: neighbourhood. */
		__( '%1$s covers %2$s and will call you back.', 'larkline-estates' ),
		get_the_title( $agent ),
		$hood
	)
	: '';
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/components/page-hero',
		null,
		array(
			'band'     => 'pcl-bg-cedar has-houses',
			'prefix'   => 'thanks.',
			'position' => '50% 55%',
			'before'   => $line ? '<p class="pcl-body-m sub-hero-detail">' . esc_html( $line ) . '</p>' : '',
			'after'    => $phone . '<div class="btn-row">' . $button . '</div>',
			'defaults' => array(
				'caption'  => 'Strathcona',
				'subtitle' => 'Request received',
				'title'    => 'Thank you. Your request is with us.',
				'accent'   => 'Thank you.',
				'intro'    => 'The agent for your neighbourhood will call you back, usually within one business day. We have only asked for what we need, and nothing goes to anyone else.',
				'image'    => larkline_media( 'strathcona' ),
			),
		)
	);

	get_template_part(
		'template-parts/components/next-links',
		null,
		array(
			'prefix'  => 'thanks.links.',
			'heading' => 'While you wait',
			'links'   => array(
				array( 'id' => 'homes', 'title' => 'Browse properties', 'text' => 'See what is for sale across Vancouver right now.', 'url' => home_url( '/properties/' ) ),
				array( 'id' => 'streets', 'title' => 'Explore the neighbourhoods', 'text' => 'Guides to the streets we cover, written by our agents.', 'url' => home_url( '/neighbourhoods/' ) ),
				array( 'id' => 'journal', 'title' => 'Read the journal', 'text' => 'What affects the value of a home, and what to do before you list.', 'url' => home_url( '/journal/' ) ),
			),
		)
	);
	?>
</main>
<?php
get_footer();
