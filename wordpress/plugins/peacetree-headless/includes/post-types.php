<?php
defined( 'ABSPATH' ) || exit;

function peacetree_register_post_types(): void {
	register_post_type(
		'team_member',
		array(
			'labels'        => array(
				'name'               => 'Team Members',
				'singular_name'      => 'Team Member',
				'add_new_item'       => 'Add Team Member',
				'edit_item'          => 'Edit Team Member',
				'new_item'           => 'New Team Member',
				'view_item'          => 'View Team Member',
				'search_items'       => 'Search Team Members',
				'not_found'          => 'No team members found',
				'all_items'          => 'All Team Members',
				'featured_image'     => 'Headshot (Our Team grid)',
				'set_featured_image' => 'Set headshot',
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-groups',
			'menu_position' => 20,
			// Title = name with credentials, editor = bio, page-attributes = display order.
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'rewrite'       => array( 'slug' => 'team' ),
			'has_archive'   => false,
		)
	);
}
add_action( 'init', 'peacetree_register_post_types' );

// Make the page templates selectable regardless of the active theme.
add_filter(
	'theme_page_templates',
	static function ( array $templates ): array {
		return array_merge( $templates, peacetree_page_templates() );
	}
);

// Show the display order in the team list and sort by it.
add_filter(
	'manage_team_member_posts_columns',
	static function ( array $cols ): array {
		$cols['menu_order'] = 'Order';
		return $cols;
	}
);
add_action(
	'manage_team_member_posts_custom_column',
	static function ( string $col, int $post_id ): void {
		if ( 'menu_order' === $col ) {
			echo (int) get_post_field( 'menu_order', $post_id );
		}
	},
	10,
	2
);
add_action(
	'pre_get_posts',
	static function ( WP_Query $q ): void {
		if ( is_admin() && $q->is_main_query() && 'team_member' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
			$q->set( 'orderby', 'menu_order' );
			$q->set( 'order', 'ASC' );
		}
	}
);
