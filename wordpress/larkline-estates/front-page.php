<?php
/**
 * The homepage.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

$homes_url   = larkline_page_url( 'properties' );
$journal_url = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
?>
<main id="main">

<section class="pcl-bg-light-1 pcl-boxed-l pcl-pad-tb-48">
	<div class="hero-grid">
		<figure class="hero-photo">
			<?php
			larkline_image(
				'home.hero.image',
				array(
					'label'           => 'Hero photo',
					'default'         => larkline_media( 'gastown' ),
					'size'            => 'full',
					'aspect_ratio'    => '3/2',
					'object_fit'      => 'cover',
					'object_position' => '50% 60%',
					'fetchpriority'   => 'high',
				)
			);
			?>
			<figcaption class="photo-badge pcl-badge-4"><?php larkline_text( 'home.hero.caption', array( 'label' => 'Hero photo caption', 'default' => 'Water Street, Gastown' ) ); ?></figcaption>
		</figure>
		<div class="hero-panel">
			<h1 class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'home.hero.subtitle', array( 'label' => 'Hero label (the page heading for search engines)', 'default' => 'Vancouver real estate agents' ) ); ?></h1>
			<p class="display-title pcl-title-1 pcl-heading-on-light reveal-words"><?php larkline_text( 'home.hero.title', array( 'label' => 'Hero heading', 'default' => 'One agent, from the first coffee to the closing.', 'max_length' => 80 ) ); ?></p>
			<?php larkline_accent( 'home.hero.accent', 'first' ); ?>
			<?php
			larkline_richtext(
				'home.hero.intro',
				array(
					'label'   => 'Hero intro',
					'default' => 'We take on fewer clients on purpose. The agent you meet first stays with you until your home is sold or bought.',
					'class'   => 'pcl-body-l pcl-body-on-light',
				)
			);
			larkline_button(
				'home.hero.browse',
				array(
					'label'   => 'Hero link',
					'default' => array(
						'text' => 'Browse properties',
						'url'  => $homes_url,
					),
					'class'   => 'pcl-text-link pcl-link-on-light',
				)
			);
			?>
		</div>
		<div class="hero-cta">
			<p class="pcl-title-5 pcl-heading-on-dark pcl-use-heading-font"><?php larkline_text( 'home.hero.cta_title', array( 'label' => 'Selling box heading', 'default' => 'Thinking of selling?' ) ); ?></p>
			<?php
			larkline_richtext(
				'home.hero.cta_text',
				array(
					'label'   => 'Selling box text',
					'default' => 'Tell us about your home and the agent for your neighbourhood will get back to you.',
					'class'   => 'pcl-body-s pcl-body-on-dark',
				)
			);
			larkline_button(
				'home.hero.cta_button',
				array(
					'label'   => 'Selling box button',
					'default' => array(
						'text' => 'Request a free valuation',
						'url'  => '#valuation',
					),
					'class'   => 'pcl-btn-solid-on-dark arrow',
				)
			);
			?>
		</div>
	</div>
</section>

<section id="numbers" class="pcl-bg-harbour has-grid pcl-boxed-l pcl-pad-tb-80" aria-label="<?php esc_attr_e( 'Larkline in numbers', 'larkline-estates' ); ?>">
	<div class="stats pcl-pad-tb-48 pcl-text-center pcl-gap-24">
		<?php
		$stats = array(
			1 => array( '9', 'Years in Vancouver', 'Claire started Larkline about nine years ago.' ),
			2 => array( '4', 'Agents', 'Each with their own neighbourhoods.' ),
			3 => array( '12', 'Neighbourhoods', 'From Gastown lofts to West End condos.' ),
			4 => array( '1', 'Agent per client', 'From the first coffee to the closing.' ),
		);
		foreach ( $stats as $n => $stat ) :
			?>
			<div class="pcl-flex-column pcl-flex-align-center pcl-gap-8 pcl-pad-lr-16">
				<p class="pcl-title-1 pcl-heading-on-dark pcl-use-heading-font tabular" data-count><?php larkline_text( "home.stats.{$n}_number", array( 'label' => "Number {$n}", 'default' => $stat[0], 'max_length' => 6 ) ); ?></p>
				<p class="pcl-body-m pcl-heading-on-dark"><?php larkline_text( "home.stats.{$n}_label", array( 'label' => "Number {$n} label", 'default' => $stat[1] ) ); ?></p>
				<p class="pcl-body-s pcl-detail-on-dark"><?php larkline_text( "home.stats.{$n}_detail", array( 'label' => "Number {$n} detail", 'default' => $stat[2] ) ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<?php get_template_part( 'template-parts/components/name-strip' ); ?>

<section class="office-section pcl-bg-cedar pcl-boxed-l pcl-pad-tb-48">
	<div class="office">
		<div class="office-frame wipe">
			<?php
			larkline_image(
				'home.office.image',
				array(
					'label'           => 'Office photo',
					'default'         => larkline_media( 'office' ),
					'size'            => 'full',
					'aspect_ratio'    => '21/9',
					'object_fit'      => 'cover',
					'object_position' => '50% 40%',
					'loading'         => 'lazy',
				)
			);
			?>
		</div>
		<div class="office-card rise-in">
			<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'home.office.subtitle', array( 'label' => 'Office label', 'default' => 'Small on purpose' ) ); ?></p>
			<h2 class="display-title pcl-title-3 pcl-heading-on-light"><?php larkline_text( 'home.office.title', array( 'label' => 'Office heading', 'default' => 'Clients should not be passed around.' ) ); ?></h2>
			<?php larkline_accent( 'home.office.accent', 'passed' ); ?>
			<?php
			larkline_richtext(
				'home.office.text',
				array(
					'label'   => 'Office text',
					'default' => 'Claire Morgan left a big firm for exactly that reason. At Larkline, one agent guides you from the first conversation to the closing, and we take on fewer clients so we can really do it.',
					'class'   => 'pcl-body-m pcl-body-on-light',
				)
			);
			?>
		</div>
	</div>
</section>

<?php
$home_listings = larkline_listings(
	array(
		'posts_per_page' => 7,
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Small, fixed list.
			array(
				'key'   => 'listing_on_home',
				'value' => '1',
			),
		),
	)
);
if ( $home_listings ) :
	?>
<section id="homes" class="pcl-bg-blossom pcl-boxed-l pcl-pad-tb-128 pcl-flex-column pcl-gap-40">
	<?php
	get_template_part(
		'template-parts/components/section-head',
		null,
		array(
			'prefix'   => 'home.homes.',
			'subtitle' => 'Properties',
			'title'    => 'Properties our agents are selling now',
			'accent'   => 'selling',
			'link'     => array(
				'text' => 'See all 12 properties',
				'url'  => $homes_url,
			),
		)
	);
	?>
	<div class="listing-grid pcl-gap-32">
		<?php
		foreach ( $home_listings as $listing ) {
			get_template_part(
				'template-parts/components/listing-card',
				null,
				array(
					'id'      => $listing->ID,
					'variant' => get_post_meta( $listing->ID, 'listing_featured', true ) ? 'feature' : 'regular',
				)
			);
		}
		?>
	</div>
</section>
<?php endif; ?>

<?php $guides = larkline_guides(); ?>
<?php if ( $guides ) : ?>
<section id="streets" class="streets-pin pcl-bg-harbour" data-pin>
	<div class="streets-sticky pcl-boxed-l pcl-pad-tb-96 pcl-flex-column pcl-gap-40">
		<?php
		ob_start();
		?>
		<div class="rail-controls">
			<button type="button" class="rail-btn" data-rail-prev aria-label="<?php esc_attr_e( 'Previous neighbourhoods', 'larkline-estates' ); ?>">&#8592;</button>
			<button type="button" class="rail-btn" data-rail-next aria-label="<?php esc_attr_e( 'Next neighbourhoods', 'larkline-estates' ); ?>">&#8594;</button>
		</div>
		<?php
		$controls = ob_get_clean();
		get_template_part(
			'template-parts/components/section-head',
			null,
			array(
				'prefix'   => 'home.streets.',
				'subtitle' => 'Streets we know',
				'title'    => 'Choose the street, then the home.',
				'accent'   => 'street,',
				'right'    => $controls,
				'tone'     => 'dark',
				'coords'   => true,
			)
		);
		?>
		<div class="rail" data-rail>
			<?php
			foreach ( $guides as $guide ) {
				get_template_part( 'template-parts/components/tile', null, array( 'page_id' => $guide->ID ) );
			}
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="scrub pcl-bg-dark-1" data-scrub aria-label="<?php esc_attr_e( 'Why Larkline', 'larkline-estates' ); ?>">
	<div class="scrub-sticky">
		<div class="scrub-poster">
			<?php
			larkline_image(
				'home.why.poster',
				array(
					'label'        => 'Video still (shown before the video loads and with reduced motion)',
					'default'      => larkline_media( 'poster' ),
					'size'         => 'full',
					'aspect_ratio' => '16/9',
					'object_fit'   => 'cover',
					'loading'      => 'lazy',
				)
			);
			?>
		</div>
		<?php
		$video_id  = (int) get_theme_mod( 'larkline_scrub_video', larkline_media( 'video' ) );
		$video_url = $video_id ? wp_get_attachment_url( $video_id ) : '';
		if ( $video_url ) :
			larkline_region_open( 'wordpress', admin_url( 'customize.php?autofocus[control]=larkline_scrub_video' ), 'name:larkline_scrub_video', __( 'Video: change it in Appearance > Customize > Homepage video', 'larkline-estates' ) );
			?>
			<video class="scrub-video" muted playsinline preload="metadata" data-src="<?php echo esc_url( $video_url ); ?>" aria-hidden="true"></video>
			<?php
			larkline_region_close();
		endif;
		?>
		<div class="scrub-shade" aria-hidden="true"></div>
		<div class="scrub-bar" aria-hidden="true"><span></span></div>
		<ol class="scrub-captions pcl-boxed-l">
			<?php
			$captions = array(
				1 => array( '0.04', '0.34', 'Why Larkline', 'We are small on purpose.', 'Claire Morgan, four agents and Dana in the office on Water Street.' ),
				2 => array( '0.36', '0.64', 'One agent', 'One agent stays with you from the first coffee to the closing.', 'We take on fewer clients so we can really guide them.' ),
				3 => array( '0.66', '1.01', 'In Claire\'s words', '“That is not how we work. We know the streets and help people make a decision.”', 'Claire Morgan, managing director' ),
			);
			foreach ( $captions as $n => $c ) :
				?>
				<li class="scrub-caption" data-from="<?php echo esc_attr( $c[0] ); ?>" data-to="<?php echo esc_attr( $c[1] ); ?>">
					<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( "home.why.{$n}_subtitle", array( 'label' => "Caption {$n} label", 'default' => $c[2] ) ); ?></p>
					<p class="pcl-title-1 pcl-heading-on-dark pcl-use-heading-font reveal-words"><?php larkline_text( "home.why.{$n}_title", array( 'label' => "Caption {$n} heading", 'default' => $c[3], 'max_length' => 120 ) ); ?></p>
					<?php larkline_richtext( "home.why.{$n}_text", array( 'label' => "Caption {$n} text", 'default' => $c[4], 'class' => 'pcl-body-l pcl-body-on-dark' ) ); ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php $agents = larkline_agents(); ?>
<?php if ( $agents ) : ?>
<section id="team" class="pcl-bg-cedar has-houses pcl-boxed-l pcl-pad-tb-128 pcl-flex-column pcl-gap-40">
	<?php
	get_template_part(
		'template-parts/components/section-head',
		null,
		array(
			'prefix'   => 'home.team.',
			'subtitle' => 'Our team',
			'title'    => 'Call the agent who knows your street.',
			'accent'   => 'knows',
			'tone'     => 'dark',
			'coords'   => true,
		)
	);
	?>
	<div class="team pcl-gap-24">
		<?php
		foreach ( $agents as $agent ) {
			get_template_part( 'template-parts/components/agent-card', null, array( 'id' => $agent->ID, 'tone' => 'dark' ) );
		}
		?>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/valuation' ); ?>

<?php
$latest = get_posts( array( 'posts_per_page' => 3 ) );
if ( $latest ) :
	?>
<section id="journal" class="pcl-bg-sage pcl-boxed-l pcl-pad-tb-128 pcl-flex-column pcl-gap-40">
	<?php
	get_template_part(
		'template-parts/components/section-head',
		null,
		array(
			'prefix'   => 'home.journal.',
			'subtitle' => 'Journal',
			'title'    => 'Advice from agents who live here',
			'accent'   => 'live',
			'link'     => array(
				'text' => 'All articles',
				'url'  => $journal_url,
			),
		)
	);
	?>
	<div class="journal-wrap pcl-gap-40">
		<div class="journal-preview" aria-hidden="true">
			<?php
			foreach ( $latest as $i => $post_item ) {
				echo get_the_post_thumbnail( $post_item->ID, 'large', array( 'class' => 0 === $i ? 'is-active' : '', 'alt' => '', 'loading' => 'lazy' ) );
			}
			?>
		</div>
		<div class="journal-list">
			<?php foreach ( $latest as $i => $post_item ) : ?>
				<?php $cats = get_the_category( $post_item->ID ); ?>
				<a class="journal-row" href="<?php echo esc_url( get_permalink( $post_item ) ); ?>" data-preview="<?php echo (int) $i; ?>">
					<span class="journal-num pcl-title-5 pcl-detail-on-light pcl-use-heading-font"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<span class="journal-thumb"><?php echo get_the_post_thumbnail( $post_item->ID, 'medium', array( 'alt' => '', 'loading' => 'lazy' ) ); ?></span>
					<div class="pcl-flex-column pcl-gap-8">
						<?php if ( $cats ) : ?>
							<span class="pcl-body-s pcl-detail-on-light"><?php echo esc_html( $cats[0]->name ); ?></span>
						<?php endif; ?>
						<?php larkline_post_region_open( $post_item->ID, 'title' ); ?>
							<h3 class="pcl-title-4 pcl-heading-on-light"><span class="listing-name"><?php echo esc_html( get_the_title( $post_item ) ); ?></span></h3>
						<?php larkline_region_close(); ?>
					</div>
					<span class="journal-read pcl-text-link pcl-link-on-light"><?php larkline_text( 'home.journal.read_label', array( 'label' => 'Read link', 'default' => 'Read' ) ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

</main>
<?php
get_footer();
