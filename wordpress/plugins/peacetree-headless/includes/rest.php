<?php
/**
 * Read-only REST API for the Nuxt frontend: /wp-json/peacetree/v1/…
 * Responses are shaped for the frontend so it never depends on WordPress or
 * ACF internals.
 */
defined( 'ABSPATH' ) || exit;

const PEACETREE_NS = 'peacetree/v1';

add_action(
	'rest_api_init',
	static function () {
		$public = '__return_true';
		$slug   = array(
			'slug' => array(
				'type'              => 'string',
				'required'          => true,
				'sanitize_callback' => 'sanitize_title',
			),
		);

		register_rest_route( PEACETREE_NS, '/site', array( 'methods' => 'GET', 'callback' => 'peacetree_rest_site', 'permission_callback' => $public ) );
		register_rest_route( PEACETREE_NS, '/pages/(?P<slug>[a-z0-9-]+)', array( 'methods' => 'GET', 'callback' => 'peacetree_rest_page', 'permission_callback' => $public, 'args' => $slug ) );
		register_rest_route( PEACETREE_NS, '/team', array( 'methods' => 'GET', 'callback' => 'peacetree_rest_team', 'permission_callback' => $public ) );
		register_rest_route( PEACETREE_NS, '/team/(?P<slug>[a-z0-9-]+)', array( 'methods' => 'GET', 'callback' => 'peacetree_rest_team_member', 'permission_callback' => $public, 'args' => $slug ) );
	}
);

function peacetree_rest_site(): WP_REST_Response {
	$s = peacetree_settings();
	return new WP_REST_Response(
		array(
			'name'            => html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			'phone'           => $s['phone'],
			'fax'             => $s['fax'],
			'email'           => $s['email'],
			'city'            => $s['city'],
			'mailingAddress'  => peacetree_lines( $s['mailing_address'] ),
			'clientPortalUrl' => $s['client_portal_url'],
		)
	);
}

function peacetree_rest_page( WP_REST_Request $req ) {
	$post = get_page_by_path( $req['slug'], OBJECT, 'page' );
	if ( ! $post || 'publish' !== $post->post_status || post_password_required( $post ) ) {
		return new WP_Error( 'peacetree_not_found', 'Page not found', array( 'status' => 404 ) );
	}

	$id       = $post->ID;
	$template = (string) get_page_template_slug( $post );
	$short    = str_starts_with( $template, 'peacetree-' ) ? substr( $template, strlen( 'peacetree-' ) ) : 'standard';

	$data = array(
		'slug'     => $post->post_name,
		'title'    => html_entity_decode( get_the_title( $post ), ENT_QUOTES ),
		'template' => $short,
		'hero'     => array(
			'image' => peacetree_image( peacetree_field( 'hero_image', $id ) ),
			'text'  => peacetree_text_lines( peacetree_field( 'hero_text', $id ) ),
			'style' => peacetree_field( 'hero_style', $id ) ?: 'title',
		),
		'content'  => peacetree_content( $post ),
	);

	if ( 'home' === $short ) {
		$data['home'] = array(
			'officeHeading' => (string) peacetree_field( 'office_heading', $id ),
			'officeImage'   => peacetree_image( peacetree_field( 'office_image', $id ) ),
			'mapQuery'      => (string) peacetree_field( 'map_query', $id ),
		);
	}

	if ( 'about' === $short ) {
		$data['about'] = array(
			'servicesHeading'    => (string) peacetree_field( 'services_heading', $id ),
			'servicesSubheading' => (string) peacetree_field( 'services_subheading', $id ),
			'services'           => peacetree_groups( peacetree_field( 'services', $id ) ),
			'expectImage'        => peacetree_image( peacetree_field( 'expect_image', $id ) ),
			'expectContent'      => (string) peacetree_field( 'expect_content', $id ),
		);
	}

	return new WP_REST_Response( $data );
}

function peacetree_team_summary( WP_Post $post ): array {
	return array(
		'slug'       => $post->post_name,
		'name'       => html_entity_decode( get_the_title( $post ), ENT_QUOTES ),
		'roles'      => peacetree_lines( peacetree_field( 'roles', $post->ID ) ),
		'headshot'   => peacetree_image( get_post_thumbnail_id( $post ) ),
		'hasProfile' => '' !== trim( wp_strip_all_tags( $post->post_content ) ),
	);
}

function peacetree_rest_team(): WP_REST_Response {
	$posts = get_posts(
		array(
			'post_type'      => 'team_member',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);
	return new WP_REST_Response( array_map( 'peacetree_team_summary', $posts ) );
}

function peacetree_rest_team_member( WP_REST_Request $req ) {
	$posts = get_posts(
		array(
			'post_type'      => 'team_member',
			'post_status'    => 'publish',
			'name'           => $req['slug'],
			'posts_per_page' => 1,
		)
	);
	if ( ! $posts ) {
		return new WP_Error( 'peacetree_not_found', 'Team member not found', array( 'status' => 404 ) );
	}
	$post    = $posts[0];
	$id      = $post->ID;
	$summary = peacetree_team_summary( $post );

	$sections = array();
	foreach ( array(
		'special_interests'  => 'Special Interests',
		'populations_served' => 'Populations Served',
		'modalities'         => 'Modalities',
	) as $field => $title ) {
		$items = peacetree_lines( peacetree_field( $field, $id ) );
		if ( $items ) {
			$sections[] = array(
				'title' => $title,
				'items' => $items,
			);
		}
	}

	return new WP_REST_Response(
		array_merge(
			$summary,
			array(
				'pronouns'  => (string) peacetree_field( 'pronouns', $id ),
				'heroImage' => peacetree_image( peacetree_field( 'hero_image', $id ) ),
				'photo'     => peacetree_image( peacetree_field( 'profile_photo', $id ) ) ?? $summary['headshot'],
				'sections'  => $sections,
				'bio'       => peacetree_content( $post ),
				'note'      => (string) peacetree_field( 'note', $id ),
			)
		)
	);
}
