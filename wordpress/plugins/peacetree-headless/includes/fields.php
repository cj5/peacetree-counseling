<?php
/**
 * ACF field groups, defined in code so they're version-controlled and
 * identical on every environment. (They show in the editor; they are not
 * editable under ACF → Field Groups.)
 */
defined( 'ABSPATH' ) || exit;

function peacetree_list_help( string $what ): string {
	return "One {$what} per line.";
}

add_action(
	'acf/include_fields',
	static function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		$image = static fn( string $key, string $name, string $label, string $instructions = '' ) => array(
			'key'           => $key,
			'name'          => $name,
			'label'         => $label,
			'type'          => 'image',
			'return_format' => 'id',
			'preview_size'  => 'medium',
			'library'       => 'all',
			'instructions'  => $instructions,
		);
		$textarea = static fn( string $key, string $name, string $label, string $instructions = '', int $rows = 6 ) => array(
			'key'          => $key,
			'name'         => $name,
			'label'        => $label,
			'type'         => 'textarea',
			'new_lines'    => '',
			'rows'         => $rows,
			'instructions' => $instructions,
		);
		$text = static fn( string $key, string $name, string $label, string $instructions = '' ) => array(
			'key'          => $key,
			'name'         => $name,
			'label'        => $label,
			'type'         => 'text',
			'instructions' => $instructions,
		);

		// ---- Every page: hero banner ---------------------------------------
		acf_add_local_field_group(
			array(
				'key'        => 'group_pt_page_hero',
				'title'      => 'Hero banner',
				'menu_order' => 0,
				'position'   => 'acf_after_title',
				'location'   => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ) ),
				'fields'     => array(
					$image( 'field_pt_hero_image', 'hero_image', 'Hero image', 'Wide photo shown at the top of the page (about 2000×650 works well). On “Our Team” this is the group photo.' ),
					$textarea( 'field_pt_hero_text', 'hero_text', 'Hero text', 'Text shown over the hero image. Line breaks are kept.', 4 ),
					array(
						'key'           => 'field_pt_hero_style',
						'name'          => 'hero_style',
						'label'         => 'Hero text style',
						'type'          => 'select',
						'choices'       => array(
							'tagline' => 'Tagline – light white text (Home)',
							'callout' => 'Callout – text in a soft panel (About)',
							'title'   => 'Title – bold white heading (Resources)',
							'pill'    => 'Pill – bold white heading in a rounded pill (Employment)',
						),
						'default_value' => 'title',
						'return_format' => 'value',
					),
				),
			)
		);

		// ---- Home ------------------------------------------------------------
		acf_add_local_field_group(
			array(
				'key'      => 'group_pt_home',
				'title'    => 'Home page',
				'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'peacetree-home' ) ) ),
				'fields'   => array(
					array(
						'key'     => 'field_pt_home_note',
						'label'   => '',
						'name'    => '',
						'type'    => 'message',
						'message' => 'The main editor content is the introduction paragraph(s). Phone, fax and email come from <strong>Settings → Peace Tree</strong>.',
					),
					$text( 'field_pt_office_heading', 'office_heading', 'Office heading', 'e.g. “Office located in Osceola, WI”' ),
					$image( 'field_pt_office_image', 'office_image', 'Office photo' ),
					$text( 'field_pt_map_query', 'map_query', 'Map search', 'What Google Maps should search for, e.g. “Peace Tree Counseling LLC, Osceola, WI” or a street address.' ),
				),
			)
		);

		// ---- About -----------------------------------------------------------
		acf_add_local_field_group(
			array(
				'key'      => 'group_pt_about',
				'title'    => 'About page',
				'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'peacetree-about' ) ) ),
				'fields'   => array(
					array(
						'key'     => 'field_pt_about_note',
						'label'   => '',
						'name'    => '',
						'type'    => 'message',
						'message' => 'The main editor content is shown at the bottom of the page (financial information, insurance, cancellation policy).',
					),
					$text( 'field_pt_services_heading', 'services_heading', 'Services heading' ),
					$text( 'field_pt_services_subheading', 'services_subheading', 'Services subheading' ),
					$textarea(
						'field_pt_services',
						'services',
						'Services',
						'Start each group with “# ” and its title, then one item per line. Groups flow into three columns.',
						18
					),
					$image( 'field_pt_expect_image', 'expect_image', '“What to expect” photo' ),
					array(
						'key'          => 'field_pt_expect_content',
						'name'         => 'expect_content',
						'label'        => '“What to expect” text',
						'type'         => 'wysiwyg',
						'tabs'         => 'all',
						'toolbar'      => 'basic',
						'media_upload' => 0,
					),
				),
			)
		);

		// ---- Team member -----------------------------------------------------
		acf_add_local_field_group(
			array(
				'key'      => 'group_pt_team_member',
				'title'    => 'Team member details',
				'position' => 'acf_after_title',
				'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'team_member' ) ) ),
				'fields'   => array(
					array(
						'key'     => 'field_pt_tm_note',
						'label'   => '',
						'name'    => '',
						'type'    => 'message',
						'message' => 'Title = name with credentials (e.g. “Cody Dexter, MS, LMFT”). The editor content is the bio — if it is empty, the person is listed on Our Team without a profile page. Set the headshot as the Featured Image and the display order under Page Attributes → Order.',
					),
					$textarea( 'field_pt_roles', 'roles', 'Roles', peacetree_list_help( 'role' ) . ' Shown under the name on Our Team.', 3 ),
					$text( 'field_pt_pronouns', 'pronouns', 'Pronouns', 'e.g. “She, Her, Hers”' ),
					$image( 'field_pt_profile_photo', 'profile_photo', 'Profile photo', 'Shown on the profile page. Falls back to the headshot.' ),
					$image( 'field_pt_tm_hero_image', 'hero_image', 'Profile banner image', 'Wide photo at the top of the profile page.' ),
					$textarea( 'field_pt_special_interests', 'special_interests', 'Special interests', peacetree_list_help( 'item' ) ),
					$textarea( 'field_pt_populations', 'populations_served', 'Populations served', peacetree_list_help( 'item' ) ),
					$textarea( 'field_pt_modalities', 'modalities', 'Modalities', peacetree_list_help( 'item' ) ),
					$text( 'field_pt_tm_extra', 'note', 'Note', 'Optional line shown under the bio, e.g. a supervision statement.' ),
				),
			)
		);
	}
);
