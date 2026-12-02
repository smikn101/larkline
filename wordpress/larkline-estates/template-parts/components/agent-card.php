<?php
/**
 * A team member card. The whole card opens the agent page; call and WhatsApp stay separate links.
 *
 * @package Larkline_Estates
 * @var array $args { id: int }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args( $args, array( 'id' => 0, 'tone' => 'light' ) );
$on   = 'dark' === $args['tone'] ? 'on-dark' : 'on-light';
if ( ! $args['id'] ) {
	return;
}
$a = larkline_agent( $args['id'] );
?>
<article class="agent">
	<?php larkline_post_region_open( $a['id'], 'featured_image', '', 'agent-media' ); ?>
		<?php echo get_the_post_thumbnail( $a['id'], 'medium_large', array( 'loading' => 'lazy' ) ); ?>
	<?php larkline_region_close(); ?>
	<div class="pcl-flex-column pcl-gap-4">
		<?php larkline_post_region_open( $a['id'], 'title' ); ?>
			<h3 class="pcl-title-5 pcl-heading-<?php echo esc_attr( $on ); ?>"><a class="plain-link" href="<?php echo esc_url( $a['url'] ); ?>"><span class="listing-name"><?php echo esc_html( $a['name'] ); ?></span></a></h3>
		<?php larkline_region_close(); ?>
		<?php larkline_post_region_open( $a['id'], 'name:agent_role,name:agent_neighbourhoods[]' ); ?>
			<p class="pcl-body-s pcl-detail-<?php echo esc_attr( $on ); ?>"><span class="agent-role"><?php echo esc_html( $a['role'] ); ?></span><?php if ( $a['hoods'] ) : ?><br><?php echo esc_html( implode( ', ', wp_list_pluck( $a['hoods'], 'name' ) ) ); ?><?php endif; ?></p>
		<?php larkline_region_close(); ?>
	</div>
	<ul class="agent-links pcl-body-<?php echo esc_attr( $on ); ?>">
		<?php if ( $a['phone'] ) : ?>
			<li>
				<?php larkline_text( 'global.agent.call_label', array( 'label' => 'Call link word', 'default' => 'Call' ) ); ?>
				<?php larkline_post_region_open( $a['id'], 'name:agent_phone', '', 'inline-region' ); ?><a class="pcl-text-link pcl-link-<?php echo esc_attr( $on ); ?>" href="<?php echo esc_url( larkline_tel( $a['phone'] ) ); ?>"><?php echo esc_html( $a['phone'] ); ?></a><?php larkline_region_close(); ?>
			</li>
		<?php endif; ?>
		<?php if ( $a['whatsapp'] ) : ?>
			<li><?php larkline_post_region_open( $a['id'], 'name:agent_whatsapp', '', 'inline-region' ); ?><a class="pcl-text-link pcl-link-<?php echo esc_attr( $on ); ?>" href="<?php echo esc_url( larkline_whatsapp( $a['whatsapp'] ) ); ?>"><?php larkline_text( 'global.agent.whatsapp_label', array( 'label' => 'WhatsApp link', 'default' => 'WhatsApp' ) ); ?></a><?php larkline_region_close(); ?></li>
		<?php endif; ?>
		<li><a class="pcl-text-link pcl-link-<?php echo esc_attr( $on ); ?> arrow" href="<?php echo esc_url( $a['url'] ); ?>"><?php larkline_text( 'global.agent.meet_label', array( 'label' => 'Profile link word', 'default' => 'Meet' ) ); ?> <?php echo esc_html( $a['first'] ); ?></a></li>
	</ul>
</article>
