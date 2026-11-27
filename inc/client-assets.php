<?php
/**
 * Game client files for the OpenMU WP Connect plugin, bundled with the theme.
 *
 * The folder openmu-client/ holds what the plugin reads for an armory that looks like the game:
 * character-view/ (inventory textures, built by tools/art/client.py from the client's
 * Data/Interface), classes/ (one render per class) and data/ (the client's item data).
 *
 * The theme only offers its folder: when the site owner has put their own files into the
 * plugin's default folder (wp-content/uploads/openmu-wp-connect-client/), those stay in use,
 * and any other filter (priority after 10) still has the last word.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Points the plugin at the theme's client folder unless the default folder exists.
 *
 * @param mixed $folder The plugin's default folder (array with path and url).
 * @return mixed The theme folder, or the unchanged value.
 */
function openmu_classic_client_assets( $folder ) {
	if ( is_array( $folder ) && ! empty( $folder['path'] ) && is_dir( (string) $folder['path'] ) ) {
		return $folder;
	}

	return array(
		'path' => get_template_directory() . '/openmu-client/',
		'url'  => get_template_directory_uri() . '/openmu-client/',
	);
}
add_filter( 'openmu_wp_connect_client_assets', 'openmu_classic_client_assets', 9 );
