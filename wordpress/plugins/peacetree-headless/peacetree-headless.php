<?php
/**
 * Plugin Name: Peace Tree Headless
 * Description: Turns WordPress into the content backend for the Peace Tree Counseling Nuxt site: team members, page fields, site settings and a REST API at /wp-json/peacetree/v1.
 * Version:     1.0.0
 * Requires at least: 6.4
 * Requires PHP: 8.0
 * Requires Plugins: advanced-custom-fields
 * Text Domain: peacetree
 */

defined( 'ABSPATH' ) || exit;

define( 'PEACETREE_DIR', __DIR__ );

require_once PEACETREE_DIR . '/includes/helpers.php';
require_once PEACETREE_DIR . '/includes/post-types.php';
require_once PEACETREE_DIR . '/includes/fields.php';
require_once PEACETREE_DIR . '/includes/settings.php';
require_once PEACETREE_DIR . '/includes/rest.php';
require_once PEACETREE_DIR . '/includes/headless.php';

register_activation_hook(
	__FILE__,
	static function () {
		peacetree_register_post_types();
		flush_rewrite_rules();
	}
);

add_action(
	'admin_notices',
	static function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			echo '<div class="notice notice-error"><p><strong>Peace Tree Headless</strong> needs the <em>Advanced Custom Fields</em> plugin. Please install and activate it.</p></div>';
		}
	}
);
