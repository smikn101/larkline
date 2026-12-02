<?php
/**
 * Fallback template. The homepage, journal, pages, listings and agents all have their own templates.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<section class="pcl-bg-light-1 pcl-boxed-l pcl-pad-tb-80 pcl-flex-column pcl-gap-40">
		<h1 class="display-title pcl-title-1 pcl-heading-on-light"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<div class="result-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<a class="result-item" href="<?php the_permalink(); ?>"><h2 class="pcl-title-5 pcl-heading-on-light"><span class="listing-name"><?php the_title(); ?></span></h2></a>
				<?php endwhile; ?>
			</div>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
