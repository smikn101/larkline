<?php
/**
 * Category, tag, author and date archives of the journal.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<section class="pcl-bg-light-1 pcl-boxed-l pcl-pad-tb-80 pcl-flex-column pcl-gap-40">
		<div class="pcl-flex-column pcl-gap-12">
			<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'archive.subtitle', array( 'label' => 'Archive label', 'default' => 'Journal' ) ); ?></p>
			<h1 class="display-title pcl-title-1 pcl-heading-on-light"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		</div>
		<?php if ( have_posts() ) : ?>
			<div class="grid-2 pcl-gap-40">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/components/article-card', null, array( 'id' => get_the_ID(), 'heading' => 'h2' ) );
				}
				?>
			</div>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php else : ?>
			<div class="empty-card">
				<p class="pcl-title-5 pcl-heading-on-light pcl-use-heading-font"><?php larkline_text( 'journal.empty.title', array( 'label' => 'No articles heading', 'default' => 'No articles yet.' ) ); ?></p>
			</div>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
