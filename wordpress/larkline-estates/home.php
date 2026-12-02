<?php
/**
 * The journal: the blog index, shown on the Journal page.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/components/page-hero',
		null,
		array(
			'band'     => 'pcl-bg-rose has-houses',
			'prefix'   => 'journal.hero.',
			'position' => '50% 45%',
			'defaults' => array(
				'caption'  => 'Strathcona',
				'subtitle' => 'Journal',
				'title'    => 'Advice from agents who live here.',
				'accent'   => 'live',
				'intro'    => 'Notes on buying, selling and choosing a neighbourhood, written by the people who walk these streets every week.',
				'image'    => larkline_media( 'strathcona' ),
			),
		)
	);
	?>

	<?php if ( have_posts() ) : ?>
		<?php
		$first = true;
		$rest  = array();
		while ( have_posts() ) {
			the_post();
			if ( $first && ! is_paged() ) {
				$feature = get_the_ID();
				$first   = false;
				continue;
			}
			$rest[] = get_the_ID();
		}
		?>
		<?php if ( ! empty( $feature ) ) : ?>
			<section class="pcl-bg-blossom pcl-boxed-l pcl-pad-tb-48">
				<?php get_template_part( 'template-parts/components/article-card', null, array( 'id' => $feature, 'variant' => 'feature', 'heading' => 'h2' ) ); ?>
			</section>
		<?php endif; ?>
		<?php if ( $rest ) : ?>
			<section class="pcl-bg-light-1 has-houses pcl-boxed-l pcl-pad-tb-80 pcl-flex-column pcl-gap-40">
				<h2 class="visually-hidden"><?php larkline_text( 'journal.list.heading', array( 'label' => 'Heading for screen readers above the list', 'default' => 'More articles' ) ); ?></h2>
				<div class="grid-2 pcl-gap-40">
					<?php
					foreach ( $rest as $post_id ) {
						get_template_part( 'template-parts/components/article-card', null, array( 'id' => $post_id ) );
					}
					?>
				</div>
				<?php get_template_part( 'template-parts/pagination' ); ?>
			</section>
		<?php endif; ?>
	<?php else : ?>
		<section class="pcl-bg-light-1 pcl-boxed-m pcl-pad-tb-80">
			<div class="empty-card">
				<p class="pcl-title-5 pcl-heading-on-light pcl-use-heading-font"><?php larkline_text( 'journal.empty.title', array( 'label' => 'No articles heading', 'default' => 'No articles yet.' ) ); ?></p>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
