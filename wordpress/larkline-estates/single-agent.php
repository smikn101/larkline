<?php
/**
 * One agent: who they are, their streets and their homes.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$a     = larkline_agent( get_the_ID() );
	$homes = larkline_listings(
		array(
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- One agent.
				array(
					'key'   => 'listing_agent',
					'value' => $a['id'],
				),
			),
		)
	);
	$bg    = 0;
	foreach ( $a['hoods'] as $hood ) {
		$guide = larkline_guide_for_term( $hood );
		if ( $guide && has_post_thumbnail( $guide ) ) {
			$bg = get_post_thumbnail_id( $guide );
			break;
		}
	}
	?>
<main id="main">
	<section class="pcl-bg-cedar has-houses pcl-boxed-l pcl-pad-tb-64">
		<div class="agent-hero pcl-gap-40">
			<?php larkline_post_region_open( $a['id'], 'featured_image', '', 'agent-hero-photo' ); ?>
				<?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high' ) ); ?>
			<?php larkline_region_close(); ?>
			<div class="agent-hero-card pcl-flex-column pcl-gap-24 pcl-flex-justify-center">
				<p class="pcl-body-s">
					<?php
					larkline_button(
						'agent.labels.back',
						array(
							'label'   => 'Back link',
							'default' => array(
								'text' => 'Our team',
								'url'  => home_url( '/#team' ),
							),
							'class'   => 'pcl-text-link pcl-link-on-light',
						)
					);
					?>
				</p>
				<?php larkline_post_region_open( $a['id'], 'name:agent_role' ); ?>
					<p class="pcl-sub-title pcl-subtitle-on-light"><?php echo esc_html( $a['role'] ); ?></p>
				<?php larkline_region_close(); ?>
				<?php larkline_post_region_open( $a['id'], 'title' ); ?>
					<h1 class="display-title pcl-title-1 pcl-heading-on-light reveal-words"><?php the_title(); ?></h1>
				<?php larkline_region_close(); ?>
				<?php if ( $a['line'] ) : ?>
					<?php larkline_post_region_open( $a['id'], 'name:agent_line' ); ?>
						<blockquote class="agent-quote"><p class="pcl-title-4 pcl-heading-on-light pcl-use-heading-font">&ldquo;<?php echo esc_html( $a['line'] ); ?>&rdquo;</p></blockquote>
					<?php larkline_region_close(); ?>
				<?php endif; ?>
				<?php if ( $a['hoods'] ) : ?>
					<?php larkline_post_region_open( $a['id'], 'name:agent_neighbourhoods[]' ); ?>
						<div class="pills">
							<?php foreach ( $a['hoods'] as $hood ) : ?>
								<a class="pill <?php echo esc_attr( larkline_hood_class( $hood->slug ) ); ?>" href="<?php echo esc_url( larkline_hood_url( $hood ) ); ?>"><?php echo esc_html( $hood->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php larkline_region_close(); ?>
				<?php endif; ?>
				<div class="btn-row">
					<?php if ( $a['phone'] ) : ?>
						<?php larkline_post_region_open( $a['id'], 'name:agent_phone' ); ?>
							<a class="pcl-btn-solid" href="<?php echo esc_url( larkline_tel( $a['phone'] ) ); ?>"><?php larkline_text( 'global.agent.call_label', array( 'label' => 'Call link word', 'default' => 'Call' ) ); ?> <?php echo esc_html( $a['phone'] ); ?></a>
						<?php larkline_region_close(); ?>
					<?php endif; ?>
					<?php if ( $a['whatsapp'] ) : ?>
						<?php larkline_post_region_open( $a['id'], 'name:agent_whatsapp' ); ?>
							<a class="pcl-btn-outline" href="<?php echo esc_url( larkline_whatsapp( $a['whatsapp'] ) ); ?>"><?php larkline_text( 'global.agent.whatsapp_label', array( 'label' => 'WhatsApp link', 'default' => 'WhatsApp' ) ); ?> <?php echo esc_html( $a['first'] ); ?></a>
						<?php larkline_region_close(); ?>
					<?php endif; ?>
				</div>
				<?php if ( $a['email'] ) : ?>
					<?php larkline_post_region_open( $a['id'], 'name:agent_email' ); ?>
						<p class="pcl-body-s"><a class="pcl-text-link pcl-link-on-light" href="<?php echo esc_url( 'mailto:' . $a['email'] ); ?>"><?php echo esc_html( $a['email'] ); ?></a></p>
					<?php larkline_region_close(); ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( $a['hoods'] ) : ?>
	<section class="pcl-bg-harbour pcl-boxed-l pcl-pad-tb-96 pcl-flex-column pcl-gap-40">
		<div class="pcl-flex-column pcl-gap-12">
			<p class="pcl-sub-title pcl-subtitle-on-dark"><?php echo esc_html( $a['first'] ); ?> <?php larkline_text( 'agent.streets.subtitle', array( 'label' => 'Words after the agent name', 'default' => 'knows these streets' ) ); ?></p>
			<h2 class="display-title pcl-title-2 pcl-heading-on-dark reveal-words on-scroll"><?php larkline_text( 'agent.streets.title', array( 'label' => 'Streets heading', 'default' => 'The neighbourhoods I know best' ) ); ?></h2>
			<?php larkline_accent( 'agent.streets.accent', 'know' ); ?>
		</div>
		<div class="tile-grid pcl-gap-24">
			<?php
			foreach ( $a['hoods'] as $hood ) {
				$guide = larkline_guide_for_term( $hood );
				get_template_part(
					'template-parts/components/tile',
					null,
					$guide ? array( 'page_id' => $guide->ID, 'show_agent' => false ) : array( 'term' => $hood )
				);
			}
			?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $homes ) : ?>
	<section class="pcl-bg-sage pcl-boxed-l pcl-pad-tb-96 pcl-flex-column pcl-gap-40">
		<div class="pcl-flex-row pcl-flex-justify-between pcl-flex-align-end pcl-flex-wrap pcl-gap-20">
			<div class="pcl-flex-column pcl-gap-12">
				<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'agent.homes.subtitle', array( 'label' => 'Homes label', 'default' => 'Properties' ) ); ?></p>
				<h2 class="display-title pcl-title-2 pcl-heading-on-light"><?php larkline_text( 'agent.homes.title', array( 'label' => 'Words before the agent name', 'default' => 'Properties with' ) ); ?> <?php echo esc_html( $a['first'] ); ?></h2>
				<?php larkline_accent_word( $a['first'] ); ?>
			</div>
			<a class="pcl-text-link pcl-link-on-light arrow" href="<?php echo esc_url( add_query_arg( 'agent', get_post_field( 'post_name', $a['id'] ), larkline_page_url( 'properties' ) ) ); ?>"><?php larkline_text( 'agent.homes.link', array( 'label' => 'All homes link', 'default' => 'See them on the properties page' ) ); ?></a>
		</div>
		<div class="grid-3 pcl-gap-32">
			<?php
			foreach ( $homes as $home ) {
				get_template_part( 'template-parts/components/listing-card', null, array( 'id' => $home->ID ) );
			}
			?>
		</div>
	</section>
	<?php endif; ?>

	<?php
	get_template_part(
		'template-parts/components/cta-band',
		null,
		array(
			'prefix'   => 'agent.cta.',
			'scope'    => 'page',
			'defaults' => array(
				'subtitle' => 'Thinking of selling?',
				'title'    => 'Ask the agent for your street what your home is worth.',
				'intro'    => 'Three short steps, and your request goes straight to the right person.',
				'image'    => $bg ? $bg : larkline_media( 'gastown' ),
			),
		)
	);
	?>
</main>
	<?php
endwhile;

get_footer();
