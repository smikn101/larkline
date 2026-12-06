/**
 * Larkline: listings, agents and neighbourhoods.
 *
 * Post types, taxonomies and the Agent role, so each agent can edit only their
 * own listings. Also the small helpers the Larkline field snippets share.
 * Each field group (listing, agent, article, guide) has its own snippet.
 */

add_action( 'init', 'larkline_site_register_content', 5 );
function larkline_site_register_content() {
	/* Taxonomies first, so /properties/area/{slug}/ and /properties/type/{slug}/ win over listing addresses. */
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
			'rewrite'           => array( 'slug' => 'properties/area', 'with_front' => false ),
			'query_var'         => true,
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
			'rewrite'           => array( 'slug' => 'properties/type', 'with_front' => false ),
			'query_var'         => true,
		)
	);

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

/* Shared helpers for the Larkline field snippets. */

/* A label with an optional required mark. */
function larkline_fields_label( $for, $text, $required = false ) {
	printf(
		'<label class="lkf-label" for="%s">%s%s</label>',
		esc_attr( $for ),
		esc_html( $text ),
		$required ? '<span class="lkf-req" aria-hidden="true">*</span><span class="screen-reader-text"> (required)</span>' : ''
	);
}

/* A short hint under a single input. */
function larkline_fields_help( $text ) {
	printf( '<p class="lkf-help">%s</p>', esc_html( $text ) );
}

/* A dropdown. */
function larkline_fields_select( $name, $options, $current, $empty = '' ) {
	printf( '<select name="%1$s" id="%1$s">', esc_attr( $name ) );
	if ( $empty ) {
		printf( '<option value="">%s</option>', esc_html( $empty ) );
	}
	foreach ( $options as $value => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( (string) $current, (string) $value, false ), esc_html( $label ) );
	}
	echo '</select>';
}

/* A checkbox that always sends a value, so unticking it saves. */
function larkline_fields_checkbox( $name, $label, $checked ) {
	printf(
		'<label class="lkf-check"><input type="hidden" name="%1$s" value="0"><input type="checkbox" name="%1$s" id="%1$s" value="1"%2$s> %3$s</label>',
		esc_attr( $name ),
		checked( (bool) $checked, true, false ),
		esc_html( $label )
	);
}

/* Terms of a taxonomy as ID => name. */
function larkline_fields_terms( $taxonomy ) {
	$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false ) );
	return is_wp_error( $terms ) ? array() : wp_list_pluck( $terms, 'name', 'term_id' );
}

/* The first term ID of a post, or 0. */
function larkline_fields_term( $taxonomy, $post_id ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return $terms && ! is_wp_error( $terms ) ? (int) $terms[0]->term_id : 0;
}

/* All term IDs of a post. */
function larkline_fields_term_ids( $taxonomy, $post_id ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return $terms && ! is_wp_error( $terms ) ? array_map( 'intval', wp_list_pluck( $terms, 'term_id' ) ) : array();
}

/* Agents as ID => name, in team order. */
function larkline_fields_agents() {
	return wp_list_pluck( get_posts( array( 'post_type' => 'agent', 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ), 'post_title', 'ID' );
}

/* A searchable picker with checkboxes. Each checkbox keeps the field's name. */
function larkline_fields_picker( $name, $id, $options, $selected, $search_label ) {
	$selected = array_map( 'intval', (array) $selected );
	printf( '<div class="lkf-picker" data-lkf-picker><input type="hidden" name="%s[]" value="0">', esc_attr( $name ) );
	printf(
		'<button type="button" class="lkf-picker-toggle" id="%1$s" aria-expanded="false" aria-controls="%1$s-panel"><span class="lkf-picker-count">%2$s</span><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>',
		esc_attr( $id ),
		esc_html( $selected ? count( $selected ) . ' chosen' : 'None chosen' )
	);
	printf( '<div class="lkf-picker-panel" id="%s-panel" hidden>', esc_attr( $id ) );
	printf( '<div class="lkf-picker-search"><input type="search" placeholder="%1$s" aria-label="%1$s" autocomplete="off"></div><ul class="lkf-picker-list">', esc_attr( $search_label ) );
	foreach ( $options as $value => $label ) {
		printf( '<li><label><input type="checkbox" name="%s[]" value="%d"%s> %s</label></li>', esc_attr( $name ), (int) $value, checked( in_array( (int) $value, $selected, true ), true, false ), esc_html( $label ) );
	}
	echo '</ul><p class="lkf-picker-none" hidden>No matches</p></div>';
	$names = array_intersect_key( $options, array_flip( $selected ) );
	printf( '<ul class="lkf-picker-chosen"%s>', $names ? '' : ' hidden' );
	foreach ( $names as $label ) {
		printf( '<li>%s</li>', esc_html( $label ) );
	}
	echo '</ul></div>';
}

/* The nonce that also tells the save that this group was on the screen. */
function larkline_fields_nonce( $group ) {
	wp_nonce_field( 'larkline_fields_' . $group, 'larkline_fields_' . $group );
}

/* Whether a group may save: its nonce, not an autosave or revision, and the right to edit. */
function larkline_fields_can_save( $post_id, $group ) {
	$key = 'larkline_fields_' . $group;
	if ( empty( $_POST[ $key ] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ $key ] ) ), $key ) ) {
		return false;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return false;
	}
	return current_user_can( 'edit_post', $post_id );
}

/* The sent value of a field, or null when it was not on the screen. */
function larkline_fields_posted( $key ) {
	return array_key_exists( $key, $_POST ) ? wp_unslash( $_POST[ $key ] ) : null; // phpcs:ignore WordPress.Security -- Checked by larkline_fields_can_save; sanitised by the meta's sanitize_callback.
}

/* Save meta keys that were sent. Sanitising happens in each key's sanitize_callback. */
function larkline_fields_save_meta( $post_id, $keys ) {
	foreach ( $keys as $key ) {
		$value = larkline_fields_posted( $key );
		if ( null !== $value ) {
			update_post_meta( $post_id, $key, $value );
		}
	}
}

/* Save a taxonomy from a field, only when it was sent. */
function larkline_fields_save_terms( $post_id, $key, $taxonomy ) {
	$value = larkline_fields_posted( $key );
	if ( null !== $value ) {
		wp_set_object_terms( $post_id, array_values( array_filter( array_map( 'absint', (array) $value ) ) ), $taxonomy );
	}
}

/* Put a box first in the main column, even after someone has dragged boxes around. */
function larkline_fields_box_first( $order, $box ) {
	if ( ! is_array( $order ) ) {
		return $order;
	}
	foreach ( $order as $context => $ids ) {
		$order[ $context ] = implode( ',', array_diff( array_filter( explode( ',', (string) $ids ) ), array( $box ) ) );
	}
	$order['normal'] = trim( $box . ',' . ( $order['normal'] ?? '' ), ',' );
	return $order;
}

/* Who may change a field: anyone who may edit the post. */
function larkline_fields_auth( $allowed, $meta_key, $post_id ) {
	return current_user_can( 'edit_post', $post_id );
}

/* Load the shared scripts' dependencies on edit screens. */
add_action( 'admin_enqueue_scripts', 'larkline_fields_assets' );
function larkline_fields_assets( $hook ) {
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_script( 'jquery-ui-sortable' );
		if ( 'listing' === get_post_type() || 'listing' === ( $_GET['post_type'] ?? '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_enqueue_media();
		}
	}
}

/* Agents see only their own listings in the admin list. */
add_action( 'pre_get_posts', 'larkline_site_own_listings' );
function larkline_site_own_listings( $query ) {
	if ( is_admin() && $query->is_main_query() && 'listing' === $query->get( 'post_type' ) && ! current_user_can( 'edit_others_listings' ) ) {
		$query->set( 'author', get_current_user_id() );
	}
}
