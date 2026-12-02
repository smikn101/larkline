<?php
/**
 * Search results.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<section class="pcl-bg-light-1 pcl-boxed-m pcl-pad-tb-80 pcl-flex-column pcl-gap-32">
		<div class="pcl-flex-column pcl-gap-12">
			<p class="pcl-sub-title pcl-subtitle-on-light"><?php larkline_text( 'search.subtitle', array( 'label' => 'Search label', 'default' => 'Search' ) ); ?></p>
			<h1 class="display-title pcl-title-2 pcl-heading-on-light"><?php larkline_text( 'search.title', array( 'label' => 'Search heading', 'default' => 'Results for' ) ); ?> &ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;</h1>
		</div>
		<?php get_search_form(); ?>
		<?php if ( have_posts() ) : ?>
			<div class="result-list">
				<?php
				while ( have_posts() ) :
					the_post();
					$type = get_post_type_object( get_post_type() );
					?>
					<a class="result-item" href="<?php the_permalink(); ?>">
						<span class="pcl-body-s pcl-detail-on-light"><?php echo esc_html( $type ? $type->labels->singular_name : '' ); ?></span>
						<h2 class="pcl-title-5 pcl-heading-on-light"><span class="listing-name"><?php the_title(); ?></span></h2>
					</a>
				<?php endwhile; ?>
			</div>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php else : ?>
			<div class="empty-card">
				<p class="pcl-title-5 pcl-heading-on-light pcl-use-heading-font"><?php larkline_text( 'search.empty.title', array( 'label' => 'No results heading', 'default' => 'Nothing found.' ) ); ?></p>
				<?php larkline_richtext( 'search.empty.text', array( 'label' => 'No results text', 'default' => 'Try another word, or browse the properties and neighbourhood guides.', 'class' => 'pcl-body-m pcl-body-on-light' ) ); ?>
			</div>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
