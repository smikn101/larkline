<?php
/**
 * One listing. Every value belongs to the listing post; the words around them are Pencilino fields.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$l      = larkline_listing( get_the_ID() );
	$agent  = $l['agent'] ? larkline_agent( $l['agent'] ) : null;
	$guide  = larkline_guide_for_term( $l['hood'] );
	$images = array_slice( array_merge( has_post_thumbnail() ? array( get_post_thumbnail_id() ) : array(), $l['gallery'] ), 0, 5 );
	$more   = $agent ? larkline_listings(
		array(
			'posts_per_page' => 2,
			'post__not_in'   => array( get_the_ID() ),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Three posts.
				array(
					'key'   => 'listing_agent',
					'value' => $agent['id'],
				),
			),
		)
	) : array();
	?>
<main id="main">
	<section class="hood-band has-grid <?php echo esc_attr( $l['hood'] ? larkline_hood_class( $l['hood']->slug ) : '' ); ?> pcl-boxed-l pcl-pad-tb-48 pcl-flex-column pcl-gap-24">
		<p class="pcl-body-s">
			<?php
			larkline_button(
				'listing.labels.back',
				array(
					'label'   => 'Back link',
					'default' => array(
						'text' => 'Back to all properties',
						'url'  => larkline_page_url( 'properties' ),
					),
					'class'   => 'pcl-text-link on-hood-link',
				)
			);
			?>
		</p>
		<?php if ( $images ) : ?>
			<?php larkline_post_region_open( get_the_ID(), 'featured_image,name:listing_gallery', __( 'Photos: the featured image and the gallery', 'larkline-estates' ) ); ?>
				<div class="gallery gallery--<?php echo (int) count( $images ); ?>">
					<?php foreach ( $images as $i => $image_id ) : ?>
						<div class="gallery-item"><?php echo wp_get_attachment_image( $image_id, 0 === $i ? 'full' : 'large', false, 0 === $i ? array( 'fetchpriority' => 'high' ) : array( 'loading' => 'lazy' ) ); ?></div>
					<?php endforeach; ?>
				</div>
			<?php larkline_region_close(); ?>
		<?php endif; ?>
	</section>

	<section class="pcl-bg-light-1 pcl-boxed-l pcl-pad-tb-48">
		<div class="split pcl-gap-40">
			<div class="pcl-flex-column pcl-gap-40">
				<div class="pcl-flex-column pcl-gap-12 pcl-flex-align-start">
					<?php larkline_post_region_open( get_the_ID(), 'name:listing_status' ); ?>
						<span class="<?php echo esc_attr( larkline_status_class( $l['status'] ) ); ?>"><?php echo esc_html( $l['status'] ); ?></span>
					<?php larkline_region_close(); ?>
					<?php larkline_post_region_open( get_the_ID(), 'title' ); ?>
						<h1 class="display-title pcl-title-1 pcl-heading-on-light reveal-words"><?php the_title(); ?></h1>
					<?php larkline_region_close(); ?>
					<?php larkline_post_region_open( get_the_ID(), 'name:listing_cross_streets,name:listing_neighbourhood' ); ?>
						<p class="pcl-body-m pcl-detail-on-light"><?php echo esc_html( $l['cross'] . ( $l['hood'] ? ', ' . $l['hood']->name : '' ) ); ?></p>
					<?php larkline_region_close(); ?>
					<?php larkline_post_region_open( get_the_ID(), 'name:listing_price' ); ?>
						<p class="pcl-title-3 pcl-heading-on-light pcl-use-heading-font tabular"><?php echo esc_html( larkline_price( $l['price'] ) ); ?></p>
					<?php larkline_region_close(); ?>
				</div>

				<div class="facts">
					<?php
					$facts = array(
						'beds'  => array( 'name:listing_beds', $l['beds'], 'Bedrooms' ),
						'baths' => array( 'name:listing_baths', $l['baths'], 'Bathrooms' ),
						'sqft'  => array( 'name:listing_sqft', number_format_i18n( $l['sqft'] ), 'Square feet' ),
						'type'  => array( 'name:listing_home_type', $l['type'] ? $l['type']->name : '', 'Home type' ),
					);
					foreach ( $facts as $key => $fact ) :
						?>
						<div class="pcl-pad-tb-20 pcl-flex-column pcl-gap-4">
							<?php larkline_post_region_open( get_the_ID(), $fact[0] ); ?>
								<p class="pcl-title-5 pcl-heading-on-light pcl-use-heading-font"><?php echo esc_html( $fact[1] ); ?></p>
							<?php larkline_region_close(); ?>
							<p class="pcl-body-s pcl-detail-on-light"><?php larkline_text( "listing.labels.{$key}", array( 'label' => $fact[2] . ' label', 'default' => $fact[2] ) ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="pcl-flex-column pcl-gap-16">
					<h2 class="pcl-title-4 pcl-heading-on-light"><?php larkline_text( 'listing.labels.about', array( 'label' => 'Description heading', 'default' => 'About this property' ) ); ?></h2>
					<?php larkline_post_region_open( get_the_ID(), 'content' ); ?>
						<div class="prose pcl-body-l pcl-body-on-light"><?php the_content(); ?></div>
					<?php larkline_region_close(); ?>
				</div>

				<div class="pcl-flex-column pcl-gap-16">
					<h2 class="pcl-title-4 pcl-heading-on-light"><?php larkline_text( 'listing.labels.glance', array( 'label' => 'Summary heading', 'default' => 'At a glance' ) ); ?></h2>
					<dl class="glance pcl-body-m">
						<?php
						$glance = array(
							'hood'   => array( 'Neighbourhood', 'name:listing_neighbourhood', $l['hood'] ? $l['hood']->name : '' ),
							'cross'  => array( 'Cross streets', 'name:listing_cross_streets', $l['cross'] ),
							'type'   => array( 'Home type', 'name:listing_home_type', $l['type'] ? $l['type']->name : '' ),
							'size'   => array( 'Size', 'name:listing_sqft', number_format_i18n( $l['sqft'] ) ),
							'status' => array( 'Status', 'name:listing_status', $l['status'] ),
							'agent'  => array( 'Your agent', 'name:listing_agent', $agent ? $agent['name'] : '' ),
						);
						foreach ( $glance as $key => $row ) :
							?>
							<dt><?php larkline_text( "listing.glance.{$key}", array( 'label' => $row[0] . ' label', 'default' => $row[0] ) ); ?></dt>
							<dd class="pcl-heading-on-light"><?php larkline_post_region_open( get_the_ID(), $row[1] ); ?><?php echo esc_html( $row[2] ); ?><?php if ( 'size' === $key && $row[2] ) : ?> <?php larkline_text( 'global.units.sqft', array( 'label' => 'Unit: square feet', 'default' => 'sq ft' ) ); ?><?php endif; ?><?php larkline_region_close(); ?></dd>
						<?php endforeach; ?>
					</dl>
				</div>
			</div>
			<?php if ( $agent ) : ?>
				<?php get_template_part( 'template-parts/components/agent-aside', null, array( 'id' => $agent['id'], 'area' => $l['hood'] ? $l['hood']->name : '' ) ); ?>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $guide ) : ?>
	<section class="hood-tint <?php echo esc_attr( $l['hood'] ? larkline_hood_class( $l['hood']->slug ) : '' ); ?> pcl-boxed-l pcl-pad-tb-96">
		<div class="hood pcl-gap-40">
			<?php larkline_post_region_open( $guide->ID, 'featured_image', '', 'hood-photo' ); ?>
				<?php echo get_the_post_thumbnail( $guide->ID, 'large', array( 'loading' => 'lazy' ) ); ?>
			<?php larkline_region_close(); ?>
			<div class="pcl-flex-column pcl-gap-16">
				<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'listing.hood.subtitle', array( 'label' => 'Neighbourhood label', 'default' => 'The neighbourhood' ) ); ?></p>
				<h2 class="display-title pcl-title-2 pcl-heading-on-light"><?php larkline_text( 'listing.hood.title_prefix', array( 'label' => 'Word before the neighbourhood name', 'default' => 'Living in' ) ); ?> <?php echo esc_html( get_the_title( $guide ) ); ?></h2>
				<?php larkline_accent_word( get_the_title( $guide ) ); ?>
				<?php if ( has_excerpt( $guide->ID ) ) : ?>
					<?php larkline_post_region_open( $guide->ID, 'excerpt' ); ?>
						<p class="pcl-body-l pcl-body-on-light"><?php echo esc_html( get_the_excerpt( $guide ) ); ?></p>
					<?php larkline_region_close(); ?>
				<?php endif; ?>
				<p><a class="pcl-text-link pcl-link-on-light arrow" href="<?php echo esc_url( get_permalink( $guide ) ); ?>"><?php larkline_text( 'listing.hood.link', array( 'label' => 'Guide link', 'default' => 'Read the neighbourhood guide' ) ); ?></a></p>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $more ) : ?>
	<section class="pcl-bg-light-1 has-houses pcl-boxed-l pcl-pad-tb-96 pcl-flex-column pcl-gap-40">
		<div class="pcl-flex-column pcl-gap-12">
			<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'listing.more.subtitle', array( 'label' => 'More properties label', 'default' => 'Same agent' ) ); ?></p>
			<h2 class="display-title pcl-title-2 pcl-heading-on-light"><?php larkline_text( 'listing.more.title', array( 'label' => 'Words before the agent name', 'default' => 'More properties with' ) ); ?> <?php echo esc_html( $agent['first'] ); ?></h2>
			<?php larkline_accent_word( $agent['first'] ); ?>
		</div>
		<div class="grid-3 pcl-gap-32">
			<?php
			foreach ( $more as $item ) {
				get_template_part( 'template-parts/components/listing-card', null, array( 'id' => $item->ID ) );
			}
			get_template_part( 'template-parts/components/agent-promo', null, array( 'id' => $agent['id'] ) );
			?>
		</div>
	</section>
	<?php endif; ?>

	<?php
	get_template_part(
		'template-parts/components/cta-band',
		null,
		array(
			'prefix'   => 'listing.cta.',
			'defaults' => array(
				'subtitle' => 'Own a home nearby?',
				'title'    => 'The agent for this street can tell you what yours is worth.',
				'intro'    => 'Three short steps, and your request goes straight to the right person.',
				'image'    => larkline_media( 'gastown' ),
			),
		)
	);
	?>
</main>

	<?php if ( $agent ) : ?>
	<div class="mobile-bar">
		<?php if ( $agent['phone'] ) : ?>
			<a class="pcl-btn-solid" href="<?php echo esc_url( larkline_tel( $agent['phone'] ) ); ?>"><?php larkline_text( 'global.agent.call_label', array( 'label' => 'Call link word', 'default' => 'Call' ) ); ?> <?php echo esc_html( $agent['first'] ); ?></a>
		<?php endif; ?>
		<?php if ( $agent['whatsapp'] ) : ?>
			<a class="pcl-btn-outline" href="<?php echo esc_url( larkline_whatsapp( $agent['whatsapp'] ) ); ?>"><?php larkline_text( 'global.agent.whatsapp_label', array( 'label' => 'WhatsApp link', 'default' => 'WhatsApp' ) ); ?></a>
		<?php endif; ?>
	</div>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
