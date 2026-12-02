<?php
/**
 * A dark card that introduces an agent, used next to their homes. The whole card opens the agent page.
 *
 * @package Larkline_Estates
 * @var array $args { id: int }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args( $args, array( 'id' => 0 ) );
if ( ! $args['id'] ) {
	return;
}
$a = larkline_agent( $args['id'] );
?>
<article class="agent-promo pcl-bg-cedar">
	<?php larkline_post_region_open( $a['id'], 'featured_image', '', 'agent-promo-photo' ); ?>
		<?php echo get_the_post_thumbnail( $a['id'], 'medium', array( 'loading' => 'lazy' ) ); ?>
	<?php larkline_region_close(); ?>
	<div class="pcl-flex-column pcl-gap-8">
		<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( 'global.agent.promo_label', array( 'label' => 'Agent card label', 'default' => 'Your agent' ) ); ?></p>
		<?php larkline_post_region_open( $a['id'], 'title' ); ?>
			<h3 class="pcl-title-4 pcl-heading-on-dark"><a class="plain-link" href="<?php echo esc_url( $a['url'] ); ?>"><?php echo esc_html( $a['name'] ); ?></a></h3>
		<?php larkline_region_close(); ?>
		<?php if ( $a['hoods'] ) : ?>
			<?php larkline_post_region_open( $a['id'], 'name:agent_role,name:agent_neighbourhoods[]' ); ?>
				<p class="pcl-body-s pcl-detail-on-dark"><span class="agent-role"><?php echo esc_html( $a['role'] ); ?></span><br><?php echo esc_html( implode( ', ', wp_list_pluck( $a['hoods'], 'name' ) ) ); ?></p>
			<?php larkline_region_close(); ?>
		<?php endif; ?>
	</div>
	<?php if ( $a['line'] ) : ?>
		<?php larkline_post_region_open( $a['id'], 'name:agent_line' ); ?>
			<p class="agent-promo-line pcl-body-l pcl-body-on-dark pcl-use-heading-font">&ldquo;<?php echo esc_html( $a['line'] ); ?>&rdquo;</p>
		<?php larkline_region_close(); ?>
	<?php endif; ?>
	<span class="agent-promo-cta pcl-text-link pcl-link-on-dark arrow"><?php larkline_text( 'global.agent.meet_label', array( 'label' => 'Profile link word', 'default' => 'Meet' ) ); ?> <?php echo esc_html( $a['first'] ); ?></span>
</article>
