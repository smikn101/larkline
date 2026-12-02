<?php
/**
 * Safe Pencilino wrappers.
 *
 * Every template calls these instead of the Pencilino helpers. When Pencilino is
 * active they hand over to it. When it is not, they print the client's saved value
 * from the pencil_values option, or the default when nothing was saved, with the
 * same classes and markup, so the site keeps working and keeps the edited texts.
 *
 * @package Larkline_Estates
 */

defined( 'ABSPATH' ) || exit;

/**
 * The stored field ID, including the page scope when a template is shared by several pages.
 *
 * @param string $id   Field ID.
 * @param array  $args Field arguments.
 * @return string
 */
function larkline_field_key( $id, $args ) {
	if ( isset( $args['scope'] ) && 'page' === $args['scope'] ) {
		return 'page-' . (int) get_queried_object_id() . '.' . $id;
	}
	return $id;
}

/**
 * The client's saved value for a field, or the default.
 *
 * @param string $id      Field ID as stored.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function larkline_saved_value( $id, $default ) {
	$values = get_option( 'pencil_values', array() );

	return is_array( $values ) && array_key_exists( $id, $values ) ? $values[ $id ] : $default;
}

/**
 * One line of plain text.
 *
 * @param string $id   Field ID.
 * @param array  $args label, default, max_length, scope.
 */
function larkline_text( $id, $args = array() ) {
	if ( function_exists( 'pencilino_text' ) ) {
		pencilino_text( $id, $args );
		return;
	}

	$default = isset( $args['default'] ) ? $args['default'] : '';
	echo esc_html( (string) larkline_saved_value( larkline_field_key( $id, $args ), $default ) );
}

/**
 * Rich text: paragraphs, bold, italic, links and lists.
 *
 * @param string $id   Field ID.
 * @param array  $args label, default, class, max_length, scope.
 */
function larkline_richtext( $id, $args = array() ) {
	if ( function_exists( 'pencilino_richtext' ) ) {
		pencilino_richtext( $id, $args );
		return;
	}

	$default = isset( $args['default'] ) ? $args['default'] : '';
	$value   = (string) larkline_saved_value( larkline_field_key( $id, $args ), $default );
	$class   = trim( 'pencil-richtext ' . ( isset( $args['class'] ) ? $args['class'] : '' ) );

	if ( '' !== $value && false === strpos( $value, '<' ) ) {
		$value = wpautop( $value );
	}

	printf( '<div class="%s">%s</div>', esc_attr( $class ), wp_kses_post( $value ) );
}

/**
 * A complete link button with editable text and URL.
 *
 * @param string $id   Field ID.
 * @param array  $args label, default (text, url), class, target, before, after, scope.
 */
function larkline_button( $id, $args = array() ) {
	if ( function_exists( 'pencilino_button' ) ) {
		pencilino_button( $id, $args );
		return;
	}

	$default = isset( $args['default'] ) && is_array( $args['default'] ) ? $args['default'] : array();
	$value   = larkline_saved_value( larkline_field_key( $id, $args ), $default );
	$value   = wp_parse_args( is_array( $value ) ? $value : array(), array( 'text' => '', 'url' => '' ) );

	if ( '' === $value['text'] ) {
		return;
	}

	$before = isset( $args['before'] ) ? wp_kses_post( $args['before'] ) : '';
	$after  = isset( $args['after'] ) ? wp_kses_post( $args['after'] ) : '';
	$text   = esc_html( $value['text'] );

	if ( '' !== $before || '' !== $after ) {
		$text = '<span class="pencil-button__text">' . $text . '</span>';
	}

	printf(
		'<a%s href="%s"%s>%s%s%s</a>',
		! empty( $args['class'] ) ? ' class="' . esc_attr( $args['class'] ) . '"' : '',
		esc_url( '' !== $value['url'] ? $value['url'] : '#' ),
		isset( $args['target'] ) && '_blank' === $args['target'] ? ' target="_blank" rel="noopener"' : '',
		$before, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
		$text, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
		$after // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
	);
}

/**
 * A Media Library image in a fixed frame.
 *
 * @param string $id   Field ID.
 * @param array  $args label, default (attachment ID), size, class, loading, fetchpriority,
 *                     aspect_ratio, object_fit, object_position, scope.
 */
function larkline_image( $id, $args = array() ) {
	if ( function_exists( 'pencilino_image' ) ) {
		pencilino_image( $id, $args );
		return;
	}

	$default       = isset( $args['default'] ) ? (int) $args['default'] : 0;
	$attachment_id = (int) larkline_saved_value( larkline_field_key( $id, $args ), $default );

	if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
		return;
	}

	$attrs = array();
	if ( ! empty( $args['class'] ) ) {
		$attrs['class'] = $args['class'];
	}

	$style = array();
	if ( ! empty( $args['aspect_ratio'] ) ) {
		$style[] = 'aspect-ratio:' . $args['aspect_ratio'];
		$style[] = 'object-fit:' . ( ! empty( $args['object_fit'] ) ? $args['object_fit'] : 'cover' );
	}
	if ( ! empty( $args['object_position'] ) ) {
		$style[] = 'object-position:' . $args['object_position'];
	}
	if ( $style ) {
		$attrs['style'] = implode( ';', $style );
	}

	foreach ( array( 'loading', 'fetchpriority' ) as $key ) {
		if ( isset( $args[ $key ] ) ) {
			$attrs[ $key ] = sanitize_key( $args[ $key ] );
		}
	}

	echo wp_get_attachment_image( $attachment_id, isset( $args['size'] ) ? $args['size'] : 'large', false, $attrs );
}

/**
 * Open a region whose content another system owns, such as a post field.
 *
 * @param string $provider Lowercase provider key, such as wordpress or fluentform.
 * @param string $edit_url Where the client edits the value.
 * @param string $field    The field the edit screen should outline.
 * @param string $label    Optional label for the edit popup.
 * @param string $class    Optional extra class for the wrapper.
 */
function larkline_region_open( $provider, $edit_url, $field, $label = '', $class = '' ) {
	$args = array(
		'provider' => $provider,
		'edit_url' => $edit_url,
		'field'    => $field,
	);
	if ( $label ) {
		$args['label'] = $label;
	}
	if ( $class ) {
		$args['class'] = $class;
	}

	if ( function_exists( 'pencilino_managed_region_open' ) ) {
		pencilino_managed_region_open( $args );
		return;
	}

	printf( '<div class="%s">', esc_attr( trim( 'pencil-managed-region ' . $class ) ) );
}

/**
 * Close a managed region.
 */
function larkline_region_close() {
	if ( function_exists( 'pencilino_managed_region_close' ) ) {
		pencilino_managed_region_close();
		return;
	}
	echo '</div>';
}

/**
 * Open a region for a post field, with the post's edit screen as destination.
 *
 * @param int    $post_id Post ID.
 * @param string $field   Field: title, content, excerpt, featured_image or name:<input name>.
 * @param string $label   Optional label.
 * @param string $class   Optional extra class.
 */
function larkline_post_region_open( $post_id, $field, $label = '', $class = '' ) {
	larkline_region_open( 'wordpress', (string) get_edit_post_link( $post_id, 'raw' ), $field, $label, $class );
}

/**
 * The word of a display heading that is set in italics, as its own small field.
 * It sits hidden right after the heading; the theme script finds the word in the heading.
 *
 * @param string $id      Field ID.
 * @param string $default First value.
 * @param array  $args    Extra field arguments, such as scope.
 */
function larkline_accent( $id, $default, $args = array() ) {
	echo '<span class="pencil-reveal" data-accent hidden>';
	larkline_text( $id, array_merge( $args, array( 'label' => 'Word of the heading in italics', 'default' => $default, 'max_length' => 30 ) ) );
	echo '</span>';
}

/**
 * An italic word that comes from the content itself, such as an agent or neighbourhood name.
 *
 * @param string $word The word.
 */
function larkline_accent_word( $word ) {
	if ( '' !== trim( (string) $word ) ) {
		echo '<span data-accent hidden>' . esc_html( $word ) . '</span>';
	}
}
