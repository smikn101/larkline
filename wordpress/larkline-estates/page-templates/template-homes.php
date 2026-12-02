<?php
/**
 * Template Name: Homes for sale
 *
 * Every listing, with filters by neighbourhood, agent, home type and status.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

$listings = larkline_listings();
$hoods    = taxonomy_exists( 'neighbourhood' ) ? get_terms( array( 'taxonomy' => 'neighbourhood', 'hide_empty' => false ) ) : array();
$types    = taxonomy_exists( 'home_type' ) ? get_terms( array( 'taxonomy' => 'home_type', 'hide_empty' => false ) ) : array();
$agents   = larkline_agents();
$statuses = array( 'for-sale' => 'For sale', 'under-contract' => 'Under contract', 'sold' => 'Sold' );
$all      = __( 'All', 'larkline-estates' );
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/components/page-hero',
		null,
		array(
			'prefix'   => 'homes.hero.',
			'band'     => 'pcl-bg-harbour has-grid',
			'position' => '50% 62%',
			'defaults' => array(
				'caption'  => 'The West End',
				'subtitle' => 'Properties',
				'title'    => 'Every property we sell, with the agent who knows the street.',
				'accent'   => 'knows',
				'intro'    => 'Twelve properties across Vancouver, for sale and recently sold. Each one has a single agent you can call directly.',
				'image'    => larkline_media( 'west_end' ),
			),
		)
	);
	?>

	<section class="pcl-bg-sage pcl-boxed-l pcl-pad-tb-32 pcl-flex-column pcl-gap-24" aria-label="<?php esc_attr_e( 'Filter properties', 'larkline-estates' ); ?>">
		<div class="filters pcl-gap-16">
			<label class="field">
				<?php larkline_text( 'homes.filters.hood_label', array( 'label' => 'Neighbourhood filter label', 'default' => 'Neighbourhood' ) ); ?>
				<select data-filter="hood">
					<option value="all"><?php larkline_text( 'homes.filters.hood_all', array( 'label' => 'All neighbourhoods option', 'default' => 'All neighbourhoods' ) ); ?></option>
					<?php foreach ( $hoods as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="field">
				<?php larkline_text( 'homes.filters.agent_label', array( 'label' => 'Agent filter label', 'default' => 'Agent' ) ); ?>
				<select data-filter="agent">
					<option value="all"><?php larkline_text( 'homes.filters.agent_all', array( 'label' => 'All agents option', 'default' => 'All agents' ) ); ?></option>
					<?php foreach ( $agents as $agent ) : ?>
						<option value="<?php echo esc_attr( $agent->post_name ); ?>"><?php echo esc_html( get_the_title( $agent ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="field">
				<?php larkline_text( 'homes.filters.sort_label', array( 'label' => 'Sort label', 'default' => 'Sort by' ) ); ?>
				<select data-sort>
					<option value="featured"><?php larkline_text( 'homes.filters.sort_featured', array( 'label' => 'Sort option: featured', 'default' => 'Featured first' ) ); ?></option>
					<option value="high"><?php larkline_text( 'homes.filters.sort_high', array( 'label' => 'Sort option: high to low', 'default' => 'Price, high to low' ) ); ?></option>
					<option value="low"><?php larkline_text( 'homes.filters.sort_low', array( 'label' => 'Sort option: low to high', 'default' => 'Price, low to high' ) ); ?></option>
				</select>
			</label>
			<div class="pcl-flex-row pcl-flex-justify-end">
				<button type="button" class="pcl-btn-outline" data-reset><?php larkline_text( 'homes.filters.clear', array( 'label' => 'Clear filters button', 'default' => 'Clear filters' ) ); ?></button>
			</div>
		</div>
		<div class="pcl-flex-row pcl-flex-wrap pcl-flex-justify-between pcl-gap-24">
			<div class="pcl-flex-column pcl-gap-8">
				<p class="pcl-body-s pcl-heading-on-light"><?php larkline_text( 'homes.filters.type_label', array( 'label' => 'Home type filter label', 'default' => 'Home type' ) ); ?></p>
				<div class="pills" data-filter="type" role="group">
					<button type="button" class="pill" data-value="all" aria-pressed="true"><?php larkline_text( 'homes.filters.all', array( 'label' => 'All option', 'default' => 'All' ) ); ?></button>
					<?php foreach ( $types as $term ) : ?>
						<button type="button" class="pill" data-value="<?php echo esc_attr( $term->slug ); ?>" aria-pressed="false"><?php echo esc_html( $term->name ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="pcl-flex-column pcl-gap-8">
				<p class="pcl-body-s pcl-heading-on-light"><?php larkline_text( 'homes.filters.status_label', array( 'label' => 'Status filter label', 'default' => 'Status' ) ); ?></p>
				<div class="pills" data-filter="status" role="group">
					<button type="button" class="pill" data-value="all" aria-pressed="true"><?php larkline_text( 'homes.filters.all', array( 'label' => 'All option', 'default' => 'All' ) ); ?></button>
					<?php foreach ( $statuses as $slug => $label ) : ?>
						<button type="button" class="pill" data-value="<?php echo esc_attr( $slug ); ?>" aria-pressed="false"><?php echo esc_html( $label ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<p class="pcl-body-s pcl-detail-on-light" aria-live="polite">
			<?php larkline_text( 'homes.filters.showing', array( 'label' => 'Word before the number of homes', 'default' => 'Showing' ) ); ?>
			<span data-count-num><?php echo (int) count( $listings ); ?></span>
			<span data-plural><?php larkline_text( 'homes.filters.homes_word', array( 'label' => 'Word after the number (several)', 'default' => 'properties' ) ); ?></span>
			<span class="pencil-reveal" data-singular hidden><?php larkline_text( 'homes.filters.home_word', array( 'label' => 'Word after the number (one)', 'default' => 'property' ) ); ?></span>
		</p>
	</section>

	<section class="pcl-bg-light-1 pcl-boxed-l pcl-pad-tb-48 pcl-flex-column pcl-gap-32">
		<h2 class="visually-hidden"><?php larkline_text( 'homes.list.heading', array( 'label' => 'Heading for screen readers above the list', 'default' => 'All properties' ) ); ?></h2>
		<div class="listing-grid pcl-gap-32" data-archive>
			<?php
			foreach ( $listings as $i => $listing ) {
				get_template_part(
					'template-parts/components/listing-card',
					null,
					array(
						'id'      => $listing->ID,
						'variant' => get_post_meta( $listing->ID, 'listing_featured', true ) ? 'feature' : 'regular',
						'archive' => true,
						'order'   => $i,
					)
				);
			}
			?>
		</div>
		<div class="empty-card pencil-reveal" data-empty hidden>
			<h3 class="pcl-title-4 pcl-heading-on-light"><?php larkline_text( 'homes.empty.title', array( 'label' => 'No results heading', 'default' => 'No properties match those filters right now.' ) ); ?></h3>
			<?php larkline_richtext( 'homes.empty.text', array( 'label' => 'No results text', 'default' => 'Call the agent for that neighbourhood. They often know about properties before they are listed.', 'class' => 'pcl-body-m pcl-body-on-light' ) ); ?>
			<?php
			larkline_button(
				'homes.empty.link',
				array(
					'label'   => 'No results link',
					'default' => array(
						'text' => 'Find your agent',
						'url'  => home_url( '/#team' ),
					),
					'class'   => 'pcl-text-link pcl-link-on-light',
				)
			);
			?>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/components/cta-band',
		null,
		array(
			'prefix'   => 'homes.cta.',
			'defaults' => array(
				'subtitle' => 'Selling instead?',
				'title'    => 'Own a home in one of these neighbourhoods?',
				'accent'   => 'home',
				'intro'    => 'Tell us about it in three short steps. The agent who sells on your street will call you back.',
				'image'    => larkline_media( 'gastown' ),
			),
		)
	);
	?>
</main>
<?php
get_footer();
