<?php
/**
 * The free valuation section: copy, recently sold homes and the Fluent Forms form.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

$form_id = (int) get_option( 'larkline_valuation_form' );
$sold    = larkline_listings(
	array(
		'posts_per_page' => 2,
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Two posts.
			array(
				'key'   => 'listing_status',
				'value' => 'Sold',
			),
		),
	)
);
?>
<section id="valuation" class="photo-section tint-harbour pcl-bg-dark-1 pcl-boxed-l pcl-pad-tb-128 pcl-body-on-dark" aria-labelledby="val-title">
	<div class="section-bg">
		<?php
		larkline_image(
			'home.valuation.image',
			array(
				'label'        => 'Valuation background photo',
				'default'      => larkline_media( 'strathcona' ),
				'size'         => 'full',
				'aspect_ratio' => '16/9',
				'object_fit'   => 'cover',
				'loading'      => 'lazy',
			)
		);
		?>
	</div>
	<div class="valuation pcl-gap-40">
		<div class="pcl-flex-column pcl-gap-20" data-accent-group>
			<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( 'home.valuation.subtitle', array( 'label' => 'Valuation label', 'default' => 'Free valuation' ) ); ?></p>
			<h2 id="val-title" class="display-title pcl-title-1 pcl-heading-on-dark reveal-words on-scroll"><?php larkline_text( 'home.valuation.title', array( 'label' => 'Valuation heading', 'default' => 'What is your home worth?' ) ); ?></h2>
			<span class="pencil-reveal" data-accent hidden><?php larkline_text( 'home.valuation.accent', array( 'label' => 'Word of the heading in italics', 'default' => 'worth?', 'max_length' => 30 ) ); ?></span>
			<?php
			larkline_richtext(
				'home.valuation.intro',
				array(
					'label'   => 'Valuation text',
					'default' => 'Three short steps. Your request goes straight to the agent who covers your neighbourhood, and it stays on our list until someone has called you back.',
					'class'   => 'pcl-body-l pcl-body-on-dark',
				)
			);
			?>
			<?php if ( $sold ) : ?>
				<div class="pcl-flex-column pcl-gap-8">
					<p class="pcl-sub-title pcl-subtitle-on-dark"><?php larkline_text( 'home.valuation.sold_label', array( 'label' => 'Recently sold label', 'default' => 'Recently sold' ) ); ?></p>
					<ul class="sold-list">
						<?php
						foreach ( $sold as $item ) :
							$l     = larkline_listing( $item->ID );
							$agent = $l['agent'] ? get_the_title( $l['agent'] ) : '';
							?>
							<li class="sold-item">
								<?php larkline_post_region_open( $l['id'], 'title,name:listing_neighbourhood' ); ?>
									<span class="pcl-heading-on-dark"><?php echo esc_html( $l['title'] . ( $l['hood'] ? ', ' . $l['hood']->name : '' ) ); ?></span>
								<?php larkline_region_close(); ?>
								<?php larkline_post_region_open( $l['id'], 'name:listing_price', '', 'sold-price' ); ?>
									<span class="pcl-body-l pcl-heading-on-dark pcl-use-heading-font tabular"><?php echo esc_html( larkline_price( $l['price'] ) ); ?></span>
								<?php larkline_region_close(); ?>
								<?php if ( $agent ) : ?>
									<?php larkline_post_region_open( $l['id'], 'name:listing_agent' ); ?>
										<span class="pcl-detail-on-dark"><?php echo esc_html( $agent ); ?></span>
									<?php larkline_region_close(); ?>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
		<div class="valuation-card">
			<?php
			if ( $form_id && shortcode_exists( 'fluentform' ) ) {
				larkline_region_open( 'fluentform', admin_url( 'admin.php?page=fluent_forms&route=editor&form_id=' . $form_id ), 'name:fluentform', __( 'Form: edit it in Fluent Forms', 'larkline-estates' ) );
				echo do_shortcode( '[fluentform id="' . $form_id . '"]' );
				larkline_region_close();
			}
			?>
			<p class="agent-match pcl-body-s pcl-detail-on-light" aria-live="polite">
				<?php foreach ( larkline_agents() as $agent_post ) : ?>
					<?php $a = larkline_agent( $agent_post->ID ); ?>
					<span class="pencil-reveal" data-hoods="<?php echo esc_attr( implode( ',', wp_list_pluck( $a['hoods'], 'slug' ) ) ); ?>" hidden><?php larkline_text( 'home.valuation.match_prefix', array( 'label' => 'Words before the agent who gets the request', 'default' => 'Your request goes straight to' ) ); ?> <?php echo esc_html( $a['name'] ); ?>.</span>
				<?php endforeach; ?>
				<span class="pencil-reveal" data-hoods="" hidden><?php larkline_text( 'home.valuation.match_other', array( 'label' => 'Text when the neighbourhood is somewhere else', 'default' => 'Claire will pass your request to the right agent.' ) ); ?></span>
			</p>
			<?php /* Words for the three steps of the form. The theme script turns each section of the form into a step. */ ?>
			<p class="step-words pcl-body-s" data-step-words>
				<span class="pencil-reveal" data-step-word hidden><?php larkline_text( 'home.valuation.step_word', array( 'label' => 'Form steps: word before the number', 'default' => 'Step' ) ); ?></span>
				<span class="pencil-reveal" data-step-of hidden><?php larkline_text( 'home.valuation.step_of', array( 'label' => 'Form steps: word between the numbers', 'default' => 'of' ) ); ?></span>
				<span class="pencil-reveal" data-step-next hidden><?php larkline_text( 'home.valuation.step_next', array( 'label' => 'Form steps: next button', 'default' => 'Next' ) ); ?></span>
				<span class="pencil-reveal" data-step-back hidden><?php larkline_text( 'home.valuation.step_back', array( 'label' => 'Form steps: back button', 'default' => 'Back' ) ); ?></span>
				<span class="pencil-reveal" data-step-required hidden><?php larkline_text( 'home.valuation.step_required', array( 'label' => 'Form steps: message for a missing answer', 'default' => 'Please fill this in.' ) ); ?></span>
				<span class="pencil-reveal" data-step-email hidden><?php larkline_text( 'home.valuation.step_email', array( 'label' => 'Form steps: message for an email address that is not valid', 'default' => 'Please check this email address.' ) ); ?></span>
			</p>
		</div>
	</div>
</section>
