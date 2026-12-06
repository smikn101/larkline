<?php
/**
 * Template Name: Properties
 *
 * Every listing, with filters on the left and a grid or map view on the right.
 * Also used by the neighbourhood and property type archives
 * (/properties/area/{slug}/ and /properties/type/{slug}/), with that filter set.
 *
 * The page renders from the address on the server; assets/js/properties.js updates
 * the results in place through the larkline/v1/properties endpoint (inc/properties.php).
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filters from the address.
$f    = larkline_properties_filters( $_GET );
$term = is_tax( array( 'neighbourhood', 'home_type' ) ) ? get_queried_object() : null;
if ( $term instanceof WP_Term ) {
	$key = 'neighbourhood' === $term->taxonomy ? 'area' : 'type';
	if ( ! in_array( $term->slug, $f[ $key ], true ) ) {
		$f[ $key ][] = $term->slug;
	}
}
$results         = larkline_properties_results( $f );
$all             = larkline_properties_all();
list( $lo, $hi ) = larkline_properties_price_bounds();

$count_by = function ( $field ) use ( $all ) {
	$counts = array();
	foreach ( $all as $l ) {
		$slug = $l[ $field ] ? $l[ $field ]->slug : '';
		if ( $slug ) {
			$counts[ $slug ] = ( $counts[ $slug ] ?? 0 ) + 1;
		}
	}
	return $counts;
};
$hood_counts = $count_by( 'hood' );
$hoods       = taxonomy_exists( 'neighbourhood' ) ? get_terms( array( 'taxonomy' => 'neighbourhood', 'hide_empty' => false ) ) : array();
$hoods       = array_values(
	array_filter(
		is_wp_error( $hoods ) ? array() : $hoods,
		function ( $t ) use ( $hood_counts ) {
			return isset( $hood_counts[ $t->slug ] );
		}
	)
);
$types       = taxonomy_exists( 'home_type' ) ? get_terms( array( 'taxonomy' => 'home_type', 'hide_empty' => false ) ) : array();
$types       = is_wp_error( $types ) ? array() : $types;
$agents      = larkline_agents();
$status_n    = array_count_values( array_map( 'sanitize_title', wp_list_pluck( $all, 'status' ) ) );
$open_hoods  = (bool) array_intersect( $f['area'], wp_list_pluck( array_slice( $hoods, 6 ), 'slug' ) );
$base        = larkline_page_url( 'properties' );
$show_more   = count( $hoods ) > 6;
?>
<main id="main">
	<section class="props-hero pcl-bg-harbour has-grid pcl-boxed-l">
		<div class="props-hero-inner">
			<div class="pcl-flex-column pcl-gap-12">
				<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( 'homes.hero.subtitle', array( 'label' => 'Hero label', 'default' => 'Properties' ) ); ?></p>
				<?php if ( $term instanceof WP_Term ) : ?>
					<h1 class="display-title pcl-title-1 pcl-heading-on-dark reveal-words">
						<?php
						/* translators: %s: neighbourhood or property type */
						echo esc_html( sprintf( 'neighbourhood' === $term->taxonomy ? __( 'Properties in %s', 'larkline-estates' ) : __( '%s properties', 'larkline-estates' ), $term->name ) );
						?>
					</h1>
					<?php larkline_accent_word( strtok( $term->name, ' ' ) ); ?>
				<?php else : ?>
					<h1 class="display-title pcl-title-1 pcl-heading-on-dark reveal-words"><?php larkline_text( 'homes.hero.title', array( 'label' => 'Hero heading', 'default' => 'Every property we sell, with the agent who knows the street.', 'max_length' => 90 ) ); ?></h1>
					<?php larkline_accent( 'homes.hero.accent', 'knows' ); ?>
				<?php endif; ?>
			</div>
			<?php if ( $term instanceof WP_Term && $term->description ) : ?>
				<p class="pcl-body-l pcl-body-on-dark"><?php echo esc_html( $term->description ); ?></p>
			<?php else : ?>
				<?php larkline_richtext( 'homes.hero.intro', array( 'label' => 'Hero intro', 'default' => 'Every property across Vancouver, for sale and recently sold. Filter them, or look at them on the map.', 'class' => 'pcl-body-l pcl-body-on-dark' ) ); ?>
			<?php endif; ?>
		</div>
	</section>

	<div class="props pcl-boxed-l pcl-pad-tb-48">
		<form class="props-filters" id="props-filters" method="get" action="<?php echo esc_url( $base ); ?>" aria-label="<?php esc_attr_e( 'Filter properties', 'larkline-estates' ); ?>" data-filters>
			<div class="props-filters-head">
				<h2 class="pcl-title-5 pcl-heading-on-light"><?php larkline_text( 'homes.filters.heading', array( 'label' => 'Filters heading', 'default' => 'Filters' ) ); ?></h2>
				<button type="button" class="pcl-btn-outline props-close" data-close-filters><?php larkline_text( 'homes.filters.close', array( 'label' => 'Close filters button (phones)', 'default' => 'Close' ) ); ?></button>
			</div>

			<fieldset class="props-group">
				<legend><?php larkline_text( 'homes.filters.price_label', array( 'label' => 'Price filter label', 'default' => 'Price' ) ); ?></legend>
				<div class="props-range-out"><span data-min-out></span><span data-max-out></span></div>
				<div class="props-range" data-range>
					<span class="props-range-track"></span><span class="props-range-fill" data-range-fill></span>
					<input type="range" name="min" min="<?php echo (int) $lo; ?>" max="<?php echo (int) $hi; ?>" step="50000" value="<?php echo (int) $f['min']; ?>" aria-label="<?php esc_attr_e( 'Lowest price', 'larkline-estates' ); ?>">
					<input type="range" name="max" min="<?php echo (int) $lo; ?>" max="<?php echo (int) $hi; ?>" step="50000" value="<?php echo (int) $f['max']; ?>" aria-label="<?php esc_attr_e( 'Highest price', 'larkline-estates' ); ?>">
				</div>
			</fieldset>

			<?php if ( $hoods ) : ?>
				<fieldset class="props-group">
					<legend><?php larkline_text( 'homes.filters.hood_label', array( 'label' => 'Neighbourhood filter label', 'default' => 'Neighbourhood' ) ); ?></legend>
					<ul class="props-checks">
						<?php foreach ( $hoods as $i => $t ) : ?>
							<li<?php echo $i > 5 && ! $open_hoods ? ' data-extra hidden' : ( $i > 5 ? ' data-extra' : '' ); ?>>
								<label class="props-check">
									<input type="checkbox" name="area[]" value="<?php echo esc_attr( $t->slug ); ?>" data-label="<?php echo esc_attr( $t->name ); ?>"<?php checked( in_array( $t->slug, $f['area'], true ) ); ?>>
									<span class="props-dot <?php echo esc_attr( larkline_hood_class( $t->slug ) ); ?>" aria-hidden="true"></span>
									<?php echo esc_html( $t->name ); ?>
									<span class="props-num"><?php echo (int) $hood_counts[ $t->slug ]; ?></span>
								</label>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php if ( $show_more ) : ?>
						<button type="button" class="props-more" data-more aria-expanded="<?php echo $open_hoods ? 'true' : 'false'; ?>">
							<span data-more-show<?php echo $open_hoods ? ' hidden' : ''; ?>><?php larkline_text( 'homes.filters.show_all', array( 'label' => 'Show all neighbourhoods button', 'default' => 'Show all' ) ); ?> <?php echo (int) count( $hoods ); ?></span>
							<span data-more-hide<?php echo $open_hoods ? '' : ' hidden'; ?> class="pencil-reveal"><?php larkline_text( 'homes.filters.show_fewer', array( 'label' => 'Show fewer neighbourhoods button', 'default' => 'Show fewer' ) ); ?></span>
						</button>
					<?php endif; ?>
				</fieldset>
			<?php endif; ?>

			<?php if ( $types ) : ?>
				<fieldset class="props-group">
					<legend><?php larkline_text( 'homes.filters.type_label', array( 'label' => 'Property type filter label', 'default' => 'Property type' ) ); ?></legend>
					<div class="pills">
						<?php foreach ( $types as $t ) : ?>
							<label class="pill-check"><input class="visually-hidden" type="checkbox" name="type[]" value="<?php echo esc_attr( $t->slug ); ?>" data-label="<?php echo esc_attr( $t->name ); ?>"<?php checked( in_array( $t->slug, $f['type'], true ) ); ?>><span class="pill"><?php echo esc_html( $t->name ); ?></span></label>
						<?php endforeach; ?>
					</div>
				</fieldset>
			<?php endif; ?>

			<?php
			$rooms = array(
				'beds'  => array( 'homes.filters.beds_label', 'Bedrooms filter label', 'Bedrooms', 4 ),
				'baths' => array( 'homes.filters.baths_label', 'Bathrooms filter label', 'Bathrooms', 3 ),
			);
			foreach ( $rooms as $name => $r ) :
				?>
				<fieldset class="props-group">
					<legend><?php larkline_text( $r[0], array( 'label' => $r[1], 'default' => $r[2] ) ); ?></legend>
					<div class="props-seg" style="--n:<?php echo (int) $r[3] + 1; ?>">
						<?php for ( $n = 0; $n <= $r[3]; $n++ ) : ?>
							<label><input class="visually-hidden" type="radio" name="<?php echo esc_attr( $name ); ?>" value="<?php echo (int) $n; ?>"<?php checked( $f[ $name ], $n ); ?>><span><?php echo $n ? (int) $n . '+' : esc_html__( 'Any', 'larkline-estates' ); ?></span></label>
						<?php endfor; ?>
					</div>
				</fieldset>
			<?php endforeach; ?>

			<fieldset class="props-group">
				<legend><?php larkline_text( 'homes.filters.status_label', array( 'label' => 'Status filter label', 'default' => 'Status' ) ); ?></legend>
				<ul class="props-checks">
					<?php foreach ( larkline_properties_statuses() as $slug => $label ) : ?>
						<li><label class="props-check"><input type="checkbox" name="status[]" value="<?php echo esc_attr( $slug ); ?>" data-label="<?php echo esc_attr( $label ); ?>"<?php checked( in_array( $slug, $f['status'], true ) ); ?>> <?php echo esc_html( $label ); ?><span class="props-num"><?php echo (int) ( $status_n[ $slug ] ?? 0 ); ?></span></label></li>
					<?php endforeach; ?>
				</ul>
			</fieldset>

			<?php if ( $agents ) : ?>
				<div class="props-group">
					<label class="props-label" for="props-agent"><?php larkline_text( 'homes.filters.agent_label', array( 'label' => 'Agent filter label', 'default' => 'Agent' ) ); ?></label>
					<select class="props-select" id="props-agent" name="agent">
						<option value=""><?php esc_html_e( 'All agents', 'larkline-estates' ); ?></option>
						<?php foreach ( $agents as $agent ) : ?>
							<option value="<?php echo esc_attr( $agent->post_name ); ?>"<?php selected( $f['agent'], $agent->post_name ); ?>><?php echo esc_html( get_the_title( $agent ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<input type="hidden" name="view" value="<?php echo esc_attr( $f['view'] ); ?>">
			<div class="props-filters-foot">
				<button type="submit" class="pcl-btn-solid" data-show-results>
					<?php larkline_text( 'homes.filters.show', array( 'label' => 'Show results button', 'default' => 'Show' ) ); ?>
					<span data-props-count><?php echo (int) count( $results ); ?></span>
					<span data-plural<?php echo 1 === count( $results ) ? ' hidden' : ''; ?>><?php larkline_text( 'homes.filters.homes_word', array( 'label' => 'Word after the number (several)', 'default' => 'properties' ) ); ?></span><span class="pencil-reveal" data-singular<?php echo 1 === count( $results ) ? '' : ' hidden'; ?>><?php larkline_text( 'homes.filters.home_word', array( 'label' => 'Word after the number (one)', 'default' => 'property' ) ); ?></span>
				</button>
			</div>
		</form>

		<section class="props-results" aria-labelledby="props-count">
			<div class="props-bar">
				<h2 class="pcl-title-4 pcl-heading-on-light props-count" id="props-count" aria-live="polite">
					<span data-props-count><?php echo (int) count( $results ); ?></span>
					<span data-plural<?php echo 1 === count( $results ) ? ' hidden' : ''; ?>><?php larkline_text( 'homes.filters.homes_word', array( 'label' => 'Word after the number (several)', 'default' => 'properties' ) ); ?></span><span class="pencil-reveal" data-singular<?php echo 1 === count( $results ) ? '' : ' hidden'; ?>><?php larkline_text( 'homes.filters.home_word', array( 'label' => 'Word after the number (one)', 'default' => 'property' ) ); ?></span>
				</h2>
				<button type="button" class="pcl-btn-outline props-open" aria-controls="props-filters" aria-expanded="false" data-open-filters>
					<?php larkline_text( 'homes.filters.open', array( 'label' => 'Filters button (phones)', 'default' => 'Filters' ) ); ?><span class="props-open-n" data-active-n hidden></span>
				</button>
				<div class="props-tabs" role="tablist" aria-label="<?php esc_attr_e( 'View', 'larkline-estates' ); ?>">
					<button type="button" class="props-tab" role="tab" id="props-tab-grid" aria-controls="props-grid" aria-selected="<?php echo 'grid' === $f['view'] ? 'true' : 'false'; ?>" data-view="grid">
						<svg viewBox="0 0 16 16" aria-hidden="true"><rect x="1" y="1" width="6" height="6" rx="1"/><rect x="9" y="1" width="6" height="6" rx="1"/><rect x="1" y="9" width="6" height="6" rx="1"/><rect x="9" y="9" width="6" height="6" rx="1"/></svg>
						<?php larkline_text( 'homes.view.grid', array( 'label' => 'Grid tab', 'default' => 'Grid' ) ); ?>
					</button>
					<button type="button" class="props-tab" role="tab" id="props-tab-map" aria-controls="props-map" aria-selected="<?php echo 'map' === $f['view'] ? 'true' : 'false'; ?>" data-view="map">
						<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8 0a5.5 5.5 0 0 0-5.5 5.5C2.5 10 8 16 8 16s5.5-6 5.5-10.5A5.5 5.5 0 0 0 8 0Zm0 7.8a2.3 2.3 0 1 1 0-4.6 2.3 2.3 0 0 1 0 4.6Z"/></svg>
						<?php larkline_text( 'homes.view.map', array( 'label' => 'Map tab', 'default' => 'Map' ) ); ?>
					</button>
				</div>
				<label class="props-sort">
					<span><?php larkline_text( 'homes.filters.sort_label', array( 'label' => 'Sort label', 'default' => 'Sort' ) ); ?></span>
					<select class="props-select" name="sort" form="props-filters">
						<option value="featured"<?php selected( $f['sort'], 'featured' ); ?>><?php esc_html_e( 'Featured first', 'larkline-estates' ); ?></option>
						<option value="low"<?php selected( $f['sort'], 'low' ); ?>><?php esc_html_e( 'Price, low to high', 'larkline-estates' ); ?></option>
						<option value="high"<?php selected( $f['sort'], 'high' ); ?>><?php esc_html_e( 'Price, high to low', 'larkline-estates' ); ?></option>
						<option value="beds"<?php selected( $f['sort'], 'beds' ); ?>><?php esc_html_e( 'Most bedrooms', 'larkline-estates' ); ?></option>
					</select>
				</label>
			</div>
			<div class="props-active" data-active hidden></div>

			<div id="props-grid" role="tabpanel" aria-labelledby="props-tab-grid"<?php echo 'map' === $f['view'] ? ' hidden' : ''; ?>>
				<div class="listing-grid pcl-gap-32" data-results><?php echo larkline_properties_cards( $results ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Template part output. ?></div>
				<div class="empty-card pencil-reveal" data-empty<?php echo $results ? ' hidden' : ''; ?>>
					<h3 class="pcl-title-4 pcl-heading-on-light"><?php larkline_text( 'homes.empty.title', array( 'label' => 'No results heading', 'default' => 'No properties match those filters right now.' ) ); ?></h3>
					<?php larkline_richtext( 'homes.empty.text', array( 'label' => 'No results text', 'default' => 'Try a wider price range, or call the agent for that neighbourhood. They often know about properties before they are listed.', 'class' => 'pcl-body-m pcl-body-on-light' ) ); ?>
					<a class="pcl-btn-solid" href="<?php echo esc_url( $base ); ?>" data-clear><?php larkline_text( 'homes.filters.clear', array( 'label' => 'Clear filters button', 'default' => 'Clear all' ) ); ?></a>
				</div>
			</div>

			<div id="props-map" role="tabpanel" aria-labelledby="props-tab-map"<?php echo 'map' === $f['view'] ? '' : ' hidden'; ?>>
				<div class="props-stage" data-stage>
					<div class="props-world" data-world><svg viewBox="0 0 1000 884" preserveAspectRatio="none" aria-hidden="true" data-map></svg><div data-pins></div></div>
					<div class="props-zoom">
						<button type="button" data-zoom="in" aria-label="<?php esc_attr_e( 'Zoom in', 'larkline-estates' ); ?>">+</button>
						<button type="button" data-zoom="out" aria-label="<?php esc_attr_e( 'Zoom out', 'larkline-estates' ); ?>">&minus;</button>
						<button type="button" data-zoom="all" aria-label="<?php esc_attr_e( 'Show all of Vancouver', 'larkline-estates' ); ?>"><?php esc_html_e( 'All', 'larkline-estates' ); ?></button>
					</div>
					<div class="props-pop" data-pop hidden></div>
				</div>
				<?php larkline_richtext( 'homes.map.note', array( 'label' => 'Note under the map', 'default' => 'Pins sit at the cross streets, never at a house. Drag to move around, use + and − to zoom.', 'class' => 'pcl-body-s pcl-detail-on-light props-map-note' ) ); ?>
			</div>
			<script type="application/json" data-pins-json><?php echo wp_json_encode( larkline_properties_pins( $results ) ); ?></script>
		</section>
	</div>
	<div class="props-scrim" data-scrim hidden></div>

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
