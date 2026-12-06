<?php
/**
 * Larkline: leads.
 *
 * A small lead manager for the valuation form. Every Fluent Forms submission of
 * that form is a lead. Adds a "Leads" admin menu item with three tabs: Leads,
 * Statuses and Access. Self-contained: turn this snippet off and the menu goes,
 * the form and its entries stay untouched. Status and notes are saved as
 * Fluent Forms submission meta, so they stay with each entry.
 */

if ( ! is_admin() ) {
	return;
}

/* ---------------------------------------------------------------- Data */

/* The valuation form: the ID saved by the theme setup, or the form named "Larkline valuation request". */
function larkline_leads_form_id() {
	$id = (int) get_option( 'larkline_valuation_form' );
	if ( $id ) {
		return $id;
	}
	global $wpdb;
	return (int) $wpdb->get_var( "SELECT id FROM {$wpdb->prefix}fluentform_forms WHERE title LIKE 'Larkline valuation%' ORDER BY id DESC LIMIT 1" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Fixed string.
}

function larkline_leads_default_statuses() {
	return array(
		array( 'id' => 'new', 'label' => 'New', 'color' => '#2271b1' ),
		array( 'id' => 'contacted', 'label' => 'Contacted', 'color' => '#bd8600' ),
		array( 'id' => 'visit-planned', 'label' => 'Visit planned', 'color' => '#7e3bd0' ),
		array( 'id' => 'won', 'label' => 'Won', 'color' => '#00a32a' ),
		array( 'id' => 'lost', 'label' => 'Lost', 'color' => '#787c82' ),
	);
}

/* Colour maths: a pill always gets text with at least 4.5:1 contrast. */
function larkline_leads_rgb( $hex ) {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = preg_replace( '/(.)/', '$1$1', $hex );
	}
	return array_map( 'hexdec', str_split( $hex, 2 ) );
}

function larkline_leads_lum( $hex ) {
	$c = array_map(
		function ( $v ) {
			$v /= 255;
			return $v <= 0.03928 ? $v / 12.92 : pow( ( $v + 0.055 ) / 1.055, 2.4 );
		},
		larkline_leads_rgb( $hex )
	);
	return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}

function larkline_leads_ratio( $a, $b ) {
	$x = larkline_leads_lum( $a ) + 0.05;
	$y = larkline_leads_lum( $b ) + 0.05;
	return max( $x, $y ) / min( $x, $y );
}

function larkline_leads_mix( $hex, $to, $amount ) {
	$a = larkline_leads_rgb( $hex );
	$b = larkline_leads_rgb( $to );
	$o = '#';
	for ( $i = 0; $i < 3; $i++ ) {
		$o .= str_pad( dechex( (int) round( $a[ $i ] + ( $b[ $i ] - $a[ $i ] ) * $amount ) ), 2, '0', STR_PAD_LEFT );
	}
	return $o;
}

function larkline_leads_pill( $hex ) {
	$fg = larkline_leads_ratio( $hex, '#ffffff' ) >= larkline_leads_ratio( $hex, '#1d2327' ) ? '#ffffff' : '#1d2327';
	$bg = $hex;
	for ( $i = 0; $i < 20 && larkline_leads_ratio( $bg, $fg ) < 4.5; $i++ ) {
		$bg = larkline_leads_mix( $bg, '#ffffff' === $fg ? '#000000' : '#ffffff', 0.08 );
	}
	return array( $bg, $fg );
}

function larkline_leads_statuses() {
	$saved = get_option( 'larkline_lead_statuses' );
	$out   = array();
	if ( is_array( $saved ) ) {
		foreach ( $saved as $s ) {
			$id    = isset( $s['id'] ) ? sanitize_key( $s['id'] ) : '';
			$label = isset( $s['label'] ) ? trim( (string) $s['label'] ) : '';
			if ( $id && '' !== $label ) {
				$color = sanitize_hex_color( isset( $s['color'] ) ? $s['color'] : '' );
				$out[] = array( 'id' => $id, 'label' => $label, 'color' => $color ? $color : '#787c82' );
			}
		}
	}
	if ( ! $out ) {
		$out = larkline_leads_default_statuses();
	}
	foreach ( $out as &$s ) {
		list( $s['bg'], $s['fg'] ) = larkline_leads_pill( $s['color'] );
	}
	return $out;
}

function larkline_leads_default_status_id( $statuses ) {
	foreach ( $statuses as $s ) {
		if ( 'new' === $s['id'] ) {
			return 'new';
		}
	}
	return $statuses[0]['id'];
}

function larkline_leads_can_access( $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : get_current_user_id();
	if ( ! $user_id ) {
		return false;
	}
	if ( user_can( $user_id, 'manage_options' ) ) {
		return true;
	}
	$allowed = get_option( 'larkline_lead_users' );
	return is_array( $allowed ) && in_array( $user_id, array_map( 'intval', $allowed ), true );
}

/* Submission meta (status and notes live next to the Fluent Forms entry). */
function larkline_leads_meta_get( $id, $key ) {
	global $wpdb;
	return $wpdb->get_var( $wpdb->prepare( "SELECT value FROM {$wpdb->prefix}fluentform_submission_meta WHERE response_id = %d AND meta_key = %s ORDER BY id DESC LIMIT 1", $id, $key ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Table name.
}

function larkline_leads_meta_set( $id, $key, $value ) {
	global $wpdb;
	$table = $wpdb->prefix . 'fluentform_submission_meta';
	$now   = current_time( 'mysql' );
	$row   = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE response_id = %d AND meta_key = %s LIMIT 1", $id, $key ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Table name.
	if ( $row ) {
		$wpdb->update( $table, array( 'value' => $value, 'updated_at' => $now ), array( 'id' => (int) $row ) );
	} else {
		$wpdb->insert(
			$table,
			array(
				'response_id' => $id,
				'form_id'     => larkline_leads_form_id(),
				'meta_key'    => $key,
				'value'       => $value,
				'created_at'  => $now,
				'updated_at'  => $now,
			)
		);
	}
}

function larkline_leads_val( $v ) {
	if ( is_array( $v ) ) {
		$flat = array();
		array_walk_recursive( $v, function ( $x ) use ( &$flat ) {
			if ( '' !== trim( (string) $x ) ) {
				$flat[] = trim( (string) $x );
			}
		} );
		return implode( ', ', $flat );
	}
	return trim( (string) $v );
}

function larkline_leads_name( $data, $id ) {
	$name = isset( $data['full_name'] ) ? larkline_leads_val( $data['full_name'] ) : '';
	return '' !== $name ? $name : sprintf( 'Lead %d', $id );
}

function larkline_leads_get( $id ) {
	global $wpdb;
	$form = larkline_leads_form_id();
	if ( ! $form || ! $id ) {
		return null;
	}
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT id, response, created_at FROM {$wpdb->prefix}fluentform_submissions WHERE id = %d AND form_id = %d AND status <> 'trashed'", $id, $form ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Table name.
	if ( ! $row ) {
		return null;
	}
	$data = json_decode( $row->response, true );
	$data = is_array( $data ) ? $data : array();
	return array( 'id' => (int) $row->id, 'data' => $data, 'created' => $row->created_at, 'name' => larkline_leads_name( $data, (int) $row->id ) );
}

function larkline_leads_status_of( $id, $statuses ) {
	$stored = larkline_leads_meta_get( $id, 'larkline_lead_status' );
	foreach ( $statuses as $s ) {
		if ( $s['id'] === $stored ) {
			return $stored;
		}
	}
	return larkline_leads_default_status_id( $statuses );
}

function larkline_leads_list( $page, $per = 25 ) {
	global $wpdb;
	$form = larkline_leads_form_id();
	$out  = array( 'items' => array(), 'total' => 0, 'pages' => 1 );
	if ( ! $form ) {
		return $out;
	}
	$table        = $wpdb->prefix . 'fluentform_submissions';
	$out['total'] = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE form_id = %d AND status <> 'trashed'", $form ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Table name.
	$out['pages'] = max( 1, (int) ceil( $out['total'] / $per ) );
	$rows         = $wpdb->get_results( $wpdb->prepare( "SELECT id, response, created_at FROM {$table} WHERE form_id = %d AND status <> 'trashed' ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d", $form, $per, ( $page - 1 ) * $per ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Table name.
	if ( ! $rows ) {
		return $out;
	}
	$statuses = larkline_leads_statuses();
	$ids      = array_map( 'intval', wp_list_pluck( $rows, 'id' ) );
	$stored   = array();
	$metas    = $wpdb->get_results( "SELECT response_id, value FROM {$wpdb->prefix}fluentform_submission_meta WHERE meta_key = 'larkline_lead_status' AND response_id IN (" . implode( ',', $ids ) . ') ORDER BY id ASC' ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Integer IDs.
	foreach ( $metas as $m ) {
		$stored[ (int) $m->response_id ] = $m->value;
	}
	$known   = wp_list_pluck( $statuses, 'id' );
	$default = larkline_leads_default_status_id( $statuses );
	foreach ( $rows as $r ) {
		$data   = json_decode( $r->response, true );
		$data   = is_array( $data ) ? $data : array();
		$sid    = isset( $stored[ (int) $r->id ] ) && in_array( $stored[ (int) $r->id ], $known, true ) ? $stored[ (int) $r->id ] : $default;
		$hood   = isset( $data['neighbourhood'] ) ? larkline_leads_val( $data['neighbourhood'] ) : '';
		$out['items'][] = array(
			'id'      => (int) $r->id,
			'name'    => larkline_leads_name( $data, (int) $r->id ),
			'hood'    => $hood,
			'date'    => mysql2date( 'M j, Y', $r->created_at ),
			'status'  => $sid,
		);
	}
	return $out;
}

function larkline_leads_notes( $id ) {
	$raw   = larkline_leads_meta_get( $id, 'larkline_lead_notes' );
	$notes = $raw ? json_decode( $raw, true ) : array();
	return is_array( $notes ) ? $notes : array();
}

/* ---------------------------------------------------------------- Menu and assets */

add_action(
	'admin_menu',
	function () {
		if ( ! larkline_leads_can_access() ) {
			return;
		}
		add_menu_page( 'Leads', 'Leads', 'read', 'larkline-leads', 'larkline_leads_render', 'dashicons-id-alt', 22 );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'toplevel_page_larkline-leads' !== $hook || ! larkline_leads_can_access() ) {
			return;
		}
		wp_enqueue_style( 'dashicons' );
		wp_register_style( 'larkline-leads', false, array( 'dashicons' ), '1' );
		wp_enqueue_style( 'larkline-leads' );
		wp_add_inline_style( 'larkline-leads', larkline_leads_css() );
		wp_register_script( 'larkline-leads', '', array(), '1', true );
		wp_enqueue_script( 'larkline-leads' );
		$config = array(
			'ajax'    => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'larkline_leads' ),
			'base'    => admin_url( 'admin.php?page=larkline-leads' ),
			'default' => larkline_leads_default_status_id( larkline_leads_statuses() ),
		);
		wp_add_inline_script( 'larkline-leads', 'window.larklineLeads=' . wp_json_encode( $config ) . ';' . larkline_leads_js(), 'after' );
	}
);

/* ---------------------------------------------------------------- Views */

function larkline_leads_icon( $name ) {
	return '<span class="dashicons dashicons-' . esc_attr( $name ) . '" aria-hidden="true"></span>';
}

function larkline_leads_status_select( $lead_id, $current, $statuses, $name ) {
	$cur = $statuses[0];
	foreach ( $statuses as $s ) {
		if ( $s['id'] === $current ) {
			$cur = $s;
		}
	}
	ob_start();
	?>
	<span class="lkl-pillselect" style="--bg:<?php echo esc_attr( $cur['bg'] ); ?>;--fg:<?php echo esc_attr( $cur['fg'] ); ?>">
		<select class="lkl-status" data-lead="<?php echo (int) $lead_id; ?>" data-current="<?php echo esc_attr( $cur['id'] ); ?>" aria-label="<?php echo esc_attr( 'Status for ' . $name ); ?>">
			<?php foreach ( $statuses as $s ) : ?>
				<option value="<?php echo esc_attr( $s['id'] ); ?>" data-bg="<?php echo esc_attr( $s['bg'] ); ?>" data-fg="<?php echo esc_attr( $s['fg'] ); ?>" <?php selected( $s['id'], $cur['id'] ); ?>><?php echo esc_html( $s['label'] ); ?></option>
			<?php endforeach; ?>
		</select>
	</span>
	<?php
	return ob_get_clean();
}

function larkline_leads_note_html( $note ) {
	$user = get_userdata( (int) $note['user'] );
	$can  = current_user_can( 'manage_options' ) || (int) $note['user'] === get_current_user_id();
	ob_start();
	?>
	<li class="lkl-note" data-note="<?php echo esc_attr( $note['id'] ); ?>">
		<div class="lkl-note-head">
			<span><strong><?php echo esc_html( $user ? $user->display_name : 'Someone' ); ?></strong> <span class="lkl-soft"><?php echo esc_html( mysql2date( 'M j, Y, g:i a', $note['time'] ) ); ?></span></span>
			<?php if ( $can ) : ?>
				<button type="button" class="lkl-btn lkl-btn-danger lkl-small" data-delete-note><?php echo larkline_leads_icon( 'trash' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above. ?>Delete</button>
			<?php endif; ?>
		</div>
		<p class="lkl-note-text"><?php echo nl2br( esc_html( $note['text'] ) ); ?></p>
	</li>
	<?php
	return ob_get_clean();
}

function larkline_leads_status_row( $s ) {
	list( $bg, $fg ) = larkline_leads_pill( $s['color'] );
	ob_start();
	?>
	<li class="lkl-edit-row" data-id="<?php echo esc_attr( $s['id'] ); ?>" style="--bg:<?php echo esc_attr( $bg ); ?>;--fg:<?php echo esc_attr( $fg ); ?>">
		<input type="color" class="lkl-color" value="<?php echo esc_attr( $s['color'] ); ?>" aria-label="Colour">
		<input type="text" class="lkl-label" value="<?php echo esc_attr( $s['label'] ); ?>" maxlength="40" aria-label="Status name" placeholder="Status name">
		<span class="lkl-row-actions">
			<button type="button" class="lkl-btn lkl-btn-quiet lkl-icon" data-move="up" aria-label="Move up"><?php echo larkline_leads_icon( 'arrow-up-alt2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above. ?></button>
			<button type="button" class="lkl-btn lkl-btn-quiet lkl-icon" data-move="down" aria-label="Move down"><?php echo larkline_leads_icon( 'arrow-down-alt2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above. ?></button>
			<button type="button" class="lkl-btn lkl-btn-danger lkl-small" data-delete-status><?php echo larkline_leads_icon( 'trash' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above. ?>Delete</button>
		</span>
	</li>
	<?php
	return ob_get_clean();
}

function larkline_leads_view_list( $statuses ) {
	$page = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only paging.
	$list = larkline_leads_list( $page );
	if ( ! $list['items'] ) {
		?>
		<div class="lkl-card lkl-empty">
			<p class="lkl-empty-title">No leads yet</p>
			<p class="lkl-soft">When someone asks for a valuation, they will show up here, newest first.</p>
		</div>
		<?php
		return;
	}
	?>
	<ul class="lkl-card lkl-rows">
		<?php foreach ( $list['items'] as $lead ) : ?>
			<li class="lkl-row">
				<div class="lkl-main">
					<a class="lkl-name" href="<?php echo esc_url( add_query_arg( array( 'page' => 'larkline-leads', 'lead' => $lead['id'] ), admin_url( 'admin.php' ) ) ); ?>"><?php echo esc_html( $lead['name'] ); ?></a>
					<span class="lkl-meta"><?php echo esc_html( $lead['hood'] ? $lead['hood'] . ' · ' . $lead['date'] : $lead['date'] ); ?></span>
				</div>
				<div class="lkl-status-cell">
					<span class="lkl-saved" role="status" aria-live="polite"></span>
					<?php echo larkline_leads_status_select( $lead['id'], $lead['status'], $statuses, $lead['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside. ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( $list['pages'] > 1 ) : ?>
		<nav class="lkl-paging" aria-label="Pages">
			<?php if ( $page > 1 ) : ?>
				<a class="lkl-btn lkl-btn-outline" href="<?php echo esc_url( add_query_arg( array( 'page' => 'larkline-leads', 'paged' => $page - 1 ), admin_url( 'admin.php' ) ) ); ?>"><?php echo larkline_leads_icon( 'arrow-left-alt2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above. ?>Newer</a>
			<?php endif; ?>
			<span class="lkl-soft"><?php echo esc_html( $page . ' of ' . $list['pages'] ); ?></span>
			<?php if ( $page < $list['pages'] ) : ?>
				<a class="lkl-btn lkl-btn-outline" href="<?php echo esc_url( add_query_arg( array( 'page' => 'larkline-leads', 'paged' => $page + 1 ), admin_url( 'admin.php' ) ) ); ?>">Older<?php echo larkline_leads_icon( 'arrow-right-alt2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above. ?></a>
			<?php endif; ?>
		</nav>
	<?php endif; ?>
	<?php
}

function larkline_leads_view_detail( $lead, $statuses ) {
	$d     = $lead['data'];
	$known = array(
		'home'    => array(
			'neighbourhood' => 'Neighbourhood',
			'property_type' => 'Type of home',
			'cross_streets' => 'Cross streets',
			'bedrooms'      => 'Bedrooms',
			'bathrooms'     => 'Bathrooms',
			'size_sqft'     => 'Size (sq ft)',
			'timing'        => 'Thinking of selling',
		),
		'contact' => array(
			'email'          => 'Email',
			'phone'          => 'Phone',
			'contact_method' => 'Best way to reach them',
		),
	);
	$skip  = array( 'full_name' );
	foreach ( $known as $group ) {
		$skip = array_merge( $skip, array_keys( $group ) );
	}
	foreach ( $d as $key => $value ) {
		if ( in_array( $key, $skip, true ) || 0 === strpos( $key, '_' ) || false !== strpos( $key, 'fluent' ) || false !== strpos( $key, 'embded' ) ) {
			continue;
		}
		$known['home'][ $key ] = ucfirst( str_replace( '_', ' ', $key ) );
	}
	$current = larkline_leads_status_of( $lead['id'], $statuses );
	$notes   = larkline_leads_notes( $lead['id'] );
	?>
	<a class="lkl-back" href="<?php echo esc_url( add_query_arg( 'page', 'larkline-leads', admin_url( 'admin.php' ) ) ); ?>"><?php echo larkline_leads_icon( 'arrow-left-alt2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above. ?>All leads</a>
	<div class="lkl-card lkl-detail">
		<div class="lkl-head">
			<div>
				<h2 class="lkl-title"><?php echo esc_html( $lead['name'] ); ?></h2>
				<p class="lkl-meta">Received <?php echo esc_html( mysql2date( 'M j, Y \a\t g:i a', $lead['created'] ) ); ?></p>
			</div>
			<div class="lkl-status-cell">
				<span class="lkl-saved" role="status" aria-live="polite"></span>
				<?php echo larkline_leads_status_select( $lead['id'], $current, $statuses, $lead['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside. ?>
			</div>
		</div>
		<div class="lkl-groups">
			<?php
			foreach ( $known as $group => $fields ) :
				$rows = array();
				foreach ( $fields as $key => $label ) {
					$v = isset( $d[ $key ] ) ? larkline_leads_val( $d[ $key ] ) : '';
					if ( '' !== $v ) {
						$rows[ $label ] = array( $key, $v );
					}
				}
				if ( ! $rows ) {
					continue;
				}
				?>
				<section>
					<h3 class="lkl-group"><?php echo esc_html( 'home' === $group ? 'Home' : 'Contact' ); ?></h3>
					<dl class="lkl-facts">
						<?php foreach ( $rows as $label => $pair ) : ?>
							<dt><?php echo esc_html( $label ); ?></dt>
							<dd>
								<?php
								if ( 'email' === $pair[0] && is_email( $pair[1] ) ) {
									echo '<a href="mailto:' . esc_attr( $pair[1] ) . '">' . esc_html( $pair[1] ) . '</a>';
								} elseif ( 'phone' === $pair[0] ) {
									echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $pair[1] ) ) . '">' . esc_html( $pair[1] ) . '</a>';
								} else {
									echo esc_html( $pair[1] );
								}
								?>
							</dd>
						<?php endforeach; ?>
					</dl>
				</section>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="lkl-card lkl-notes-card">
		<h3 class="lkl-group">Notes</h3>
		<form class="lkl-note-form" data-lead="<?php echo (int) $lead['id']; ?>">
			<label class="screen-reader-text" for="lkl-note-text">New note</label>
			<textarea id="lkl-note-text" rows="3" maxlength="2000" placeholder="Add a note"></textarea>
			<div class="lkl-actions">
				<span class="lkl-saved" role="status" aria-live="polite"></span>
				<button type="submit" class="lkl-btn lkl-btn-primary" disabled>Save note</button>
			</div>
		</form>
		<ul class="lkl-notes">
			<?php foreach ( $notes as $note ) : ?>
				<?php echo larkline_leads_note_html( $note ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside. ?>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

function larkline_leads_view_statuses( $statuses ) {
	?>
	<form class="lkl-card lkl-form" id="lkl-statuses-form">
		<ul class="lkl-edit-list">
			<?php foreach ( $statuses as $s ) : ?>
				<?php echo larkline_leads_status_row( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside. ?>
			<?php endforeach; ?>
		</ul>
		<div class="lkl-actions lkl-actions-split">
			<button type="button" class="lkl-btn lkl-btn-outline" id="lkl-add-status"><?php echo larkline_leads_icon( 'plus-alt2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above. ?>Add status</button>
			<span class="lkl-actions">
				<span class="lkl-saved" role="status" aria-live="polite"></span>
				<button type="submit" class="lkl-btn lkl-btn-primary" disabled>Save</button>
			</span>
		</div>
	</form>
	<template id="lkl-tpl-status"><?php echo larkline_leads_status_row( array( 'id' => '', 'label' => '', 'color' => '#2271b1' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside. ?></template>
	<?php
}

function larkline_leads_view_access() {
	$ids    = get_option( 'larkline_lead_users' );
	$ids    = is_array( $ids ) ? array_map( 'intval', $ids ) : array();
	$users  = $ids ? get_users( array( 'include' => $ids, 'role__not_in' => array( 'administrator' ), 'orderby' => 'display_name' ) ) : array();
	$admins = get_users( array( 'role' => 'administrator', 'orderby' => 'display_name' ) );
	?>
	<form class="lkl-card lkl-form" id="lkl-access-form">
		<label class="lkl-field-label" for="lkl-user-search">People with access</label>
		<ul class="lkl-chips" id="lkl-chips">
			<?php foreach ( $admins as $u ) : ?>
				<li class="lkl-chip is-locked"><?php echo larkline_leads_icon( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above. ?><?php echo esc_html( $u->display_name ); ?></li>
			<?php endforeach; ?>
			<?php foreach ( $users as $u ) : ?>
				<li class="lkl-chip" data-id="<?php echo (int) $u->ID; ?>"><?php echo esc_html( $u->display_name ); ?><button type="button" class="lkl-chip-x" aria-label="<?php echo esc_attr( 'Remove ' . $u->display_name ); ?>"><?php echo larkline_leads_icon( 'no-alt' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above. ?></button></li>
			<?php endforeach; ?>
		</ul>
		<div class="lkl-search">
			<input type="search" id="lkl-user-search" placeholder="Search users by name or email" autocomplete="off">
			<ul class="lkl-results" id="lkl-results" hidden></ul>
		</div>
		<div class="lkl-actions">
			<span class="lkl-saved" role="status" aria-live="polite"></span>
			<button type="submit" class="lkl-btn lkl-btn-primary" disabled>Save</button>
		</div>
	</form>
	<?php
}

function larkline_leads_render() {
	if ( ! larkline_leads_can_access() ) {
		wp_die( esc_html__( 'You do not have access to this page.' ), 403 );
	}
	$is_admin = current_user_can( 'manage_options' );
	$tabs     = array( 'leads' => 'Leads', 'statuses' => 'Statuses' );
	if ( $is_admin ) {
		$tabs['access'] = 'Access';
	}
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'leads'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only tab.
	$tab = isset( $tabs[ $tab ] ) ? $tab : 'leads';
	$lead_id  = isset( $_GET['lead'] ) ? absint( $_GET['lead'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only.
	$statuses = larkline_leads_statuses();
	$lead     = $lead_id ? larkline_leads_get( $lead_id ) : null;
	?>
	<div class="wrap lkl" id="lkl">
		<header class="lkl-bar">
			<h1>Leads</h1>
			<nav class="lkl-tabs" role="tablist" aria-label="Leads sections">
				<?php foreach ( $tabs as $key => $label ) : ?>
					<a role="tab" id="lkl-tab-<?php echo esc_attr( $key ); ?>" aria-controls="lkl-panel-<?php echo esc_attr( $key ); ?>" aria-selected="<?php echo $key === $tab ? 'true' : 'false'; ?>" tabindex="<?php echo $key === $tab ? '0' : '-1'; ?>" data-tab="<?php echo esc_attr( $key ); ?>" href="<?php echo esc_url( add_query_arg( array( 'page' => 'larkline-leads', 'tab' => $key ), admin_url( 'admin.php' ) ) ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</nav>
		</header>
		<section class="lkl-panel" role="tabpanel" id="lkl-panel-leads" aria-labelledby="lkl-tab-leads" <?php echo 'leads' === $tab ? '' : 'hidden'; ?>>
			<?php
			if ( $lead_id && ! $lead ) {
				echo '<a class="lkl-back" href="' . esc_url( add_query_arg( 'page', 'larkline-leads', admin_url( 'admin.php' ) ) ) . '">' . larkline_leads_icon( 'arrow-left-alt2' ) . 'All leads</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped parts.
				echo '<div class="lkl-card lkl-empty"><p class="lkl-empty-title">We could not find that lead</p><p class="lkl-soft">It may have been deleted in Fluent Forms.</p></div>';
			} elseif ( $lead ) {
				larkline_leads_view_detail( $lead, $statuses );
			} else {
				larkline_leads_view_list( $statuses );
			}
			?>
		</section>
		<section class="lkl-panel" role="tabpanel" id="lkl-panel-statuses" aria-labelledby="lkl-tab-statuses" <?php echo 'statuses' === $tab ? '' : 'hidden'; ?>>
			<?php larkline_leads_view_statuses( $statuses ); ?>
		</section>
		<?php if ( $is_admin ) : ?>
			<section class="lkl-panel" role="tabpanel" id="lkl-panel-access" aria-labelledby="lkl-tab-access" <?php echo 'access' === $tab ? '' : 'hidden'; ?>>
				<?php larkline_leads_view_access(); ?>
			</section>
		<?php endif; ?>
		<dialog class="lkl-dialog" id="lkl-dialog" aria-labelledby="lkl-dialog-title">
			<form method="dialog">
				<h2 id="lkl-dialog-title"></h2>
				<p id="lkl-dialog-text"></p>
				<div class="lkl-actions">
					<button value="cancel" class="lkl-btn lkl-btn-quiet">Cancel</button>
					<button value="ok" class="lkl-btn lkl-btn-danger-solid lkl-dialog-ok">Delete</button>
				</div>
			</form>
		</dialog>
	</div>
	<?php
}

/* ---------------------------------------------------------------- AJAX */

function larkline_leads_ajax_check() {
	check_ajax_referer( 'larkline_leads', 'nonce' );
	if ( ! larkline_leads_can_access() ) {
		wp_send_json_error( array( 'message' => 'No access' ), 403 );
	}
}

add_action(
	'wp_ajax_larkline_leads_status',
	function () {
		larkline_leads_ajax_check();
		$id     = isset( $_POST['lead'] ) ? absint( $_POST['lead'] ) : 0;
		$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
		if ( ! in_array( $status, wp_list_pluck( larkline_leads_statuses(), 'id' ), true ) || ! larkline_leads_get( $id ) ) {
			wp_send_json_error( array( 'message' => 'Not found' ), 400 );
		}
		larkline_leads_meta_set( $id, 'larkline_lead_status', $status );
		wp_send_json_success( array( 'status' => $status ) );
	}
);

add_action(
	'wp_ajax_larkline_leads_note_add',
	function () {
		larkline_leads_ajax_check();
		$id   = isset( $_POST['lead'] ) ? absint( $_POST['lead'] ) : 0;
		$text = isset( $_POST['text'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['text'] ) ) ) : '';
		if ( '' === $text || ! larkline_leads_get( $id ) ) {
			wp_send_json_error( array( 'message' => 'Empty note' ), 400 );
		}
		$note  = array(
			'id'   => substr( md5( uniqid( '', true ) ), 0, 10 ),
			'user' => get_current_user_id(),
			'time' => current_time( 'mysql' ),
			'text' => mb_substr( $text, 0, 2000 ),
		);
		$notes = larkline_leads_notes( $id );
		array_unshift( $notes, $note );
		larkline_leads_meta_set( $id, 'larkline_lead_notes', wp_json_encode( $notes ) );
		wp_send_json_success( array( 'html' => larkline_leads_note_html( $note ) ) );
	}
);

add_action(
	'wp_ajax_larkline_leads_note_delete',
	function () {
		larkline_leads_ajax_check();
		$id      = isset( $_POST['lead'] ) ? absint( $_POST['lead'] ) : 0;
		$note_id = isset( $_POST['note'] ) ? sanitize_key( wp_unslash( $_POST['note'] ) ) : '';
		$notes   = larkline_leads_notes( $id );
		$keep    = array();
		$found   = false;
		foreach ( $notes as $n ) {
			if ( $n['id'] === $note_id ) {
				if ( ! current_user_can( 'manage_options' ) && (int) $n['user'] !== get_current_user_id() ) {
					wp_send_json_error( array( 'message' => 'Not yours' ), 403 );
				}
				$found = true;
				continue;
			}
			$keep[] = $n;
		}
		if ( ! $found ) {
			wp_send_json_error( array( 'message' => 'Not found' ), 404 );
		}
		larkline_leads_meta_set( $id, 'larkline_lead_notes', wp_json_encode( $keep ) );
		wp_send_json_success();
	}
);

add_action(
	'wp_ajax_larkline_leads_statuses_save',
	function () {
		larkline_leads_ajax_check();
		$ids    = isset( $_POST['id'] ) ? (array) wp_unslash( $_POST['id'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized below.
		$labels = isset( $_POST['label'] ) ? (array) wp_unslash( $_POST['label'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized below.
		$colors = isset( $_POST['color'] ) ? (array) wp_unslash( $_POST['color'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized below.
		$out    = array();
		$used   = array();
		foreach ( $labels as $i => $label ) {
			$label = mb_substr( trim( sanitize_text_field( $label ) ), 0, 40 );
			if ( '' === $label ) {
				continue;
			}
			$id = isset( $ids[ $i ] ) ? sanitize_key( $ids[ $i ] ) : '';
			if ( '' === $id ) {
				$base = sanitize_title( $label );
				$id   = $base ? $base : 'status';
				$n    = 2;
				while ( in_array( $id, $used, true ) ) {
					$id = $base . '-' . $n++;
				}
			}
			if ( in_array( $id, $used, true ) ) {
				continue;
			}
			$used[] = $id;
			$color  = sanitize_hex_color( isset( $colors[ $i ] ) ? $colors[ $i ] : '' );
			$out[]  = array( 'id' => $id, 'label' => $label, 'color' => $color ? $color : '#787c82' );
		}
		if ( ! $out ) {
			wp_send_json_error( array( 'message' => 'Keep at least one status' ), 400 );
		}
		update_option( 'larkline_lead_statuses', $out, false );
		wp_send_json_success(
			array(
				'statuses' => larkline_leads_statuses(),
				'default'  => larkline_leads_default_status_id( larkline_leads_statuses() ),
			)
		);
	}
);

add_action(
	'wp_ajax_larkline_leads_access_save',
	function () {
		larkline_leads_ajax_check();
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => 'Administrators only' ), 403 );
		}
		$ids   = isset( $_POST['users'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['users'] ) ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Cast to integers.
		$valid = $ids ? get_users( array( 'include' => $ids, 'role__not_in' => array( 'administrator' ), 'fields' => 'ID' ) ) : array();
		update_option( 'larkline_lead_users', array_map( 'intval', $valid ), false );
		wp_send_json_success();
	}
);

add_action(
	'wp_ajax_larkline_leads_user_search',
	function () {
		larkline_leads_ajax_check();
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => 'Administrators only' ), 403 );
		}
		$term = isset( $_POST['term'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['term'] ) ) ) : '';
		if ( strlen( $term ) < 2 ) {
			wp_send_json_success( array() );
		}
		$exclude = isset( $_POST['exclude'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['exclude'] ) ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Cast to integers.
		$found   = get_users(
			array(
				'search'         => '*' . $term . '*',
				'search_columns' => array( 'user_login', 'user_email', 'display_name', 'user_nicename' ),
				'role__not_in'   => array( 'administrator' ),
				'exclude'        => $exclude,
				'number'         => 8,
				'orderby'        => 'display_name',
			)
		);
		$out     = array();
		foreach ( $found as $u ) {
			$out[] = array( 'id' => (int) $u->ID, 'name' => $u->display_name, 'email' => $u->user_email );
		}
		wp_send_json_success( $out );
	}
);

/* ---------------------------------------------------------------- Look and behaviour */

function larkline_leads_css() {
	return <<<'CSS'
#lkl{--a:var(--wp-admin-theme-color,#2271b1);--a-d:var(--wp-admin-theme-color-darker-10,#135e96);--a-dd:var(--wp-admin-theme-color-darker-20,#0a4b78);--a-t:color-mix(in srgb,var(--a) 8%,#fff);--ink:#1d2327;--soft:#646970;--line:#dcdcde;--bad:#b32d2e;--bad-d:#8a2424;--ok:#007017;--s1:4px;--s2:8px;--s3:12px;--s4:16px;--s5:24px;--s6:32px;--r:8px;max-width:960px;margin:var(--s5) var(--s5) var(--s6) 2px;color:var(--ink);font-size:14px;line-height:1.5}
#lkl *{box-sizing:border-box}
#lkl .dashicons{width:16px;height:16px;font-size:16px;line-height:16px;flex:none}
#lkl .lkl-soft,#lkl .lkl-meta{color:var(--soft)}
#lkl .lkl-meta{font-size:13px;margin:0}
#lkl .lkl-bar{display:flex;align-items:center;justify-content:space-between;gap:var(--s4);padding:0 var(--s5);margin-bottom:var(--s5);background:#fff;border:1px solid var(--line);border-radius:var(--r)}
#lkl .lkl-bar h1{margin:0;padding:var(--s4) 0;font-size:20px;font-weight:600;line-height:1.3}
#lkl .lkl-tabs{display:flex;gap:var(--s2)}
#lkl .lkl-tabs a{display:inline-flex;align-items:center;padding:var(--s4) var(--s3);margin-bottom:-1px;border-bottom:2px solid transparent;color:var(--soft);font-weight:500;text-decoration:none;transition:color .15s,border-color .15s,background .15s}
#lkl .lkl-tabs a:hover{color:var(--a);background:var(--a-t)}
#lkl .lkl-tabs a[aria-selected=true]{color:var(--a);border-bottom-color:var(--a)}
#lkl a:focus-visible,#lkl button:focus-visible,#lkl input:focus-visible,#lkl textarea:focus-visible,#lkl select:focus-visible{outline:2px solid var(--a);outline-offset:2px;box-shadow:none}
#lkl .lkl-card{background:#fff;border:1px solid var(--line);border-radius:var(--r);margin:0 0 var(--s5)}
#lkl .lkl-rows{padding:0;overflow:hidden}
#lkl .lkl-row{position:relative;display:flex;align-items:center;justify-content:space-between;gap:var(--s4);margin:0;padding:var(--s5);border-top:1px solid #f0f0f1;transition:background .15s}
#lkl .lkl-row:first-child{border-top:0}
#lkl .lkl-row:hover{background:var(--a-t)}
#lkl .lkl-main{display:flex;flex-direction:column;gap:var(--s1);min-width:0}
#lkl .lkl-name{font-size:16px;font-weight:600;color:var(--ink);text-decoration:none}
#lkl .lkl-name::after{content:"";position:absolute;inset:0}
#lkl .lkl-name:hover{color:var(--a)}
#lkl .lkl-name:focus-visible{outline-offset:-2px}
#lkl .lkl-status-cell{position:relative;z-index:1;display:flex;align-items:center;gap:var(--s3);flex:none}
#lkl .lkl-pillselect{position:relative;display:inline-flex;background:var(--bg);color:var(--fg);border-radius:999px;transition:box-shadow .15s,background .15s}
#lkl .lkl-pillselect:hover{box-shadow:0 0 0 3px color-mix(in srgb,var(--bg) 28%,transparent)}
#lkl .lkl-pillselect:focus-within{outline:2px solid var(--a);outline-offset:2px}
#lkl .lkl-pillselect::after{content:"";position:absolute;right:12px;top:50%;width:5px;height:5px;border:solid currentColor;border-width:0 2px 2px 0;transform:translateY(-70%) rotate(45deg);pointer-events:none}
#lkl .lkl-pillselect select{appearance:none;-webkit-appearance:none;height:28px;min-height:0;max-width:none;margin:0;padding:0 var(--s5) 0 var(--s3);background:transparent none;color:inherit;border:0;border-radius:999px;box-shadow:none;font-size:13px;font-weight:600;line-height:1;cursor:pointer}
#lkl .lkl-pillselect select:focus{outline:0;box-shadow:none}
#lkl .lkl-pillselect select:disabled{opacity:.6;cursor:progress;color:inherit}
#lkl .lkl-pillselect select option{background:#fff;color:var(--ink)}
#lkl .lkl-saved{display:inline-flex;align-items:center;gap:var(--s1);font-size:13px;font-weight:600;color:var(--ok);opacity:0;transition:opacity .25s}
#lkl .lkl-saved.is-on{opacity:1}
#lkl .lkl-saved.is-bad{color:var(--bad)}
#lkl .lkl-btn{display:inline-flex;align-items:center;justify-content:center;gap:var(--s2);min-height:36px;padding:0 var(--s4);border:1px solid transparent;border-radius:6px;background:none;font:inherit;font-weight:600;line-height:1;text-decoration:none;cursor:pointer;transition:background .15s,color .15s,border-color .15s}
#lkl .lkl-btn:disabled{opacity:.45;cursor:not-allowed}
#lkl .lkl-small{min-height:28px;padding:0 var(--s3);font-size:13px}
#lkl .lkl-btn-primary{background:var(--a);border-color:var(--a);color:#fff}
#lkl .lkl-btn-primary:not(:disabled):hover{background:var(--a-d);border-color:var(--a-d);color:#fff}
#lkl .lkl-btn-primary:not(:disabled):active{background:var(--a-dd);border-color:var(--a-dd)}
#lkl .lkl-btn-outline{background:#fff;border-color:var(--a);color:var(--a)}
#lkl .lkl-btn-outline:not(:disabled):hover{background:var(--a-t);color:var(--a-d);border-color:var(--a-d)}
#lkl .lkl-btn-quiet{color:var(--a);text-decoration:underline;text-underline-offset:3px}
#lkl .lkl-btn-quiet:not(:disabled):hover{background:var(--a-t);color:var(--a-d)}
#lkl .lkl-btn.lkl-icon{width:32px;min-height:32px;padding:0;text-decoration:none}
#lkl .lkl-btn-danger{background:#fff;border-color:var(--bad);color:var(--bad)}
#lkl .lkl-btn-danger:not(:disabled):hover{background:var(--bad);color:#fff}
#lkl .lkl-btn-danger-solid{background:var(--bad);border-color:var(--bad);color:#fff}
#lkl .lkl-btn-danger-solid:not(:disabled):hover{background:var(--bad-d);border-color:var(--bad-d)}
#lkl .lkl-actions{display:flex;align-items:center;justify-content:flex-end;gap:var(--s3)}
#lkl .lkl-actions-split{justify-content:space-between}
#lkl .lkl-back{display:inline-flex;align-items:center;gap:var(--s1);margin:0 0 var(--s4);padding:var(--s1) var(--s2) var(--s1) 0;color:var(--a);text-decoration:underline;text-underline-offset:3px;font-weight:600;border-radius:4px}
#lkl .lkl-back:hover{color:var(--a-d)}
#lkl .lkl-detail{padding:var(--s5)}
#lkl .lkl-head{display:flex;align-items:flex-start;justify-content:space-between;gap:var(--s4);padding-bottom:var(--s5);margin-bottom:var(--s5);border-bottom:1px solid #f0f0f1}
#lkl .lkl-title{margin:0 0 var(--s1);padding:0;font-size:22px;font-weight:600;line-height:1.3}
#lkl .lkl-groups{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:var(--s6)}
#lkl .lkl-group{margin:0 0 var(--s3);padding:0;font-size:13px;font-weight:600;letter-spacing:.04em;text-transform:uppercase;color:var(--soft)}
#lkl .lkl-facts{display:grid;grid-template-columns:max-content 1fr;gap:var(--s3) var(--s5);margin:0}
#lkl .lkl-facts dt{color:var(--soft)}
#lkl .lkl-facts dd{margin:0;font-weight:500}
#lkl .lkl-facts a{color:var(--a);text-decoration:underline;text-underline-offset:3px}
#lkl .lkl-facts a:hover{color:var(--a-d)}
#lkl .lkl-notes-card{padding:var(--s5)}
#lkl .lkl-note-form textarea{display:block;width:100%;min-height:88px;margin:0 0 var(--s3);padding:var(--s3);border:1px solid var(--line);border-radius:6px;font:inherit;resize:vertical;transition:border-color .15s}
#lkl .lkl-note-form textarea:hover{border-color:var(--a)}
#lkl .lkl-note-form textarea:focus{border-color:var(--a)}
#lkl .lkl-notes{margin:var(--s5) 0 0;padding:0}
#lkl .lkl-note{margin:0;padding:var(--s4) 0;border-top:1px solid #f0f0f1}
#lkl .lkl-note-head{display:flex;align-items:center;justify-content:space-between;gap:var(--s3);margin-bottom:var(--s2)}
#lkl .lkl-note-text{margin:0}
#lkl .lkl-empty{padding:var(--s6) var(--s5);text-align:center}
#lkl .lkl-empty-title{margin:0 0 var(--s1);font-size:16px;font-weight:600}
#lkl .lkl-empty p:last-child{margin:0}
#lkl .lkl-paging{display:flex;align-items:center;justify-content:center;gap:var(--s4);margin-top:calc(-1 * var(--s2))}
#lkl .lkl-form{padding:var(--s5)}
#lkl .lkl-edit-list{margin:0 0 var(--s5);padding:0}
#lkl .lkl-edit-row{display:flex;align-items:center;gap:var(--s3);margin:0;padding:var(--s3) 0;border-top:1px solid #f0f0f1}
#lkl .lkl-edit-row:first-child{border-top:0;padding-top:0}
#lkl .lkl-color{flex:none;width:36px;height:36px;min-height:0;padding:2px;border:1px solid var(--line);border-radius:50%;background:#fff;cursor:pointer;transition:border-color .15s}
#lkl .lkl-color:hover{border-color:var(--a)}
#lkl .lkl-color::-webkit-color-swatch-wrapper{padding:0}
#lkl .lkl-color::-webkit-color-swatch{border:0;border-radius:50%}
#lkl .lkl-color::-moz-color-swatch{border:0;border-radius:50%}
#lkl .lkl-label{flex:1;min-width:0;max-width:260px;height:32px;min-height:0;padding:0 var(--s4);background:var(--bg);color:var(--fg);border:0;border-radius:999px;font-size:13px;font-weight:600;box-shadow:none;transition:box-shadow .15s}
#lkl .lkl-label::placeholder{color:var(--fg);opacity:.7}
#lkl .lkl-label:hover{box-shadow:0 0 0 3px color-mix(in srgb,var(--bg) 28%,transparent)}
#lkl .lkl-label:focus{box-shadow:none}
#lkl .lkl-row-actions{display:flex;align-items:center;gap:var(--s1);margin-left:auto}
#lkl .lkl-field-label{display:block;margin-bottom:var(--s3);font-weight:600}
#lkl .lkl-chips{display:flex;flex-wrap:wrap;gap:var(--s2);margin:0 0 var(--s4);padding:0}
#lkl .lkl-chip{display:inline-flex;align-items:center;gap:var(--s2);margin:0;padding:var(--s1) var(--s3);background:var(--a-t);border:1px solid color-mix(in srgb,var(--a) 22%,#fff);border-radius:999px;font-weight:500}
#lkl .lkl-chip.is-locked{background:#f6f7f7;border-color:var(--line);color:var(--soft)}
#lkl .lkl-chip-x{display:inline-flex;align-items:center;justify-content:center;width:20px;height:20px;margin-right:calc(-1 * var(--s2));padding:0;border:0;border-radius:50%;background:none;color:var(--soft);cursor:pointer;transition:background .15s,color .15s}
#lkl .lkl-chip-x:hover{background:var(--bad);color:#fff}
#lkl .lkl-search{position:relative;max-width:380px;margin-bottom:var(--s5)}
#lkl .lkl-search input{width:100%;height:36px;min-height:0;padding:0 var(--s3);border:1px solid var(--line);border-radius:6px;transition:border-color .15s}
#lkl .lkl-search input:hover,#lkl .lkl-search input:focus{border-color:var(--a)}
#lkl .lkl-results{position:absolute;z-index:5;left:0;right:0;top:calc(100% + var(--s1));margin:0;padding:var(--s1);background:#fff;border:1px solid var(--line);border-radius:var(--r);box-shadow:0 6px 18px rgba(0,0,0,.12)}
#lkl .lkl-results li{margin:0}
#lkl .lkl-results button{display:flex;flex-direction:column;align-items:flex-start;width:100%;padding:var(--s2) var(--s3);border:0;border-radius:6px;background:none;font:inherit;text-align:left;cursor:pointer;transition:background .15s}
#lkl .lkl-results button:hover,#lkl .lkl-results button:focus-visible{background:var(--a-t)}
#lkl .lkl-results small{color:var(--soft);font-size:12px}
#lkl .lkl-results .lkl-none{padding:var(--s2) var(--s3);color:var(--soft)}
#lkl .lkl-dialog{width:min(440px,90vw);padding:var(--s5);border:0;border-radius:var(--r);box-shadow:0 12px 40px rgba(0,0,0,.25);color:var(--ink)}
#lkl .lkl-dialog::backdrop{background:rgba(0,0,0,.45)}
#lkl .lkl-dialog h2{margin:0 0 var(--s2);padding:0;font-size:18px;font-weight:600}
#lkl .lkl-dialog p{margin:0 0 var(--s5);color:var(--soft)}
@media (max-width:640px){#lkl{margin-right:var(--s3)}#lkl .lkl-bar{padding:0 var(--s4)}#lkl .lkl-row,#lkl .lkl-head{flex-direction:column;align-items:flex-start}#lkl .lkl-facts{grid-template-columns:1fr;gap:var(--s1)}#lkl .lkl-facts dd{margin-bottom:var(--s3)}#lkl .lkl-edit-row{flex-wrap:wrap}#lkl .lkl-row-actions{margin-left:0}}
CSS;
}

function larkline_leads_js() {
	return <<<'JS'
(function(){
var C=window.larklineLeads,root=document.getElementById('lkl');if(!C||!root)return;
var q=function(s,c){return (c||root).querySelector(s)},qa=function(s,c){return Array.prototype.slice.call((c||root).querySelectorAll(s))};
function post(action,data){var f=new FormData();f.append('action',action);f.append('nonce',C.nonce);Object.keys(data||{}).forEach(function(k){var v=data[k];if(Array.isArray(v)){v.forEach(function(x){f.append(k+'[]',x)})}else{f.append(k,v)}});return fetch(C.ajax,{method:'POST',credentials:'same-origin',body:f}).then(function(r){return r.json()})}
function flash(el,ok,msg){if(!el)return;el.className='lkl-saved '+(ok?'':'is-bad ')+'is-on';el.innerHTML=(ok?'<span class="dashicons dashicons-yes" aria-hidden="true"></span>':'')+(msg||(ok?'Saved':'Not saved'));clearTimeout(el._t);el._t=setTimeout(function(){el.classList.remove('is-on')},2200)}
function lum(h){var c=[1,3,5].map(function(i){var v=parseInt(h.substr(i,2),16)/255;return v<=.03928?v/12.92:Math.pow((v+.055)/1.055,2.4)});return .2126*c[0]+.7152*c[1]+.0722*c[2]}
function ratio(a,b){var x=lum(a)+.05,y=lum(b)+.05;return Math.max(x,y)/Math.min(x,y)}
function mix(h,t,a){var o='#';for(var i=1;i<7;i+=2){var x=parseInt(h.substr(i,2),16),y=parseInt(t.substr(i,2),16),v=Math.round(x+(y-x)*a).toString(16);o+=v.length<2?'0'+v:v}return o}
function pill(h){var fg=ratio(h,'#ffffff')>=ratio(h,'#1d2327')?'#ffffff':'#1d2327',bg=h,i=0;while(i<20&&ratio(bg,fg)<4.5){bg=mix(bg,fg==='#ffffff'?'#000000':'#ffffff',.08);i++}return{bg:bg,fg:fg}}
function setPill(wrap,bg,fg){wrap.style.setProperty('--bg',bg);wrap.style.setProperty('--fg',fg)}
function confirmBox(o){return new Promise(function(res){var d=q('#lkl-dialog');q('#lkl-dialog-title',d).textContent=o.title;q('#lkl-dialog-text',d).textContent=o.text;q('.lkl-dialog-ok',d).textContent=o.action;d.returnValue='';var h=function(){d.removeEventListener('close',h);res(d.returnValue==='ok')};d.addEventListener('close',h);d.showModal()})}

/* Tabs switch without a reload. */
var tabs=qa('[role=tab]');
function showTab(name,focus){tabs.forEach(function(t){var on=t.dataset.tab===name;t.setAttribute('aria-selected',on?'true':'false');t.tabIndex=on?0:-1;var p=q('#lkl-panel-'+t.dataset.tab);if(p){p.hidden=!on}if(on&&focus)t.focus()});var u=new URL(window.location.href);u.searchParams.set('tab',name);history.replaceState(null,'',u.toString())}
tabs.forEach(function(t,i){t.addEventListener('click',function(e){e.preventDefault();showTab(t.dataset.tab)});t.addEventListener('keydown',function(e){var n=e.key==='ArrowRight'?i+1:e.key==='ArrowLeft'?i-1:-1;if(n>=0){e.preventDefault();showTab(tabs[(n+tabs.length)%tabs.length].dataset.tab,true)}})});

/* Status switch (list and detail). */
root.addEventListener('change',function(e){var s=e.target.closest('.lkl-status');if(!s)return;var wrap=s.parentNode,cell=s.closest('.lkl-status-cell'),msg=q('.lkl-saved',cell),prev=s.dataset.current,o=s.options[s.selectedIndex];setPill(wrap,o.dataset.bg,o.dataset.fg);s.disabled=true;
post('larkline_leads_status',{lead:s.dataset.lead,status:s.value}).then(function(r){s.disabled=false;if(r&&r.success){s.dataset.current=s.value;flash(msg,true)}else{throw 0}}).catch(function(){s.disabled=false;s.value=prev;var p=s.options[s.selectedIndex];setPill(wrap,p.dataset.bg,p.dataset.fg);flash(msg,false)})});

/* Notes. */
var nf=q('.lkl-note-form');
if(nf){var ta=q('textarea',nf),btn=q('button[type=submit]',nf),msg=q('.lkl-saved',nf),list=q('.lkl-notes');
ta.addEventListener('input',function(){btn.disabled=!ta.value.trim()});
nf.addEventListener('submit',function(e){e.preventDefault();if(btn.disabled)return;btn.disabled=true;post('larkline_leads_note_add',{lead:nf.dataset.lead,text:ta.value}).then(function(r){if(r&&r.success){list.insertAdjacentHTML('afterbegin',r.data.html);ta.value='';flash(msg,true)}else{throw 0}}).catch(function(){btn.disabled=false;flash(msg,false)})});
list.addEventListener('click',function(e){var b=e.target.closest('[data-delete-note]');if(!b)return;var li=b.closest('.lkl-note'),t=q('.lkl-note-text',li).textContent.trim(),pv=t.length>60?t.slice(0,60)+'…':t,who=q('.lkl-title').textContent;
confirmBox({title:'Delete this note?',text:'“'+pv+'” will be removed from '+who+'. This cannot be undone.',action:'Delete note'}).then(function(ok){if(!ok)return;post('larkline_leads_note_delete',{lead:nf.dataset.lead,note:li.dataset.note}).then(function(r){if(r&&r.success){li.remove();flash(msg,true,'Deleted')}else{throw 0}}).catch(function(){flash(msg,false,'Not deleted')})})})}

/* Statuses. */
var sf=q('#lkl-statuses-form');
if(sf){var sl=q('.lkl-edit-list',sf),sb=q('button[type=submit]',sf),sm=q('.lkl-saved',sf);
function refresh(){var rows=qa('.lkl-edit-row',sl);rows.forEach(function(r,i){q('[data-move=up]',r).disabled=i===0;q('[data-move=down]',r).disabled=i===rows.length-1;q('[data-delete-status]',r).disabled=rows.length===1})}
function dirty(){sb.disabled=false}
function recolor(r){var p=pill(q('.lkl-color',r).value);setPill(r,p.bg,p.fg)}
function save(){sb.disabled=true;var d={id:[],label:[],color:[]};qa('.lkl-edit-row',sl).forEach(function(r){d.id.push(r.dataset.id||'');d.label.push(q('.lkl-label',r).value);d.color.push(q('.lkl-color',r).value)});
return post('larkline_leads_statuses_save',d).then(function(r){if(!(r&&r.success))throw 0;var rows=qa('.lkl-edit-row',sl).filter(function(x){return q('.lkl-label',x).value.trim()});sl.innerHTML='';r.data.statuses.forEach(function(s){var li=q('#lkl-tpl-status').content.firstElementChild.cloneNode(true);li.dataset.id=s.id;q('.lkl-color',li).value=s.color;q('.lkl-label',li).value=s.label;setPill(li,s.bg,s.fg);sl.appendChild(li)});refresh();C.default=r.data.default;applyStatuses(r.data.statuses,r.data.default);flash(sm,true)}).catch(function(){sb.disabled=false;flash(sm,false)})}
function applyStatuses(list,def){qa('.lkl-status').forEach(function(s){var cur=s.dataset.current,ok=list.some(function(x){return x.id===cur}),val=ok?cur:def;s.innerHTML='';list.forEach(function(x){var o=document.createElement('option');o.value=x.id;o.textContent=x.label;o.dataset.bg=x.bg;o.dataset.fg=x.fg;s.appendChild(o)});s.value=val;s.dataset.current=val;var o=s.options[s.selectedIndex];setPill(s.parentNode,o.dataset.bg,o.dataset.fg)})}
sf.addEventListener('input',function(e){var r=e.target.closest('.lkl-edit-row');if(r)recolor(r);dirty()});
sf.addEventListener('submit',function(e){e.preventDefault();if(!sb.disabled)save()});
q('#lkl-add-status').addEventListener('click',function(){var li=q('#lkl-tpl-status').content.firstElementChild.cloneNode(true);sl.appendChild(li);recolor(li);refresh();dirty();q('.lkl-label',li).focus()});
sl.addEventListener('click',function(e){var m=e.target.closest('[data-move]'),d=e.target.closest('[data-delete-status]');if(m){var r=m.closest('.lkl-edit-row');if(m.dataset.move==='up'&&r.previousElementSibling){sl.insertBefore(r,r.previousElementSibling)}else if(m.dataset.move==='down'&&r.nextElementSibling){sl.insertBefore(r.nextElementSibling,r)}refresh();dirty();var ft=m.disabled?qa('[data-move]',r).filter(function(x){return !x.disabled})[0]:m;if(ft)ft.focus()}
if(d){var row=d.closest('.lkl-edit-row'),name=q('.lkl-label',row).value.trim()||'this status';if(!row.dataset.id){row.remove();refresh();dirty();return}
var first=q('.lkl-label',qa('.lkl-edit-row',sl).filter(function(x){return x.dataset.id===C.default})[0]||sl.firstElementChild).value;
confirmBox({title:'Delete “'+name+'”?',text:'Leads with this status will go back to “'+first+'”.',action:'Delete status'}).then(function(ok){if(!ok)return;row.remove();refresh();save()})}});
refresh()}

/* Access. */
var af=q('#lkl-access-form');
if(af){var chips=q('#lkl-chips'),inp=q('#lkl-user-search'),res=q('#lkl-results'),ab=q('button[type=submit]',af),am=q('.lkl-saved',af),timer;
function ids(){return qa('.lkl-chip[data-id]',chips).map(function(c){return c.dataset.id})}
function closeRes(){res.hidden=true;res.innerHTML=''}
inp.addEventListener('input',function(){clearTimeout(timer);var t=inp.value.trim();if(t.length<2){closeRes();return}timer=setTimeout(function(){post('larkline_leads_user_search',{term:t,exclude:ids()}).then(function(r){res.innerHTML='';if(!(r&&r.success))return closeRes();if(!r.data.length){res.innerHTML='<li class="lkl-none">No matching users</li>'}r.data.forEach(function(u){var li=document.createElement('li'),b=document.createElement('button'),n=document.createElement('span'),s=document.createElement('small');b.type='button';b.dataset.id=u.id;b.dataset.name=u.name;n.textContent=u.name;s.textContent=u.email;b.appendChild(n);b.appendChild(s);li.appendChild(b);res.appendChild(li)});res.hidden=false})},200)});
inp.addEventListener('keydown',function(e){if(e.key==='Escape')closeRes();if(e.key==='ArrowDown'){var b=q('button',res);if(b){e.preventDefault();b.focus()}}});
res.addEventListener('keydown',function(e){if(e.key==='Escape'){closeRes();inp.focus()}});
res.addEventListener('click',function(e){var b=e.target.closest('button');if(!b)return;var li=document.createElement('li');li.className='lkl-chip';li.dataset.id=b.dataset.id;li.appendChild(document.createTextNode(b.dataset.name));var x=document.createElement('button');x.type='button';x.className='lkl-chip-x';x.setAttribute('aria-label','Remove '+b.dataset.name);x.innerHTML='<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>';li.appendChild(x);chips.appendChild(li);inp.value='';closeRes();inp.focus();ab.disabled=false});
chips.addEventListener('click',function(e){var x=e.target.closest('.lkl-chip-x');if(!x)return;x.closest('.lkl-chip').remove();ab.disabled=false});
document.addEventListener('click',function(e){if(!e.target.closest('.lkl-search'))closeRes()});
af.addEventListener('submit',function(e){e.preventDefault();if(ab.disabled)return;ab.disabled=true;post('larkline_leads_access_save',{users:ids()}).then(function(r){if(r&&r.success){flash(am,true)}else{throw 0}}).catch(function(){ab.disabled=false;flash(am,false)})})}
})();
JS;
}
