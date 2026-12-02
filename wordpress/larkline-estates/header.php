<?php
/**
 * The site header, shared by every page.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link pcl-btn-solid" href="#main"><?php larkline_text( 'global.a11y.skip', array( 'label' => 'Skip link', 'default' => 'Skip to content' ) ); ?></a>
<div class="curtain pcl-bg-light-1">
<header class="site-header pcl-boxed-l pcl-pad-tb-16">
	<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<?php
		larkline_image(
			'global.header.logo',
			array(
				'label'        => 'Logo',
				'default'      => larkline_media( 'logo' ),
				'size'         => 'medium_large',
				'aspect_ratio' => '1058/125',
				'object_fit'   => 'contain',
			)
		);
		?>
	</a>
	<input type="checkbox" id="menu" class="menu-toggle" aria-controls="site-nav">
	<label for="menu" class="menu-btn"><span class="menu-btn-open"><?php larkline_text( 'global.header.menu_label', array( 'label' => 'Mobile menu button', 'default' => 'Menu', 'max_length' => 20 ) ); ?></span><span class="menu-btn-close"><?php larkline_text( 'global.header.close_label', array( 'label' => 'Mobile menu close button', 'default' => 'Close', 'max_length' => 20 ) ); ?></span><span class="menu-icon" aria-hidden="true"><span></span><span></span></span></label>
	<nav class="nav" id="site-nav" aria-label="<?php esc_attr_e( 'Main', 'larkline-estates' ); ?>">
		<?php
		larkline_region_open( 'wordpress', admin_url( 'nav-menus.php' ), 'name:menu-name', __( 'Editable in WordPress Menus', 'larkline-estates' ) );
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-list',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		larkline_region_close();

		if ( larkline_business( 'phone' ) ) {
			larkline_business_region_open( 'phone', 'nav-phone-region' );
			printf( '<a class="nav-phone" href="%s">%s</a>', esc_url( larkline_tel( larkline_business( 'phone' ) ) ), esc_html( larkline_business( 'phone' ) ) );
			larkline_region_close();
		}
		larkline_button(
			'global.header.cta',
			array(
				'label'   => 'Header button',
				'default' => array(
					'text' => 'Request a free valuation',
					'url'  => home_url( '/#valuation' ),
				),
				'class'   => 'pcl-btn-solid arrow',
			)
		);
		?>
	</nav>
</header>
