<?php
/**
 * Headless behaviour: WordPress's own theme frontend is not the website, so
 * send visitors (and "View page" links) to the Nuxt frontend instead.
 */
defined( 'ABSPATH' ) || exit;

function peacetree_frontend_url(): string {
	return untrailingslashit( peacetree_settings()['frontend_url'] );
}

/** Frontend path for a post, mirroring the Nuxt routes. */
function peacetree_frontend_path( WP_Post $post ): string {
	if ( 'team_member' === $post->post_type ) {
		return '/team/' . $post->post_name;
	}
	if ( 'page' === $post->post_type ) {
		$uri = get_page_uri( $post );
		if ( 'home' === $uri || (int) get_option( 'page_on_front' ) === $post->ID ) {
			return '/';
		}
		return '/' . $uri;
	}
	return '/';
}

// Redirect frontend requests (not admin, login, REST, cron or feeds) to Nuxt.
add_action(
	'template_redirect',
	static function () {
		$frontend = peacetree_frontend_url();
		if ( ! $frontend || is_admin() || wp_doing_ajax() || wp_doing_cron() || is_feed() || is_preview() ) {
			return;
		}
		$post = is_singular() ? get_queried_object() : null;
		$path = $post instanceof WP_Post ? peacetree_frontend_path( $post ) : '/';
		wp_redirect( $frontend . $path, 302, 'Peace Tree Headless' );
		exit;
	}
);

// Point permalinks shown in the admin ("View page", "Visit") at the frontend.
$peacetree_link = static function ( string $link, $post ) {
	$frontend = peacetree_frontend_url();
	$post     = get_post( $post );
	if ( ! $frontend || ! $post || 'publish' !== $post->post_status ) {
		return $link;
	}
	return $frontend . peacetree_frontend_path( $post );
};
add_filter( 'page_link', $peacetree_link, 10, 2 );
add_filter( 'post_type_link', $peacetree_link, 10, 2 );
