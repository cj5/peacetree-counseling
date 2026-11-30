<?php
/**
 * Settings → Peace Tree: practice-wide details used across the frontend.
 */
defined( 'ABSPATH' ) || exit;

function peacetree_settings_fields(): array {
	return array(
		'phone'             => array( 'Phone', 'text', '' ),
		'fax'               => array( 'Fax', 'text', '' ),
		'email'             => array( 'Email', 'email', '' ),
		'city'              => array( 'City', 'text', 'e.g. Osceola, WI' ),
		'mailing_address'   => array( 'Mailing address', 'textarea', 'One line per row. Used on the Employment page.' ),
		'client_portal_url' => array( 'Client portal URL', 'url', 'Where the green “Client Portal” button links.' ),
		'frontend_url'      => array( 'Frontend (Nuxt) URL', 'url', 'The public website address, e.g. https://peacetreecounseling.com. Visitors to this WordPress site are redirected there, and “View” links point there.' ),
	);
}

function peacetree_settings(): array {
	$saved = get_option( 'peacetree_settings', array() );
	$out   = array();
	foreach ( array_keys( peacetree_settings_fields() ) as $key ) {
		$out[ $key ] = isset( $saved[ $key ] ) ? (string) $saved[ $key ] : '';
	}
	return $out;
}

add_action(
	'admin_init',
	static function () {
		register_setting(
			'peacetree',
			'peacetree_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ) {
					$clean = array();
					foreach ( peacetree_settings_fields() as $key => [ , $type ] ) {
						$value = isset( $input[ $key ] ) ? (string) $input[ $key ] : '';
						$clean[ $key ] = match ( $type ) {
							'email'    => sanitize_email( $value ),
							'url'      => esc_url_raw( $value ),
							'textarea' => sanitize_textarea_field( $value ),
							default    => sanitize_text_field( $value ),
						};
					}
					return $clean;
				},
			)
		);
	}
);

add_action(
	'admin_menu',
	static function () {
		add_options_page( 'Peace Tree settings', 'Peace Tree', 'manage_options', 'peacetree', 'peacetree_render_settings_page' );
	}
);

function peacetree_render_settings_page(): void {
	$values = peacetree_settings();
	?>
	<div class="wrap">
		<h1>Peace Tree settings</h1>
		<p>Practice details used across the website. The site title comes from <a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>">Settings → General</a>.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'peacetree' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( peacetree_settings_fields() as $key => [ $label, $type, $help ] ) : ?>
					<?php $id = 'peacetree_' . $key; ?>
					<tr>
						<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<?php if ( 'textarea' === $type ) : ?>
								<textarea class="large-text" rows="4" id="<?php echo esc_attr( $id ); ?>" name="peacetree_settings[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $values[ $key ] ); ?></textarea>
							<?php else : ?>
								<input class="regular-text" type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $id ); ?>" name="peacetree_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $values[ $key ] ); ?>" />
							<?php endif; ?>
							<?php if ( $help ) : ?>
								<p class="description"><?php echo esc_html( $help ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
