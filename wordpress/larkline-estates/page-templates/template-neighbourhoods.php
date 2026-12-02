<?php
/**
 * Template Name: Neighbourhoods
 *
 * All neighbourhood guides, plus the neighbourhoods the agents cover without a guide yet.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

$guides       = larkline_guides();
$guide_slugs  = wp_list_pluck( $guides, 'post_name' );
$other_hoods  = array();
if ( taxonomy_exists( 'neighbourhood' ) ) {
	foreach ( get_terms( array( 'taxonomy' => 'neighbourhood', 'hide_empty' => false ) ) as $term ) {
		if ( ! in_array( $term->slug, $guide_slugs, true ) ) {
			$other_hoods[] = $term;
		}
	}
}
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/components/page-hero',
		null,
		array(
			'band'     => 'pcl-bg-cedar has-houses',
			'prefix'   => 'streets.hero.',
			'position' => '50% 70%',
			'defaults' => array(
				'caption'  => 'Hamilton Street, Yaletown',
				'subtitle' => 'Neighbourhoods',
				'title'    => 'Choose the street, then the home.',
				'accent'   => 'street,',
				'intro'    => 'Each of our agents covers three neighbourhoods and knows them street by street. Start with the one that fits the way you live.',
				'image'    => larkline_media( 'yaletown' ),
			),
		)
	);
	?>

	<?php if ( $guides ) : ?>
	<section class="pcl-bg-harbour pcl-boxed-l pcl-pad-tb-80 pcl-flex-column pcl-gap-40">
		<?php
		get_template_part(
			'template-parts/components/section-head',
			null,
			array(
				'prefix'   => 'streets.guides.',
				'subtitle' => 'Neighbourhood guides',
				'title'    => 'What it is like to live there',
				'accent'   => 'live',
				'tone'     => 'dark',
			)
		);
		?>
		<div class="tile-grid pcl-gap-16">
			<?php
			foreach ( $guides as $guide ) {
				get_template_part( 'template-parts/components/tile', null, array( 'page_id' => $guide->ID ) );
			}
			?>
		</div>
	</section>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/components/name-strip' ); ?>

	<?php if ( $other_hoods ) : ?>
	<section class="pcl-bg-blossom pcl-boxed-l pcl-pad-tb-80 pcl-flex-column pcl-gap-24">
		<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'streets.more.subtitle', array( 'label' => 'More neighbourhoods label', 'default' => 'Also covered' ) ); ?></p>
		<h2 class="display-title pcl-title-3 pcl-heading-on-light"><?php larkline_text( 'streets.more.title', array( 'label' => 'More neighbourhoods heading', 'default' => 'We also sell properties in these neighbourhoods' ) ); ?></h2>
		<?php larkline_accent( 'streets.more.accent', 'also' ); ?>
		<?php larkline_region_open( 'wordpress', admin_url( 'edit-tags.php?taxonomy=neighbourhood&post_type=listing' ), 'name:name', __( 'Neighbourhoods are managed under Listings', 'larkline-estates' ) ); ?>
			<div class="pills">
				<?php foreach ( $other_hoods as $term ) : ?>
					<a class="pill <?php echo esc_attr( larkline_hood_class( $term->slug ) ); ?>" href="<?php echo esc_url( larkline_hood_url( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php larkline_region_close(); ?>
	</section>
	<?php endif; ?>

	<?php
	get_template_part(
		'template-parts/components/cta-band',
		null,
		array(
			'prefix'   => 'streets.cta.',
			'defaults' => array(
				'subtitle' => 'Own a home here?',
				'title'    => 'The agent for your street can tell you what it is worth.',
				'intro'    => 'Three short steps, and your request goes straight to the right person.',
				'image'    => larkline_media( 'strathcona' ),
			),
		)
	);
	?>
</main>
<?php
get_footer();
