<?php
/**
 * The agent contact card beside a listing or a neighbourhood guide. No form: buyers call or message directly.
 *
 * @package Larkline_Estates
 * @var array $args { id: int, area: string }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args( $args, array( 'id' => 0, 'area' => '' ) );
if ( ! $args['id'] ) {
	return;
}
$a = larkline_agent( $args['id'] );
?>
<aside class="agent-card" aria-label="<?php echo esc_attr( $a['name'] ); ?>">
	<div class="pcl-flex-row pcl-flex-align-center pcl-gap-16">
		<?php larkline_post_region_open( $a['id'], 'featured_image', '', 'agent-card-photo' ); ?>
			<?php echo get_the_post_thumbnail( $a['id'], 'thumbnail', array( 'alt' => '' ) ); ?>
		<?php larkline_region_close(); ?>
		<div class="pcl-flex-column pcl-gap-4">
			<?php larkline_post_region_open( $a['id'], 'title' ); ?>
				<p class="pcl-title-5 pcl-heading-on-light pcl-use-heading-font"><a class="plain-link" href="<?php echo esc_url( $a['url'] ); ?>"><?php echo esc_html( $a['name'] ); ?></a></p>
			<?php larkline_region_close(); ?>
			<p class="pcl-body-s pcl-detail-on-light"><?php larkline_text( 'global.aside.your_agent', array( 'label' => 'Words before the neighbourhood', 'default' => 'Your agent for' ) ); ?> <?php echo esc_html( $args['area'] ); ?></p>
		</div>
	</div>
	<?php larkline_richtext( 'global.aside.text', array( 'label' => 'Agent card text', 'default' => 'Call or message directly. No form, no waiting for the office.', 'class' => 'pcl-body-s pcl-body-on-light' ) ); ?>
	<?php if ( $a['phone'] ) : ?>
		<?php larkline_post_region_open( $a['id'], 'name:agent_phone' ); ?>
			<a class="pcl-btn-solid" href="<?php echo esc_url( larkline_tel( $a['phone'] ) ); ?>"><?php larkline_text( 'global.agent.call_label', array( 'label' => 'Call link word', 'default' => 'Call' ) ); ?> <?php echo esc_html( $a['phone'] ); ?></a>
		<?php larkline_region_close(); ?>
	<?php endif; ?>
	<?php if ( $a['whatsapp'] ) : ?>
		<?php larkline_post_region_open( $a['id'], 'name:agent_whatsapp' ); ?>
			<a class="pcl-btn-outline" href="<?php echo esc_url( larkline_whatsapp( $a['whatsapp'] ) ); ?>"><?php larkline_text( 'global.aside.whatsapp', array( 'label' => 'WhatsApp button', 'default' => 'Message on WhatsApp' ) ); ?></a>
		<?php larkline_region_close(); ?>
	<?php endif; ?>
	<?php if ( $a['email'] ) : ?>
		<?php larkline_post_region_open( $a['id'], 'name:agent_email' ); ?>
			<p class="pcl-body-s"><a class="pcl-text-link pcl-link-on-light" href="<?php echo esc_url( 'mailto:' . $a['email'] ); ?>"><?php echo esc_html( $a['email'] ); ?></a></p>
		<?php larkline_region_close(); ?>
	<?php endif; ?>
</aside>
