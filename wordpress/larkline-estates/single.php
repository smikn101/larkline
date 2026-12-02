<?php
/**
 * One journal article. The article itself is written in the block editor.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$cats   = get_the_category();
	$hoods  = taxonomy_exists( 'neighbourhood' ) ? get_the_terms( get_the_ID(), 'neighbourhood' ) : false;
	$agents = array();
	if ( $hoods && ! is_wp_error( $hoods ) && larkline_has_agents() ) {
		$agents = get_posts(
			array(
				'post_type'      => 'agent',
				'posts_per_page' => 4,
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Few posts.
					array(
						'taxonomy' => 'neighbourhood',
						'terms'    => wp_list_pluck( $hoods, 'term_id' ),
					),
				),
			)
		);
	}
	$related = get_posts(
		array(
			'posts_per_page' => 2,
			'post__not_in'   => array( get_the_ID() ),
		)
	);
	?>
<main id="main">
	<article>
		<?php
		get_template_part(
			'template-parts/components/page-hero',
			null,
			array(
				'band'     => 'pcl-bg-harbour-2 has-grid',
				'post_id'  => get_the_ID(),
				'subtitle' => $cats ? esc_html( $cats[0]->name ) : '',
				'position' => '50% 40%',
			)
		);
		?>
		<?php larkline_post_region_open( get_the_ID(), 'content', '', 'pcl-bg-light-1 pcl-boxed-s pcl-pad-tb-80' ); ?>
			<div class="prose pcl-body-l pcl-body-on-light"><?php the_content(); ?></div>
		<?php larkline_region_close(); ?>
	</article>

	<?php if ( $agents ) : ?>
	<section class="pcl-bg-cedar has-houses pcl-boxed-s pcl-pad-tb-80 pcl-flex-column pcl-gap-24">
		<h2 class="display-title pcl-title-3 pcl-heading-on-dark"><?php larkline_text( 'article.agents.title', array( 'label' => 'Agents heading', 'default' => 'Talk to the agent for each neighbourhood' ) ); ?></h2>
		<?php larkline_accent( 'article.agents.accent', 'each' ); ?>
		<div class="grid-2 pcl-gap-16">
			<?php
			foreach ( $agents as $agent ) {
				$a     = larkline_agent( $agent->ID );
				$names = array();
				foreach ( $a['hoods'] as $h ) {
					if ( in_array( $h->term_id, wp_list_pluck( $hoods, 'term_id' ), true ) ) {
						$names[] = $h->name;
					}
				}
				get_template_part( 'template-parts/components/agent-aside', null, array( 'id' => $agent->ID, 'area' => implode( ', ', $names ) ) );
			}
			?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $related ) : ?>
	<section class="pcl-bg-sage pcl-boxed-l pcl-pad-tb-96 pcl-flex-column pcl-gap-40">
		<?php
		get_template_part(
			'template-parts/components/section-head',
			null,
			array(
				'prefix'   => 'article.more.',
				'subtitle' => 'Keep reading',
				'title'    => 'More from the journal',
				'accent'   => 'journal',
				'link'     => array(
					'text' => 'All articles',
					'url'  => get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' ),
				),
			)
		);
		?>
		<div class="grid-2 pcl-gap-40">
			<?php
			foreach ( $related as $item ) {
				get_template_part( 'template-parts/components/article-card', null, array( 'id' => $item->ID ) );
			}
			?>
		</div>
	</section>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
