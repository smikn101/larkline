<?php
/**
 * The site footer, shared by every page. It sits behind the content and is revealed at the end of the page.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;
?>
</div><!-- .curtain -->
<footer class="site-footer pcl-bg-dark-1 pcl-body-on-dark">
	<div class="footer-inner pcl-boxed-l pcl-pad-tb-80 pcl-flex-column pcl-gap-40">
		<div class="footer-top pcl-gap-40">
			<div class="pcl-flex-column pcl-gap-16">
				<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( 'global.footer.subtitle', array( 'label' => 'Footer label', 'default' => 'Larkline Estates' ) ); ?></p>
				<p class="display-title pcl-title-2 pcl-heading-on-dark pcl-use-heading-font"><?php larkline_text( 'global.footer.title', array( 'label' => 'Footer heading', 'default' => 'One agent, from the first coffee to the closing.' ) ); ?></p>
				<?php larkline_accent( 'global.footer.accent', 'first' ); ?>
			</div>
			<div class="pcl-flex-column pcl-gap-20 pcl-flex-align-start">
				<?php
				larkline_richtext(
					'global.footer.intro',
					array(
						'label'   => 'Footer text',
						'default' => 'Thinking of selling? Tell us about your home and the agent who knows your street will get back to you.',
						'class'   => 'pcl-body-m pcl-body-on-dark',
					)
				);
				?>
				<div class="btn-row">
					<?php
					larkline_button(
						'global.footer.cta',
						array(
							'label'   => 'Footer main button',
							'default' => array(
								'text' => 'Request a free valuation',
								'url'  => home_url( '/#valuation' ),
							),
							'class'   => 'pcl-btn-solid-on-dark arrow',
						)
					);
					?>
					<?php if ( larkline_business( 'phone' ) ) : ?>
						<a class="pcl-btn-outline-on-dark" href="<?php echo esc_url( larkline_tel( larkline_business( 'phone' ) ) ); ?>"><?php larkline_text( 'global.footer.call_label', array( 'label' => 'Footer call button (the number comes from Settings > Business details)', 'default' => 'Call the office' ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<div class="footer-grid pcl-gap-32">
			<div class="pcl-flex-column pcl-gap-12">
				<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( 'global.footer.visit_label', array( 'label' => 'Address heading', 'default' => 'Visit' ) ); ?></p>
				<?php larkline_business_region_open( 'street,city,postcode,map_url' ); ?>
					<address class="footer-address pcl-body-s pcl-body-on-dark">
						<?php if ( larkline_business( 'map_url' ) ) : ?><a href="<?php echo esc_url( larkline_business( 'map_url' ) ); ?>" target="_blank" rel="noopener"><?php endif; ?>
						<?php echo esc_html( larkline_business( 'street' ) ); ?><br>
						<?php echo esc_html( trim( larkline_business( 'city' ) . ' ' . larkline_business( 'postcode' ) ) ); ?>
						<?php if ( larkline_business( 'map_url' ) ) : ?></a><?php endif; ?>
					</address>
				<?php larkline_region_close(); ?>
			</div>
			<div class="pcl-flex-column pcl-gap-12">
				<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( 'global.footer.contact_label', array( 'label' => 'Contact heading', 'default' => 'Contact' ) ); ?></p>
				<div class="footer-links">
					<?php if ( larkline_business( 'phone' ) ) : ?>
						<?php larkline_business_region_open( 'phone' ); ?>
							<a href="<?php echo esc_url( larkline_tel( larkline_business( 'phone' ) ) ); ?>"><?php echo esc_html( larkline_business( 'phone' ) ); ?></a>
						<?php larkline_region_close(); ?>
					<?php endif; ?>
					<?php if ( larkline_business( 'email' ) ) : ?>
						<?php larkline_business_region_open( 'email' ); ?>
							<a href="<?php echo esc_url( 'mailto:' . antispambot( larkline_business( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( larkline_business( 'email' ) ) ); ?></a>
						<?php larkline_region_close(); ?>
					<?php endif; ?>
				</div>
			</div>
			<div class="pcl-flex-column pcl-gap-12">
				<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( 'global.footer.explore_label', array( 'label' => 'Links heading', 'default' => 'Explore' ) ); ?></p>
				<?php
				larkline_region_open( 'wordpress', admin_url( 'nav-menus.php' ), 'name:menu-name', __( 'Editable in WordPress Menus', 'larkline-estates' ) );
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-links',
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				larkline_region_close();
				?>
			</div>
			<div class="pcl-flex-column pcl-gap-12">
				<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( 'global.footer.streets_label', array( 'label' => 'Neighbourhoods heading', 'default' => 'Neighbourhoods' ) ); ?></p>
				<?php
				larkline_region_open( 'wordpress', admin_url( 'nav-menus.php' ), 'name:menu-name', __( 'Editable in WordPress Menus', 'larkline-estates' ) );
				wp_nav_menu(
					array(
						'theme_location' => 'footer-streets',
						'container'      => false,
						'menu_class'     => 'footer-links',
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				larkline_region_close();
				?>
			</div>
		</div>
		<div class="footer-bottom pcl-pad-tb-24 pcl-flex-row pcl-flex-justify-between pcl-flex-align-center pcl-flex-wrap pcl-gap-16">
			<?php
			larkline_image(
				'global.footer.logo',
				array(
					'label'        => 'Footer logo (light)',
					'default'      => larkline_media( 'logo_light' ),
					'size'         => 'medium_large',
					'class'        => 'footer-logo',
					'aspect_ratio' => '1058/125',
					'object_fit'   => 'contain',
					'loading'      => 'lazy',
				)
			);
			?>
			<p class="pcl-body-s pcl-detail-on-dark"><?php larkline_text( 'global.footer.legal', array( 'label' => 'Copyright line', 'default' => '© 2026 Larkline Estates. Sales only, no rentals.' ) ); ?></p>
		</div>
		<?php if ( is_singular( 'listing' ) ) : ?>
			<div class="bar-space"></div>
		<?php endif; ?>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
