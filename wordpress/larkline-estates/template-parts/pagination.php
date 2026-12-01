<?php
/**
 * Page numbers for archives, the journal and search.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

$links = paginate_links(
	array(
		'type'      => 'array',
		'prev_text' => '&#8592;',
		'next_text' => '&#8594;',
	)
);
if ( $links ) :
	?>
	<nav class="pagination" aria-label="<?php esc_attr_e( 'Pages', 'larkline-estates' ); ?>">
		<?php echo wp_kses_post( implode( '', $links ) ); ?>
	</nav>
	<?php
endif;
