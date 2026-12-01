<?php
/**
 * Beds, baths and size of a listing. The numbers belong to the listing; the words are Pencilino fields.
 *
 * @package Larkline_Estates
 * @var array $args { listing: array from larkline_listing(), class: string }
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args( $args, array( 'listing' => array(), 'class' => 'pcl-body-s pcl-detail-on-light' ) );
$l    = $args['listing'];
if ( ! $l ) {
	return;
}
?>
<div class="specs <?php echo esc_attr( $args['class'] ); ?>">
	<?php larkline_post_region_open( $l['id'], 'name:listing_beds', '', 'spec' ); ?>
		<?php echo esc_html( $l['beds'] ); ?>
		<?php
		if ( '1' === $l['beds'] ) {
			larkline_text( 'global.units.bed', array( 'label' => 'Unit: bed (one)', 'default' => 'bed' ) );
		} else {
			larkline_text( 'global.units.beds', array( 'label' => 'Unit: beds', 'default' => 'beds' ) );
		}
		?>
	<?php larkline_region_close(); ?>
	<?php larkline_post_region_open( $l['id'], 'name:listing_baths', '', 'spec' ); ?>
		<?php echo esc_html( $l['baths'] ); ?>
		<?php
		if ( '1' === $l['baths'] ) {
			larkline_text( 'global.units.bath', array( 'label' => 'Unit: bath (one)', 'default' => 'bath' ) );
		} else {
			larkline_text( 'global.units.baths', array( 'label' => 'Unit: baths', 'default' => 'baths' ) );
		}
		?>
	<?php larkline_region_close(); ?>
	<?php larkline_post_region_open( $l['id'], 'name:listing_sqft', '', 'spec' ); ?>
		<?php echo esc_html( number_format_i18n( $l['sqft'] ) ); ?>
		<?php larkline_text( 'global.units.sqft', array( 'label' => 'Unit: square feet', 'default' => 'sq ft' ) ); ?>
	<?php larkline_region_close(); ?>
</div>
