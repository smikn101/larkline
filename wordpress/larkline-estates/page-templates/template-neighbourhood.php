<?php
/**
 * Template Name: Neighbourhood guide
 *
 * One design shared by every guide page. The title, short text and photo belong to
 * the page itself; the guide copy is a set of Pencilino fields scoped to each page.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

$page_id  = get_queried_object_id();
$term     = larkline_term_for_guide( $page_id );
$agent_id = larkline_guide_agent( $page_id );
$agent    = $agent_id ? larkline_agent( $agent_id ) : null;
$name     = get_the_title( $page_id );
$scope    = array( 'scope' => 'page' );
$homes    = $term ? larkline_listings(
	array(
		'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- One term.
			array(
				'taxonomy' => 'neighbourhood',
				'terms'    => $term->term_id,
			),
		),
	)
) : array();
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/components/page-hero',
		null,
		array(
			'post_id'     => $page_id,
			'band'        => 'hood-band has-grid',
			'subtitle_id' => 'guide.hero.subtitle',
			'coords_id'   => 'global.coords.' . get_post_field( 'post_name', $page_id ),
			'coords'      => larkline_hood_coords( get_post_field( 'post_name', $page_id ) ),
			'scope'       => 'page',
			'defaults'    => array( 'subtitle' => 'Neighbourhood guide' ),
		)
	);
	?>

	<section class="guide-intro pcl-boxed-l pcl-pad-tb-80">
		<div class="split pcl-gap-40">
			<div class="pcl-flex-column pcl-gap-32">
				<?php
				larkline_richtext(
					'guide.intro',
					array_merge(
						$scope,
						array(
							'label'   => 'Guide introduction',
							'default' => 'What a regular week here feels like, from the agent who sells homes on these streets.',
							'class'   => 'pcl-body-l pcl-body-on-light',
						)
					)
				);
				?>
				<div class="guide-grid pcl-gap-32">
					<?php
					$blocks = array(
						'homes' => 'Homes you will find',
						'move'  => 'Getting around',
						'life'  => 'Everyday life',
						'suits' => 'Who it suits',
					);
					foreach ( $blocks as $key => $heading ) :
						?>
						<div class="guide-block">
							<h2 class="pcl-title-6 pcl-heading-on-light"><?php larkline_text( "guide.{$key}.title", array_merge( $scope, array( 'label' => $heading . ' heading', 'default' => $heading ) ) ); ?></h2>
							<?php larkline_richtext( "guide.{$key}.text", array_merge( $scope, array( 'label' => $heading . ' text', 'default' => '', 'class' => 'pcl-body-m pcl-body-on-light' ) ) ); ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<?php if ( $agent ) : ?>
				<?php get_template_part( 'template-parts/components/agent-aside', null, array( 'id' => $agent['id'], 'area' => $name ) ); ?>
			<?php endif; ?>
		</div>
	</section>

	<section class="pcl-bg-light-1 has-grid pcl-boxed-l pcl-pad-tb-96 pcl-flex-column pcl-gap-40">
		<div class="pcl-flex-row pcl-flex-justify-between pcl-flex-align-end pcl-flex-wrap pcl-gap-20">
			<div class="pcl-flex-column pcl-gap-12">
				<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'guide.homes_list.subtitle', array_merge( $scope, array( 'label' => 'Homes section label', 'default' => 'Properties in ' . $name ) ) ); ?></p>
				<h2 class="display-title pcl-title-2 pcl-heading-on-light reveal-words on-scroll"><?php larkline_text( 'guide.homes_list.title', array_merge( $scope, array( 'label' => 'Homes section heading', 'default' => 'What we are selling in ' . $name ) ) ); ?></h2>
				<?php larkline_accent_word( $name ); ?>
			</div>
			<?php if ( $term ) : ?>
				<?php
				larkline_button(
					'guide.homes_list.link',
					array_merge(
						$scope,
						array(
							'label'   => 'Homes section link',
							'default' => array(
								'text' => 'All properties in ' . $name,
								'url'  => is_wp_error( get_term_link( $term ) ) ? add_query_arg( 'area', $term->slug, larkline_page_url( 'properties' ) ) : get_term_link( $term ),
							),
							'class'   => 'pcl-text-link pcl-link-on-light arrow',
						)
					)
				);
				?>
			<?php endif; ?>
		</div>
		<?php if ( $homes ) : ?>
			<div class="grid-3 pcl-gap-32">
				<?php
				foreach ( $homes as $home ) {
					get_template_part( 'template-parts/components/listing-card', null, array( 'id' => $home->ID ) );
				}
				?>
			</div>
		<?php else : ?>
			<div class="empty-card">
				<p class="pcl-title-5 pcl-heading-on-light pcl-use-heading-font"><?php larkline_text( 'guide.empty.title', array( 'label' => 'No homes heading', 'default' => 'Nothing listed here right now.' ) ); ?></p>
				<?php larkline_richtext( 'guide.empty.text', array( 'label' => 'No homes text', 'default' => 'Our agents often hear about properties before they are listed. Call and ask.', 'class' => 'pcl-body-m pcl-body-on-light' ) ); ?>
			</div>
		<?php endif; ?>
	</section>

	<?php if ( $agent && count( $agent['hoods'] ) > 1 ) : ?>
	<section class="pcl-bg-sage pcl-boxed-l pcl-pad-tb-80 pcl-flex-column pcl-gap-20">
		<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'guide.nearby.subtitle', array( 'label' => 'Nearby label', 'default' => 'Nearby' ) ); ?></p>
		<h2 class="display-title pcl-title-3 pcl-heading-on-light"><?php echo esc_html( $agent['first'] ); ?> <?php larkline_text( 'guide.nearby.title', array( 'label' => 'Words after the agent name', 'default' => 'also covers' ) ); ?></h2>
		<?php larkline_accent_word( $agent['first'] ); ?>
		<?php larkline_post_region_open( $agent['id'], 'name:agent_neighbourhoods[]' ); ?>
			<div class="pills">
				<?php foreach ( $agent['hoods'] as $hood ) : ?>
					<?php if ( ! $term || $hood->term_id !== $term->term_id ) : ?>
						<a class="pill <?php echo esc_attr( larkline_hood_class( $hood->slug ) ); ?>" href="<?php echo esc_url( larkline_hood_url( $hood ) ); ?>"><?php echo esc_html( $hood->name ); ?></a>
					<?php endif; ?>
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
			'prefix'   => 'guide.cta.',
			'scope'    => 'page',
			'defaults' => array(
				'subtitle' => 'Own a home in ' . $name . '?',
				'title'    => ( $agent ? $agent['first'] : 'We' ) . ' can tell you what it is worth.',
				'intro'    => 'Three short steps, and your request goes straight to the agent for ' . $name . '.',
				'image'    => get_post_thumbnail_id( $page_id ),
			),
		)
	);
	?>
</main>
<?php
get_footer();
