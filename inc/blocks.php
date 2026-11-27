<?php
/**
 * Theme blocks: the pieces of the portal that templates place with one block comment each.
 *
 * - openmu-classic/hero    the login screen art with the MU logo, site title, tagline and two buttons
 * - openmu-classic/notice  the yellow "[Notice]" line with the latest news titles
 * - openmu-classic/orbs    the server status as the HUD's health and mana orbs (needs OpenMU WP Connect)
 * - openmu-classic/roster  the seven classes of the game with their renders from the client
 * - openmu-classic/account the account window: log in / register, or the logged-in player's characters
 *
 * They are server-rendered on every request; in the editor, assets/js/editor-blocks.js shows the
 * same markup as a live preview (ServerSideRender) with the block settings in the sidebar.
 * Markup lives in the render files in blocks/.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the editor script shared by the blocks, then the blocks from blocks/<name>/block.json.
 *
 * The script (assets/js/editor-blocks.js) tells the block editor about the blocks and previews
 * them with their render.php; every block.json names it as its editorScript, so it only loads
 * in the editor.
 */
function openmu_classic_register_blocks(): void {
	wp_register_script(
		'openmu-classic-editor-blocks',
		get_theme_file_uri( 'assets/js/editor-blocks.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
	wp_set_script_translations( 'openmu-classic-editor-blocks', 'openmu-classic', get_theme_file_path( 'languages' ) );

	foreach ( array( 'hero', 'notice', 'orbs', 'roster', 'account' ) as $name ) {
		register_block_type( get_theme_file_path( 'blocks/' . $name ) );
	}
}
add_action( 'init', 'openmu_classic_register_blocks' );

/**
 * Address of a published page of the portal by its slug.
 *
 * @param string $slug Page slug (e.g. "download").
 * @return string Page address, or '' when there is no published page with that slug.
 */
function openmu_classic_page_url( string $slug ): string {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( ! $page || 'publish' !== $page->post_status || post_password_required( $page ) ) {
		return '';
	}
	$url = get_permalink( $page );

	return $url ? $url : '';
}

/**
 * Server status from the OpenMU WP Connect plugin.
 *
 * @return array{online: bool, players: int}|null Status, or null without the plugin or when
 *         the plugin cannot tell (API unreachable).
 */
function openmu_classic_server_status(): ?array {
	if ( ! function_exists( 'openmu_wp_connect_source' ) ) {
		return null;
	}
	$status = openmu_wp_connect_source()->get_status();
	if ( ! is_array( $status ) ) {
		return null;
	}

	return array(
		'online'  => ! empty( $status['online'] ),
		'players' => max( 0, (int) ( $status['players'] ?? 0 ) ),
	);
}

/**
 * The classes shown by the roster, in the order of the game's character creation.
 *
 * @return array<string, array{0: string, 1: string}> Render slug => class name, one-line description.
 */
function openmu_classic_classes(): array {
	return array(
		'dark-knight'     => array( 'Dark Knight', __( 'Strength and the sword', 'openmu-classic' ) ),
		'dark-wizard'     => array( 'Dark Wizard', __( 'Magic of the elements', 'openmu-classic' ) ),
		'fairy-elf'       => array( 'Fairy Elf', __( 'The bow and blessings', 'openmu-classic' ) ),
		'magic-gladiator' => array( 'Magic Gladiator', __( 'Sword and magic', 'openmu-classic' ) ),
		'dark-lord'       => array( 'Dark Lord', __( 'Command and the raven', 'openmu-classic' ) ),
		'summoner'        => array( 'Summoner', __( 'Curses and summons', 'openmu-classic' ) ),
		'rage-fighter'    => array( 'Rage Fighter', __( 'Bare-handed fighting', 'openmu-classic' ) ),
	);
}

/**
 * Whether the Account page offers registration (its OpenMU WP Connect account block has
 * "allowRegistration" on), so the sidebar shows a Register button only when it leads somewhere.
 *
 * @return bool
 */
function openmu_classic_registration_open(): bool {
	$page = get_page_by_path( 'account', OBJECT, 'page' );
	if ( ! $page || 'publish' !== $page->post_status || post_password_required( $page ) ) {
		return false;
	}
	// Walk nested blocks too (the account block may sit in a group or columns); depth-limited.
	$stack = array_map( fn( $b ) => array( $b, 0 ), parse_blocks( $page->post_content ) );
	while ( $stack ) {
		list( $block, $depth ) = array_pop( $stack );
		if ( 'openmu/account' === ( $block['blockName'] ?? '' ) ) {
			return ! empty( $block['attrs']['allowRegistration'] );
		}
		if ( $depth < 8 && ! empty( $block['innerBlocks'] ) ) {
			foreach ( $block['innerBlocks'] as $inner ) {
				$stack[] = array( $inner, $depth + 1 );
			}
		}
	}

	return false;
}
