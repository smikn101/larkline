<?php
/**
 * A plain page written in the block editor, such as the privacy policy.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
<main id="main">
	<article class="pcl-bg-light-1 pcl-boxed-s pcl-pad-tb-80 pcl-flex-column pcl-gap-32">
		<?php larkline_post_region_open( get_the_ID(), 'title' ); ?>
			<h1 class="display-title pcl-title-1 pcl-heading-on-light"><?php the_title(); ?></h1>
		<?php larkline_region_close(); ?>
		<?php larkline_post_region_open( get_the_ID(), 'content' ); ?>
			<div class="prose pcl-body-m pcl-body-on-light"><?php the_content(); ?></div>
		<?php larkline_region_close(); ?>
	</article>
</main>
	<?php
endwhile;

get_footer();
