/**
 * Larkline: listings, agents and neighbourhoods.
 *
 * Post types, taxonomies, fields with their meta boxes, and the Agent role,
 * so each agent can edit only their own listings. Independent of the theme.
 */

add_action( 'init', 'larkline_site_register_content', 5 );
function larkline_site_register_content() {
	register_post_type(
		'listing',
		array(
			'labels'          => array(
				'name'          => 'Listings',
				'singular_name' => 'Listing',
				'add_new_item'  => 'Add listing',
				'edit_item'     => 'Edit listing',
				'all_items'     => 'All listings',
				'menu_name'     => 'Listings',
			),
			'public'          => true,
			'has_archive'     => false,
			'menu_icon'       => 'dashicons-admin-home',
			'menu_position'   => 5,
			'rewrite'         => array( 'slug' => 'properties', 'with_front' => false ),
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'page-attributes', 'custom-fields' ),
			'show_in_rest'    => true,
			'capability_type' => array( 'listing', 'listings' ),
			'map_meta_cap'    => true,
		)
	);

	register_post_type(
		'agent',
		array(
			'labels'        => array(
				'name'          => 'Agents',
				'singular_name' => 'Agent',
				'add_new_item'  => 'Add agent',
				'edit_item'     => 'Edit agent',
				'all_items'     => 'All agents',
			),
			'public'        => true,
			'has_archive'   => false,
			'menu_icon'     => 'dashicons-groups',
			'menu_position' => 6,
			'rewrite'       => array( 'slug' => 'team', 'with_front' => false ),
			'supports'      => array( 'title', 'thumbnail', 'page-attributes', 'custom-fields' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		'neighbourhood',
		array( 'listing', 'agent', 'post' ),
		array(
			'labels'            => array(
				'name'          => 'Neighbourhoods',
				'singular_name' => 'Neighbourhood',
			),
			'public'            => true,
			'hierarchical'      => false,
			'show_admin_column' => true,
			'show_in_rest'      => false,
			'meta_box_cb'       => false,
			'rewrite'           => false,
			'query_var'         => false,
			'capabilities'      => array(
				'manage_terms' => 'manage_categories',
				'edit_terms'   => 'manage_categories',
				'delete_terms' => 'manage_categories',
				'assign_terms' => 'edit_posts',
			),
		)
	);

	register_taxonomy(
		'home_type',
		array( 'listing' ),
		array(
			'labels'            => array(
				'name'          => 'Home types',
				'singular_name' => 'Home type',
			),
			'public'            => true,
			'hierarchical'      => false,
			'show_admin_column' => true,
			'show_in_rest'      => false,
			'meta_box_cb'       => false,
			'rewrite'           => false,
			'query_var'         => false,
		)
	);

	$listing_meta = array(
		'listing_price'         => 'integer',
		'listing_status'        => 'string',
		'listing_beds'          => 'string',
		'listing_baths'         => 'string',
		'listing_sqft'          => 'integer',
		'listing_cross_streets' => 'string',
		'listing_agent'         => 'integer',
		'listing_featured'      => 'boolean',
		'listing_on_home'       => 'boolean',
		'listing_gallery'       => 'string',
	);
	foreach ( $listing_meta as $key => $type ) {
		register_post_meta(
			'listing',
			$key,
			array(
				'type'          => $type,
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}

	foreach ( array( 'agent_role', 'agent_phone', 'agent_whatsapp', 'agent_email', 'agent_line' ) as $key ) {
		register_post_meta(
			'agent',
			$key,
			array(
				'type'          => 'string',
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}

	register_post_meta(
		'page',
		'guide_agent',
		array(
			'type'          => 'integer',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);

	add_post_type_support( 'page', 'excerpt' );
}

/* The statuses a listing can have. */
function larkline_site_statuses() {
	return array( 'For sale', 'Under contract', 'Sold' );
}

/* Roles: admins and editors manage every listing; an Agent manages only their own. */
add_action( 'init', 'larkline_site_roles', 20 );
function larkline_site_roles() {
	if ( '2' === get_option( 'larkline_site_roles_version' ) ) {
		return;
	}
	$all = array( 'edit_listings', 'edit_others_listings', 'edit_published_listings', 'edit_private_listings', 'publish_listings', 'read_private_listings', 'delete_listings', 'delete_others_listings', 'delete_published_listings', 'delete_private_listings' );
	foreach ( array( 'administrator', 'editor' ) as $role_name ) {
		$role = get_role( $role_name );
		if ( $role ) {
			foreach ( $all as $cap ) {
				$role->add_cap( $cap );
			}
		}
	}
	remove_role( 'larkline_agent' );
	add_role(
		'larkline_agent',
		'Agent',
		array(
			'read'                      => true,
			'upload_files'              => true,
			'edit_listings'             => true,
			'edit_published_listings'   => true,
			'publish_listings'          => true,
			'delete_listings'           => true,
			'delete_published_listings' => true,
		)
	);
	update_option( 'larkline_site_roles_version', '2' );
}

/* Meta boxes. Each input's name matches its field, so Pencilino can point straight at it. */
add_action( 'add_meta_boxes', 'larkline_site_meta_boxes', 10, 2 );
function larkline_site_meta_boxes( $post_type, $post ) {
	if ( 'listing' === $post_type ) {
		add_meta_box( 'larkline_listing_details', 'Listing details', 'larkline_site_listing_box', 'listing', 'normal', 'high' );
	}
	if ( 'agent' === $post_type ) {
		add_meta_box( 'larkline_agent_details', 'Agent details', 'larkline_site_agent_box', 'agent', 'normal', 'high' );
	}
	if ( 'post' === $post_type ) {
		add_meta_box( 'larkline_post_hoods', 'Neighbourhoods in this article', 'larkline_site_post_box', 'post', 'side' );
	}
	if ( 'page' === $post_type && $post && 'page-templates/template-neighbourhood.php' === get_page_template_slug( $post ) ) {
		add_meta_box( 'larkline_guide_details', 'Neighbourhood guide', 'larkline_site_guide_box', 'page', 'side' );
	}
}

function larkline_site_term_choice( $taxonomy, $post_id ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return $terms && ! is_wp_error( $terms ) ? $terms[0]->term_id : 0;
}

function larkline_site_select( $name, $options, $current, $empty = '' ) {
	printf( '<select name="%1$s" id="%1$s">', esc_attr( $name ) );
	if ( $empty ) {
		printf( '<option value="">%s</option>', esc_html( $empty ) );
	}
	foreach ( $options as $value => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( (string) $current, (string) $value, false ), esc_html( $label ) );
	}
	echo '</select>';
}

function larkline_site_listing_box( $post ) {
	wp_nonce_field( 'larkline_site_save', 'larkline_site_nonce' );
	$m      = function ( $key ) use ( $post ) {
		return get_post_meta( $post->ID, $key, true );
	};
	$hoods  = wp_list_pluck( get_terms( array( 'taxonomy' => 'neighbourhood', 'hide_empty' => false ) ), 'name', 'term_id' );
	$types  = wp_list_pluck( get_terms( array( 'taxonomy' => 'home_type', 'hide_empty' => false ) ), 'name', 'term_id' );
	$agents = wp_list_pluck( get_posts( array( 'post_type' => 'agent', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ), 'post_title', 'ID' );
	$number = function ( $key, $step, $placeholder = '' ) use ( $m ) {
		printf( '<input type="number" min="0" step="%3$s" name="%1$s" id="%1$s" value="%2$s" placeholder="%4$s">', esc_attr( $key ), esc_attr( $m( $key ) ), esc_attr( $step ), esc_attr( $placeholder ) );
	};
	?>
	<div class="lk-fields">
		<fieldset class="lk-group">
			<legend>Sale</legend>
			<div class="lk-row" style="--cols:minmax(9rem,13rem) minmax(9rem,12rem) minmax(12rem,1fr)">
				<div class="lk-field"><label for="listing_price">Price (CAD)</label><?php $number( 'listing_price', '1000', '2195000' ); ?><span class="lk-hint">Whole dollars, no commas</span></div>
				<div class="lk-field"><label for="listing_status">Status</label><?php larkline_site_select( 'listing_status', array_combine( larkline_site_statuses(), larkline_site_statuses() ), $m( 'listing_status' ) ); ?></div>
				<div class="lk-field"><label for="listing_agent">Agent</label><?php larkline_site_select( 'listing_agent', $agents, $m( 'listing_agent' ), 'Choose' ); ?></div>
			</div>
		</fieldset>
		<fieldset class="lk-group">
			<legend>Location</legend>
			<div class="lk-row" style="--cols:minmax(11rem,15rem) minmax(14rem,1fr)">
				<div class="lk-field"><label for="listing_neighbourhood">Neighbourhood</label><?php larkline_site_select( 'listing_neighbourhood', $hoods, larkline_site_term_choice( 'neighbourhood', $post->ID ), 'Choose' ); ?></div>
				<div class="lk-field"><label for="listing_cross_streets">Cross streets</label><input type="text" name="listing_cross_streets" id="listing_cross_streets" value="<?php echo esc_attr( $m( 'listing_cross_streets' ) ); ?>" placeholder="Water St &amp; Abbott St"><span class="lk-hint">Never a house number</span></div>
			</div>
		</fieldset>
		<fieldset class="lk-group">
			<legend>The property</legend>
			<div class="lk-row" style="--cols:minmax(10rem,14rem) minmax(6rem,8rem) minmax(6rem,8rem) minmax(8rem,10rem)">
				<div class="lk-field"><label for="listing_home_type">Property type</label><?php larkline_site_select( 'listing_home_type', $types, larkline_site_term_choice( 'home_type', $post->ID ), 'Choose' ); ?></div>
				<div class="lk-field"><label for="listing_beds">Bedrooms</label><?php $number( 'listing_beds', '1' ); ?></div>
				<div class="lk-field"><label for="listing_baths">Bathrooms</label><?php $number( 'listing_baths', '0.5' ); ?></div>
				<div class="lk-field"><label for="listing_sqft">Size (sq ft)</label><?php $number( 'listing_sqft', '1' ); ?></div>
			</div>
		</fieldset>
		<fieldset class="lk-group">
			<legend>Photos</legend>
			<div class="lk-row" style="--cols:minmax(14rem,1fr) auto">
				<div class="lk-field"><label for="listing_gallery">More photos</label><input type="text" name="listing_gallery" id="listing_gallery" value="<?php echo esc_attr( $m( 'listing_gallery' ) ); ?>" placeholder="Image IDs, separated by commas"><span class="lk-hint">The featured image is the main photo. Up to four more show next to it.</span></div>
				<div class="lk-field lk-field--button"><button type="button" class="button" id="larkline-gallery-pick">Choose photos</button></div>
			</div>
		</fieldset>
		<fieldset class="lk-group">
			<legend>Where it shows</legend>
			<div class="lk-row" style="--cols:max-content max-content">
				<label class="lk-check"><input type="checkbox" name="listing_featured" value="1"<?php checked( $m( 'listing_featured' ) ); ?>> Featured (large card)</label>
				<label class="lk-check"><input type="checkbox" name="listing_on_home" value="1"<?php checked( $m( 'listing_on_home' ) ); ?>> Show on the homepage</label>
			</div>
		</fieldset>
	</div>
	<?php
}

function larkline_site_agent_box( $post ) {
	wp_nonce_field( 'larkline_site_save', 'larkline_site_nonce' );
	$m       = function ( $key ) use ( $post ) {
		return get_post_meta( $post->ID, $key, true );
	};
	$current = wp_list_pluck( (array) get_the_terms( $post->ID, 'neighbourhood' ), 'term_id' );
	?>
	<div class="lk-fields">
		<fieldset class="lk-group">
			<legend>About</legend>
			<div class="lk-row" style="--cols:minmax(12rem,18rem)">
				<div class="lk-field"><label for="agent_role">Job title</label><input type="text" name="agent_role" id="agent_role" value="<?php echo esc_attr( $m( 'agent_role' ) ); ?>" placeholder="Senior agent"></div>
			</div>
			<div class="lk-row" style="--cols:minmax(14rem,1fr)">
				<div class="lk-field"><label for="agent_line">Personal line</label><textarea name="agent_line" id="agent_line" rows="3"><?php echo esc_textarea( $m( 'agent_line' ) ); ?></textarea><span class="lk-hint">One or two sentences, in their own words. The portrait is the featured image.</span></div>
			</div>
		</fieldset>
		<fieldset class="lk-group">
			<legend>Contact</legend>
			<div class="lk-row" style="--cols:minmax(9rem,12rem) minmax(9rem,12rem) minmax(14rem,1fr)">
				<div class="lk-field"><label for="agent_phone">Phone</label><input type="tel" name="agent_phone" id="agent_phone" value="<?php echo esc_attr( $m( 'agent_phone' ) ); ?>" placeholder="604-555-0101"></div>
				<div class="lk-field"><label for="agent_whatsapp">WhatsApp</label><input type="text" name="agent_whatsapp" id="agent_whatsapp" value="<?php echo esc_attr( $m( 'agent_whatsapp' ) ); ?>" placeholder="16045550111"><span class="lk-hint">Digits only, with 1 in front</span></div>
				<div class="lk-field"><label for="agent_email">Email</label><input type="email" name="agent_email" id="agent_email" value="<?php echo esc_attr( $m( 'agent_email' ) ); ?>"></div>
			</div>
		</fieldset>
		<fieldset class="lk-group">
			<legend>Neighbourhoods</legend>
			<div class="lk-checks">
				<?php foreach ( get_terms( array( 'taxonomy' => 'neighbourhood', 'hide_empty' => false ) ) as $term ) : ?>
					<label class="lk-check"><input type="checkbox" name="agent_neighbourhoods[]" value="<?php echo (int) $term->term_id; ?>"<?php checked( in_array( $term->term_id, $current, true ) ); ?>> <?php echo esc_html( $term->name ); ?></label>
				<?php endforeach; ?>
			</div>
		</fieldset>
	</div>
	<?php
}

/* Layout of the boxes above: related fields side by side, each column as wide as its content
   needs, and one column when the box is narrow (a phone, or the sidebar). */
add_action( 'admin_head', 'larkline_site_field_styles' );
function larkline_site_field_styles() {
	$screen = get_current_screen();
	if ( ! $screen || 'post' !== $screen->base ) {
		return;
	}
	?>
	<style>
	.lk-fields{container-type:inline-size;display:flex;flex-direction:column;gap:16px;margin:4px 0}
	.lk-group{margin:0;padding:0;border:0;min-width:0}
	.lk-group legend{float:left;width:100%;padding:0 0 8px;font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#646970}
	.lk-group + .lk-group{padding-top:14px;border-top:1px solid #f0f0f1}
	.lk-group > legend + *{clear:both}
	.lk-row{display:grid;grid-template-columns:var(--cols,1fr);gap:12px 20px;align-items:start}
	.lk-row + .lk-row{margin-top:12px}
	.lk-field{display:flex;flex-direction:column;gap:4px;min-width:0}
	.lk-field label{font-weight:600}
	.lk-field input[type=text],.lk-field input[type=number],.lk-field input[type=tel],.lk-field input[type=email],.lk-field select,.lk-field textarea{width:100%;max-width:none;margin:0}
	.lk-field--button{align-self:start;padding-top:22px}
	.lk-hint{font-size:12px;color:#646970}
	.lk-checks{display:grid;grid-template-columns:repeat(auto-fill,minmax(8.5rem,1fr));gap:6px 16px}
	.lk-check{display:flex;align-items:center;gap:6px}
	@container (max-width:36rem){
		.lk-row{grid-template-columns:minmax(0,1fr)}
		.lk-row[style*="max-content"]{grid-template-columns:max-content}
		.lk-field--button{padding-top:0}
	}
	</style>
	<?php
}

function larkline_site_post_box( $post ) {
	wp_nonce_field( 'larkline_site_save', 'larkline_site_nonce' );
	$current = wp_list_pluck( (array) get_the_terms( $post->ID, 'neighbourhood' ), 'term_id' );
	echo '<p class="description">The agents for these neighbourhoods are shown under the article.</p>';
	echo '<div class="lk-fields"><div class="lk-checks">';
	foreach ( get_terms( array( 'taxonomy' => 'neighbourhood', 'hide_empty' => false ) ) as $term ) {
		printf( '<label class="lk-check"><input type="checkbox" name="post_neighbourhoods[]" value="%d"%s> %s</label>', (int) $term->term_id, checked( in_array( $term->term_id, $current, true ), true, false ), esc_html( $term->name ) );
	}
	echo '</div></div>';
}

function larkline_site_guide_box( $post ) {
	wp_nonce_field( 'larkline_site_save', 'larkline_site_nonce' );
	$agents = wp_list_pluck( get_posts( array( 'post_type' => 'agent', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ), 'post_title', 'ID' );
	echo '<div class="lk-fields"><div class="lk-field"><label for="guide_agent">Agent for this neighbourhood</label>';
	larkline_site_select( 'guide_agent', $agents, get_post_meta( $post->ID, 'guide_agent', true ), 'Choose' );
	echo '</div></div><p class="description">The page slug matches the neighbourhood, so its homes appear on the guide. The featured image is the hero photo and the tile on the homepage. The excerpt is the short line on the tile.</p>';
}

add_action( 'save_post', 'larkline_site_save', 10, 2 );
function larkline_site_save( $post_id, $post ) {
	if ( ! isset( $_POST['larkline_site_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['larkline_site_nonce'] ) ), 'larkline_site_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = function ( $key ) {
		return isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- Sanitised per field below.
	};

	if ( 'listing' === $post->post_type ) {
		update_post_meta( $post_id, 'listing_price', absint( $in( 'listing_price' ) ) );
		$status = sanitize_text_field( (string) $in( 'listing_status' ) );
		update_post_meta( $post_id, 'listing_status', in_array( $status, larkline_site_statuses(), true ) ? $status : 'For sale' );
		update_post_meta( $post_id, 'listing_cross_streets', sanitize_text_field( (string) $in( 'listing_cross_streets' ) ) );
		update_post_meta( $post_id, 'listing_beds', (string) absint( $in( 'listing_beds' ) ) );
		update_post_meta( $post_id, 'listing_baths', (string) ( floor( (float) $in( 'listing_baths' ) * 2 ) / 2 ) );
		update_post_meta( $post_id, 'listing_sqft', absint( $in( 'listing_sqft' ) ) );
		$agent = absint( $in( 'listing_agent' ) );
		update_post_meta( $post_id, 'listing_agent', 'agent' === get_post_type( $agent ) ? $agent : 0 );
		update_post_meta( $post_id, 'listing_featured', (bool) $in( 'listing_featured' ) );
		update_post_meta( $post_id, 'listing_on_home', (bool) $in( 'listing_on_home' ) );
		update_post_meta( $post_id, 'listing_gallery', implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $in( 'listing_gallery' ) ) ) ) ) );
		wp_set_object_terms( $post_id, absint( $in( 'listing_neighbourhood' ) ) ? array( absint( $in( 'listing_neighbourhood' ) ) ) : array(), 'neighbourhood' );
		wp_set_object_terms( $post_id, absint( $in( 'listing_home_type' ) ) ? array( absint( $in( 'listing_home_type' ) ) ) : array(), 'home_type' );
	}

	if ( 'agent' === $post->post_type ) {
		foreach ( array( 'agent_role', 'agent_phone', 'agent_whatsapp' ) as $key ) {
			update_post_meta( $post_id, $key, sanitize_text_field( (string) $in( $key ) ) );
		}
		update_post_meta( $post_id, 'agent_email', sanitize_email( (string) $in( 'agent_email' ) ) );
		update_post_meta( $post_id, 'agent_line', sanitize_textarea_field( (string) $in( 'agent_line' ) ) );
		wp_set_object_terms( $post_id, array_map( 'absint', (array) $in( 'agent_neighbourhoods' ) ), 'neighbourhood' );
	}

	if ( 'post' === $post->post_type ) {
		wp_set_object_terms( $post_id, array_map( 'absint', (array) $in( 'post_neighbourhoods' ) ), 'neighbourhood' );
	}

	if ( 'page' === $post->post_type && null !== $in( 'guide_agent' ) ) {
		$agent = absint( $in( 'guide_agent' ) );
		update_post_meta( $post_id, 'guide_agent', 'agent' === get_post_type( $agent ) ? $agent : 0 );
	}
}

/* The photo picker for the listing gallery. */
add_action( 'admin_enqueue_scripts', 'larkline_site_gallery_picker' );
function larkline_site_gallery_picker( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'listing' !== get_post_type() ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script(
		'media-editor',
		"jQuery(function($){var f;$(document).on('click','#larkline-gallery-pick',function(e){e.preventDefault();if(!f){f=wp.media({title:'Listing photos',multiple:true,library:{type:'image'}});f.on('select',function(){var ids=f.state().get('selection').map(function(a){return a.id;});$('#listing_gallery').val(ids.join(','));});}f.open();});});"
	);
}

/* Agents see only their own listings in the admin list. */
add_action( 'pre_get_posts', 'larkline_site_own_listings' );
function larkline_site_own_listings( $query ) {
	if ( is_admin() && $query->is_main_query() && 'listing' === $query->get( 'post_type' ) && ! current_user_can( 'edit_others_listings' ) ) {
		$query->set( 'author', get_current_user_id() );
	}
}
