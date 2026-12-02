<?php
/**
 * A slow-moving strip of the neighbourhood names, with the logo's house between them.
 * The names come from the Neighbourhood list (Listings > Neighbourhoods).
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

$names = get_terms(
	array(
		'taxonomy'   => 'neighbourhood',
		'hide_empty' => false,
		'fields'     => 'names',
	)
);
if ( ! $names || is_wp_error( $names ) ) {
	return;
}
$row = function ( $hidden ) use ( $names ) {
	?>
	<ul class="name-strip-row"<?php echo $hidden ? ' aria-hidden="true"' : ''; ?>>
		<?php foreach ( $names as $name ) : ?>
			<li><span class="pcl-use-heading-font"><?php echo esc_html( $name ); ?></span><span class="house-mark" aria-hidden="true"></span></li>
		<?php endforeach; ?>
	</ul>
	<?php
};
?>
<section class="name-strip pcl-bg-brand-2" aria-label="<?php esc_attr_e( 'Neighbourhoods we cover', 'larkline-estates' ); ?>">
	<?php larkline_region_open( 'wordpress', admin_url( 'edit-tags.php?taxonomy=neighbourhood&post_type=listing' ), 'name:name', __( 'Neighbourhoods are managed under Listings', 'larkline-estates' ) ); ?>
		<div class="name-strip-track">
			<?php
			$row( false );
			$row( true );
			?>
		</div>
	<?php larkline_region_close(); ?>
</section>
