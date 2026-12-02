<?php
/**
 * The brand guide (private page, slug brand-guide).
 *
 * Built from the real stylesheet on every load, so it cannot go stale.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

$css  = (string) file_get_contents( get_template_directory() . '/assets/css/main.css' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
$vars = array();
if ( preg_match( '/:root\s*\{(.*?)\n\}/s', $css, $root ) ) {
	preg_match_all( '/(--[\w-]+)\s*:\s*([^;]+);/', $root[1], $m, PREG_SET_ORDER );
	foreach ( $m as $row ) {
		$vars[ $row[1] ] = trim( $row[2] );
	}
}
$pick = function ( $prefix ) use ( $vars ) {
	return array_filter(
		$vars,
		function ( $key ) use ( $prefix ) {
			return 0 === strpos( $key, $prefix );
		},
		ARRAY_FILTER_USE_KEY
	);
};

$after_root = substr( $css, (int) strpos( $css, "\n}" ) );
preg_match_all( '/#[0-9a-fA-F]{3,8}\b/', $after_root, $hex );
preg_match_all( '/(?<![\w-])\d+(?:\.\d+)?px\b/', $after_root, $px );
preg_match_all( '/\d+(?:\.\d+)?s\b/', $after_root, $sec );
$hard = array_merge( array_count_values( $px[0] ), array_count_values( $hex[0] ), array_count_values( $sec[0] ) );
arsort( $hard );

$colours = array(
	'Brand' => $pick( '--pcl-primary-brand' ) + $pick( '--pcl-primary-transparent' ),
	'Light' => $pick( '--pcl-primary-light' ),
	'Dark'  => $pick( '--pcl-primary-dark' ),
	'City'  => $pick( '--pcl-secondary' ),
	'Neighbourhoods' => $pick( '--pcl-hood' ),
);

get_header();
?>
<main id="main">
	<section class="pcl-bg-light-1 pcl-boxed-m pcl-pad-tb-80 pcl-flex-column pcl-gap-24">
		<p class="pcl-sub-title pcl-subtitle-on-light">Private</p>
		<h1 class="pcl-title-1 pcl-heading-on-light">Brand guide</h1>
		<div class="pcl-flex-column pcl-gap-12 pcl-body-l pcl-body-on-light">
			<p>In order: every colour, font, title size, spacing step, corner radius and shadow comes from a variable with the <span class="code">pcl-</span> prefix (the LWPR framework). Sections, buttons, badges and cards use shared classes, and repeated designs are components.</p>
			<p>To improve: a few values are still written by hand, mostly 1px hairlines, timing values and the round 9999px pill radius. They are listed under Still hard-coded at the end.</p>
		</div>
		<?php if ( current_user_can( 'edit_pages' ) && function_exists( 'pencilino_cleanup_prompt' ) && pencilino_cleanup_prompt() ) : ?>
			<div class="btn-row">
				<button type="button" class="pcl-btn-outline" data-copy-prompt>Copy the clean-up prompt</button>
				<span class="pcl-body-s pcl-detail-on-light pencil-reveal" data-copied hidden>Copied</span>
			</div>
			<textarea class="prompt-box" readonly aria-hidden="true" tabindex="-1" data-prompt><?php echo esc_textarea( pencilino_cleanup_prompt() ); ?></textarea>
		<?php endif; ?>
	</section>

	<section class="pcl-bg-light-2 pcl-boxed-m pcl-pad-tb-80 pcl-flex-column pcl-gap-32">
		<h2 class="pcl-title-2 pcl-heading-on-light">Colours</h2>
		<?php foreach ( $colours as $group => $list ) : ?>
			<div class="pcl-flex-column pcl-gap-16">
				<h3 class="pcl-title-5 pcl-heading-on-light"><?php echo esc_html( $group ); ?></h3>
				<div class="swatches pcl-gap-16">
					<?php foreach ( $list as $name => $value ) : ?>
						<div class="swatch">
							<div class="swatch-chip" style="background-color:var(<?php echo esc_attr( $name ); ?>)"></div>
							<span class="code pcl-heading-on-light"><?php echo esc_html( $name ); ?></span>
							<span class="code pcl-detail-on-light"><?php echo esc_html( $value ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>
		<div class="pcl-flex-column pcl-gap-16">
			<h3 class="pcl-title-5 pcl-heading-on-light">Text colour roles</h3>
			<div class="grid-2 pcl-gap-16">
				<div class="pcl-bg-light-1 pcl-pad-24 pcl-flex-column pcl-gap-8 pcl-rounded-m">
					<p class="pcl-title-5 pcl-heading-on-light">pcl-heading-on-light</p>
					<p class="pcl-body-on-light">pcl-body-on-light</p>
					<p class="pcl-detail-on-light">pcl-detail-on-light</p>
					<p class="pcl-sub-title pcl-subtitle-on-light">pcl-subtitle-on-light</p>
					<p><a class="pcl-text-link pcl-link-on-light" href="#main">pcl-link-on-light</a></p>
				</div>
				<div class="pcl-bg-dark-1 pcl-pad-24 pcl-flex-column pcl-gap-8 pcl-rounded-m">
					<p class="pcl-title-5 pcl-heading-on-dark">pcl-heading-on-dark</p>
					<p class="pcl-body-on-dark">pcl-body-on-dark</p>
					<p class="pcl-detail-on-dark">pcl-detail-on-dark</p>
					<p class="pcl-sub-title pcl-subtitle-on-dark">pcl-subtitle-on-dark</p>
					<p><a class="pcl-text-link pcl-link-on-dark" href="#main">pcl-link-on-dark</a></p>
				</div>
			</div>
		</div>
	</section>

	<section class="pcl-bg-light-1 pcl-boxed-m pcl-pad-tb-80 pcl-flex-column pcl-gap-32">
		<h2 class="pcl-title-2 pcl-heading-on-light">Typography</h2>
		<div class="grid-2 pcl-gap-24">
			<div class="pcl-flex-column pcl-gap-8">
				<p class="pcl-title-3 pcl-heading-on-light">Newsreader</p>
				<p class="code pcl-detail-on-light">--pcl-heading-font: <?php echo esc_html( $vars['--pcl-heading-font'] ?? '' ); ?></p>
			</div>
			<div class="pcl-flex-column pcl-gap-8">
				<p class="pcl-title-3 pcl-heading-on-light pcl-use-body-font">DM Sans</p>
				<p class="code pcl-detail-on-light">--pcl-body-font: <?php echo esc_html( $vars['--pcl-body-font'] ?? '' ); ?></p>
			</div>
		</div>
		<p class="pcl-body-m pcl-body-on-light">Title scale: ratio 1.2 on mobile and 1.3 on desktop, base 16px, between a 360px and a 1120px screen.</p>
		<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
			<div class="scale-row">
				<span class="code pcl-detail-on-light">pcl-title-<?php echo (int) $i; ?><br><?php echo esc_html( $vars[ '--pcl-title-size-' . $i ] ?? '' ); ?></span>
				<span class="pcl-title-<?php echo (int) $i; ?> pcl-heading-on-light pcl-use-heading-font">Choose the street</span>
			</div>
		<?php endfor; ?>
		<?php foreach ( array( 'l', 'm', 's' ) as $size ) : ?>
			<div class="scale-row">
				<span class="code pcl-detail-on-light">pcl-body-<?php echo esc_html( $size ); ?><br><?php echo esc_html( $vars[ '--pcl-body-size-' . $size ] ?? '' ); ?></span>
				<span class="pcl-body-<?php echo esc_html( $size ); ?> pcl-body-on-light">One agent stays with you from the first coffee to the closing.</span>
			</div>
		<?php endforeach; ?>
		<div class="scale-row">
			<span class="code pcl-detail-on-light">pcl-sub-title<br><?php echo esc_html( $vars['--pcl-title-subtitle'] ?? '' ); ?></span>
			<span class="pcl-sub-title pcl-subtitle-on-light">Streets we know</span>
		</div>
	</section>

	<section class="pcl-bg-light-2 pcl-boxed-m pcl-pad-tb-80 pcl-flex-column pcl-gap-24">
		<h2 class="pcl-title-2 pcl-heading-on-light">Spacing and radius</h2>
		<?php foreach ( $pick( '--pcl-size-' ) as $name => $value ) : ?>
			<div class="scale-row">
				<span class="code pcl-detail-on-light"><?php echo esc_html( $name ); ?><br><?php echo esc_html( $value ); ?></span>
				<span class="scale-bar" style="width:var(<?php echo esc_attr( $name ); ?>)"></span>
			</div>
		<?php endforeach; ?>
		<?php foreach ( $pick( '--pcl-radius-' ) + $pick( '--pcl-button-radius' ) as $name => $value ) : ?>
			<div class="scale-row">
				<span class="code pcl-detail-on-light"><?php echo esc_html( $name ); ?><br><?php echo esc_html( $value ); ?></span>
				<span class="swatch-chip pcl-bg-brand-1" style="border-radius:var(<?php echo esc_attr( $name ); ?>)"></span>
			</div>
		<?php endforeach; ?>
	</section>

	<section class="pcl-bg-light-3 pcl-boxed-m pcl-pad-tb-80 pcl-flex-column pcl-gap-24">
		<h2 class="pcl-title-2 pcl-heading-on-light">Shadows</h2>
		<div class="grid-3 pcl-gap-24">
			<?php foreach ( array( 's', 'm', 'l' ) as $size ) : ?>
				<div class="pcl-flex-column pcl-gap-8">
					<div class="shadow-sample pcl-shadow-<?php echo esc_html( $size ); ?>"></div>
					<span class="code pcl-detail-on-light">pcl-shadow-<?php echo esc_html( $size ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="pcl-bg-light-1 pcl-boxed-m pcl-pad-tb-80 pcl-flex-column pcl-gap-24">
		<h2 class="pcl-title-2 pcl-heading-on-light">Components</h2>
		<div class="btn-row">
			<a class="pcl-btn-solid" href="#main">pcl-btn-solid</a>
			<a class="pcl-btn-outline" href="#main">pcl-btn-outline</a>
		</div>
		<div class="pcl-bg-dark-1 pcl-pad-24 pcl-rounded-m btn-row">
			<a class="pcl-btn-solid-on-dark" href="#main">pcl-btn-solid-on-dark</a>
			<a class="pcl-btn-outline-on-dark" href="#main">pcl-btn-outline-on-dark</a>
		</div>
		<div class="btn-row">
			<span class="pcl-badge-1">pcl-badge-1</span>
			<span class="pcl-badge-2">pcl-badge-2 (For sale)</span>
			<span class="pcl-badge-3">pcl-badge-3 (Sold)</span>
			<span class="pcl-badge-4">pcl-badge-4 (Under contract)</span>
		</div>
		<div class="grid-2 pcl-gap-24">
			<div class="pcl-card pcl-pad-24 pcl-flex-column pcl-gap-12">
				<p class="pcl-title-5 pcl-heading-on-light">pcl-card</p>
				<p class="pcl-body-m pcl-body-on-light">The framework card: background, hairline border and radius.</p>
			</div>
			<label class="field">Form field (.field)<select><option>Gastown</option></select></label>
		</div>
		<p class="pcl-body-m pcl-body-on-light">Project components, each one file in template-parts/components: listing card (regular and feature), agent card, agent contact card, neighbourhood tile, article card, page hero, section head, selling band, specs line.</p>
	</section>

	<section class="pcl-bg-light-2 pcl-boxed-m pcl-pad-tb-80 pcl-flex-column pcl-gap-16">
		<h2 class="pcl-title-2 pcl-heading-on-light">Classes</h2>
		<dl class="glance pcl-body-s">
			<dt class="code">pcl-title-1 to 6, pcl-body-l/m/s, pcl-sub-title</dt><dd>Text size, weight and line height</dd>
			<dt class="code">pcl-heading/body/detail/subtitle/link-on-light/dark</dt><dd>Text colour role</dd>
			<dt class="code">pcl-bg-light-1 to 3, pcl-bg-dark-1 to 3, pcl-bg-brand-1/2</dt><dd>Background colour</dd>
			<dt class="code">pcl-bg-harbour, pcl-bg-cedar, pcl-bg-sage, pcl-bg-blossom</dt><dd>City colour backgrounds</dd>
			<dt class="code">has-pattern</dt><dd>The logo's houses as a quiet pattern behind a band</dd>
			<dt class="code">display-title + data-accent</dt><dd>Capital heading with one word in italics</dd>
			<dt class="code">hood-{slug}</dt><dd>Sets the neighbourhood colour (--hood)</dd>
			<dt class="code">pcl-boxed-s/m/l/full</dt><dd>Left and right padding that centres and caps the content</dd>
			<dt class="code">pcl-pad-{n}, pcl-pad-tb-{n}, pcl-pad-lr-{n}</dt><dd>Padding from the size scale</dd>
			<dt class="code">pcl-flex-row/column/wrap, pcl-flex-align-*, pcl-flex-justify-*</dt><dd>Flex direction, wrap and alignment</dd>
			<dt class="code">pcl-gap-{n}</dt><dd>Gap from the size scale, 0 to 40</dd>
			<dt class="code">pcl-text-start/center/end</dt><dd>Text alignment</dd>
			<dt class="code">pcl-rounded-*, pcl-shadow-s/m/l</dt><dd>Corner radius and shadow</dd>
			<dt class="code">pcl-btn-*, pcl-badge-1 to 4, pcl-card</dt><dd>Complete components</dd>
			<dt class="code">pcl-use-heading-font, pcl-use-body-font, pcl-text-link</dt><dd>Font family switch and inline link style</dd>
		</dl>
	</section>

	<section class="pcl-bg-light-1 pcl-boxed-m pcl-pad-tb-80 pcl-flex-column pcl-gap-16">
		<h2 class="pcl-title-2 pcl-heading-on-light">Still hard-coded</h2>
		<p class="pcl-body-m pcl-body-on-light">Values in the stylesheet outside the variables, most used first.</p>
		<dl class="glance pcl-body-s">
			<?php foreach ( array_slice( $hard, 0, 15, true ) as $value => $count ) : ?>
				<dt class="code"><?php echo esc_html( $value ); ?></dt><dd><?php echo esc_html( sprintf( _n( '%d time', '%d times', $count, 'larkline-estates' ), $count ) ); ?></dd>
			<?php endforeach; ?>
		</dl>
	</section>
</main>
<?php
get_footer();
