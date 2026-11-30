<?php
defined( 'ABSPATH' ) || exit;

/**
 * Page templates the Nuxt frontend knows how to render. Editors pick one in the
 * page sidebar ("Template"); it controls which extra fields appear.
 */
function peacetree_page_templates(): array {
	return array(
		'peacetree-home'     => 'Peace Tree: Home',
		'peacetree-about'    => 'Peace Tree: About',
		'peacetree-team'     => 'Peace Tree: Our Team',
		'peacetree-standard' => 'Peace Tree: Standard page',
	);
}

/** Read an ACF field, falling back to raw post meta when ACF is unavailable. */
function peacetree_field( string $name, $post_id ) {
	if ( function_exists( 'get_field' ) ) {
		return get_field( $name, $post_id );
	}
	return get_post_meta( $post_id, $name, true );
}

/** Split a textarea value into trimmed, non-empty lines. */
function peacetree_lines( $value ): array {
	if ( ! is_string( $value ) || '' === trim( $value ) ) {
		return array();
	}
	$lines = preg_split( '/\r\n|\r|\n/', $value );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Parse a grouped list textarea:
 *   # Individual Therapy
 *   Depression
 *   Anxiety
 *   # Youth Therapy
 *   ...
 */
function peacetree_groups( $value ): array {
	$groups  = array();
	$current = null;
	foreach ( peacetree_lines( $value ) as $line ) {
		if ( str_starts_with( $line, '#' ) ) {
			if ( $current ) {
				$groups[] = $current;
			}
			$current = array(
				'title' => trim( ltrim( $line, '#' ) ),
				'items' => array(),
			);
		} else {
			if ( ! $current ) {
				$current = array(
					'title' => '',
					'items' => array(),
				);
			}
			$current['items'][] = $line;
		}
	}
	if ( $current ) {
		$groups[] = $current;
	}
	return $groups;
}

/** Normalise an attachment (ID or ACF image array) to { url, width, height, alt }. */
function peacetree_image( $value ): ?array {
	if ( is_array( $value ) && isset( $value['ID'] ) ) {
		$value = $value['ID'];
	}
	$id = (int) $value;
	if ( ! $id ) {
		return null;
	}
	$src = wp_get_attachment_image_src( $id, 'full' );
	if ( ! $src ) {
		return null;
	}
	return array(
		'url'    => $src[0],
		'width'  => (int) $src[1],
		'height' => (int) $src[2],
		'alt'    => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
	);
}

/** Rendered post content (blocks, shortcodes, autop) as HTML. */
function peacetree_content( WP_Post $post ): string {
	return trim( (string) apply_filters( 'the_content', $post->post_content ) );
}

/** Text fields may contain line breaks; return them as an array of lines. */
function peacetree_text_lines( $value ): array {
	return peacetree_lines( is_string( $value ) ? $value : '' );
}
