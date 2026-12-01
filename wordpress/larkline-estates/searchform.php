<?php
/**
 * The search form.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="field">
		<?php larkline_text( 'search.form.label', array( 'label' => 'Search field label', 'default' => 'Search the site' ) ); ?>
		<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
	</label>
	<button type="submit" class="pcl-btn-solid"><?php larkline_text( 'search.form.button', array( 'label' => 'Search button', 'default' => 'Search' ) ); ?></button>
</form>
