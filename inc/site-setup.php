<?php
/**
 * First activation: creates the pages of the portal and sets the front page and the news page.
 *
 * Runs once (after_switch_theme) and only adds what is missing, so an admin's own pages and
 * edits survive switching themes back and forth. Titles and starting content are in the site
 * language of the moment of activation. The menu in the header lists the pages in this order
 * (menu_order) until an admin builds their own menu in the Site Editor.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages of the portal in menu order: slug => title.
 *
 * @return array<string, string>
 */
function openmu_classic_pages(): array {
	return array(
		'home'       => __( 'Home', 'openmu-classic' ),
		'news'       => __( 'News', 'openmu-classic' ),
		'download'   => __( 'Download', 'openmu-classic' ),
		'ranking'    => __( 'Ranking', 'openmu-classic' ),
		'events'     => __( 'Events', 'openmu-classic' ),
		'armory'     => __( 'Armory', 'openmu-classic' ),
		'mini-games' => __( 'Mini games', 'openmu-classic' ),
		'commands'   => __( 'Commands', 'openmu-classic' ),
		'account'    => __( 'Account', 'openmu-classic' ),
	);
}

/**
 * Pages that get the wide template (no sidebars): their plugin blocks need the room.
 *
 * @return string[] Slugs.
 */
function openmu_classic_wide_pages(): array {
	return array( 'ranking', 'armory', 'mini-games', 'events' );
}

/**
 * Starting content of a page (block markup), written once when the page is created.
 *
 * Pages with live game data start with the OpenMU WP Connect blocks; without the plugin those
 * blocks render nothing until it is installed.
 *
 * @param string $slug Page slug.
 * @return string Block markup.
 */
function openmu_classic_page_content( string $slug ): string {
	switch ( $slug ) {
		case 'ranking':
			return '<!-- wp:openmu/ranking {"limit":50} /-->';
		case 'mini-games':
			return '<!-- wp:openmu/minigame-ranking /-->';
		case 'armory':
			return '<!-- wp:openmu/armory /-->';
		case 'events':
			return '<!-- wp:openmu/events {"limit":12} /-->';
		case 'account':
			return '<!-- wp:openmu/account /-->';
		case 'download':
			return openmu_classic_download_markup();
		case 'commands':
			return openmu_classic_commands_markup();
	}

	return '';
}

/**
 * Getting into the game: three steps and two buttons (block markup). The buttons point to "#"
 * until an admin puts the real links in.
 *
 * @return string Block markup.
 */
function openmu_classic_download_markup(): string {
	$steps = array(
		__( 'Download the full game package, or only the launcher, which fetches and updates the game for you.', 'openmu-classic' ),
		__( 'Unpack it into any folder and start the launcher; it checks the game files on every start.', 'openmu-classic' ),
		__( 'Create your account on the Account page, log in and pick your class.', 'openmu-classic' ),
	);
	$out   = '<!-- wp:list {"ordered":true,"className":"is-style-jewels"} --><ol class="wp-block-list is-style-jewels">';
	foreach ( $steps as $step ) {
		$out .= '<!-- wp:list-item --><li>' . esc_html( $step ) . '</li><!-- /wp:list-item -->';
	}
	$out .= '</ol><!-- /wp:list -->';

	return $out
		. '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-gold"} --><div class="wp-block-button is-style-gold"><a class="wp-block-button__link wp-element-button" href="#">'
		. esc_html__( 'Download the game', 'openmu-classic' )
		. '</a></div><!-- /wp:button --><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">'
		. esc_html__( 'Launcher only', 'openmu-classic' )
		. '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
}

/**
 * Commands page: the chat commands every player of an OpenMU server can use, grouped like the
 * windows of the game, then the client's hotkeys (block markup).
 *
 * Only commands that OpenMU turns on by default and that need no game master status are listed
 * (checked against OpenMU's chat command plug-ins); /list in the game shows what a given server has
 * actually turned on. The hotkeys are the Season 6 client's (HotKey.cpp of the client). Admins
 * edit the page like any other once it exists.
 *
 * @return string Block markup.
 */
function openmu_classic_commands_markup(): string {
	$groups = array(
		array(
			__( 'Character', 'openmu-classic' ),
			array(
				array( _x( '/add <stat> <points>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'Spends free points on one stat: str, agi, vit, ene, or cmd (Command, Dark Lord only). Example: /add str 50.', 'openmu-classic' ) ),
				array( '/pkclear', __( 'Clears your killer status; the server may charge zen for it.', 'openmu-classic' ) ),
				array( '/offlevel', __( 'Keeps your character levelling while you are offline.', 'openmu-classic' ) ),
			),
		),
		array(
			__( 'Chat', 'openmu-classic' ),
			array(
				array( _x( '/post <text>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'A message to every player on this game server.', 'openmu-classic' ) ),
				array( _x( '/world <text>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'A message to the players of all game servers.', 'openmu-classic' ) ),
				array( _x( '~<text>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'Party chat.', 'openmu-classic' ) ),
				array( _x( '@<text>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'Guild chat.', 'openmu-classic' ) ),
				array( _x( '@@<text>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'Alliance chat.', 'openmu-classic' ) ),
			),
		),
		array(
			__( 'Travel and guilds', 'openmu-classic' ),
			array(
				array( _x( '/move <map>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'Warps you to a map, like the Move window (M). Some maps need a level or zen.', 'openmu-classic' ) ),
				array( _x( '/war <guild>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'Guild masters challenge another guild to a guild war.', 'openmu-classic' ) ),
				array( _x( '/battlesoccer <guild>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'Guild masters challenge another guild to Battle Soccer.', 'openmu-classic' ) ),
			),
		),
		array(
			__( 'Help', 'openmu-classic' ),
			array(
				array( '/list', __( 'Every command this server has turned on.', 'openmu-classic' ) ),
				array( _x( '/help <command>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'How to use one command.', 'openmu-classic' ) ),
				array( _x( '/language <code>', 'chat command usage: translate only the words in angle brackets', 'openmu-classic' ), __( 'The language of the server messages; without a code it lists the languages.', 'openmu-classic' ) ),
				array( '/waiting', __( 'Items that wait for room in your inventory.', 'openmu-classic' ) ),
				array( '/discord link', __( 'Links your account to the server\'s Discord, when the server has one connected.', 'openmu-classic' ) ),
			),
		),
	);
	$keys   = array(
		array( 'C', __( 'Character', 'openmu-classic' ) ),
		array( 'I / V', __( 'Inventory', 'openmu-classic' ) ),
		array( 'M', __( 'Move', 'openmu-classic' ) ),
		array( 'P', __( 'Party', 'openmu-classic' ) ),
		array( 'G', __( 'Guild', 'openmu-classic' ) ),
		array( 'F', __( 'Friends', 'openmu-classic' ) ),
		array( 'T', __( 'Quests', 'openmu-classic' ) ),
		array( 'A', __( 'Master skill tree', 'openmu-classic' ) ),
		array( 'D', __( 'Command window', 'openmu-classic' ) ),
		array( 'Z', __( 'MU Helper', 'openmu-classic' ) ),
		array( 'Tab', __( 'Mini map', 'openmu-classic' ) ),
		array( 'F1', __( 'Help', 'openmu-classic' ) ),
	);

	$out = '<!-- wp:paragraph {"className":"is-style-notice"} --><p class="is-style-notice">'
		. esc_html__( 'Commands are typed in the chat: press Enter, type the command and press Enter again. Words in angle brackets are yours to fill in.', 'openmu-classic' )
		. '</p><!-- /wp:paragraph -->';

	$out .= '<!-- wp:group {"className":"cls-cmds","layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"18rem"}} --><div class="wp-block-group cls-cmds">';
	foreach ( $groups as $group ) {
		$out .= '<!-- wp:group {"className":"is-style-mu-inset","layout":{"type":"default"}} --><div class="wp-block-group is-style-mu-inset">'
			. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html( $group[0] ) . '</h3><!-- /wp:heading -->'
			. '<!-- wp:list {"className":"cls-cmds__list"} --><ul class="wp-block-list cls-cmds__list">';
		foreach ( $group[1] as $row ) {
			$out .= '<!-- wp:list-item --><li><code>' . esc_html( $row[0] ) . '</code> ' . esc_html( $row[1] ) . '</li><!-- /wp:list-item -->';
		}
		$out .= '</ul><!-- /wp:list --></div><!-- /wp:group -->';
	}
	$out .= '</div><!-- /wp:group -->';

	$out .= '<!-- wp:separator {"className":"is-style-ornament"} --><hr class="wp-block-separator has-alpha-channel-opacity is-style-ornament"/><!-- /wp:separator -->'
		. '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html__( 'Hotkeys', 'openmu-classic' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:list {"className":"cls-keys"} --><ul class="wp-block-list cls-keys">';
	foreach ( $keys as $key ) {
		$out .= '<!-- wp:list-item --><li><kbd>' . esc_html( $key[0] ) . '</kbd> ' . esc_html( $key[1] ) . '</li><!-- /wp:list-item -->';
	}
	$out .= '</ul><!-- /wp:list -->';

	return $out;
}

/**
 * Creates a page when no page with that slug exists yet.
 *
 * A page at the address in any status counts (a draft or private page is the admin's choice).
 *
 * @param string $slug    Page slug.
 * @param string $title   Page title.
 * @param string $content Block markup.
 * @param int    $order   Position in the menu.
 * @return int Page id (existing or new), 0 on failure.
 */
function openmu_classic_ensure_page( string $slug, string $title, string $content, int $order ): int {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $page ) {
		return (int) $page->ID;
	}
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
		'menu_order'   => $order,
	);
	if ( in_array( $slug, openmu_classic_wide_pages(), true ) ) {
		$args['page_template'] = 'page-wide';
	}
	$id = wp_insert_post( $args );

	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Activation step: the pages, then the reading settings (front page and news page).
 */
function openmu_classic_setup_site(): void {
	if ( get_option( 'openmu_classic_pages_created' ) ) {
		return;
	}

	$ids   = array();
	$order = 0;
	foreach ( openmu_classic_pages() as $slug => $title ) {
		$ids[ $slug ] = openmu_classic_ensure_page( $slug, $title, openmu_classic_page_content( $slug ), $order++ );
	}

	// Only take over the reading settings when the site still shows the default list of posts,
	// and only with a published front page (a draft "home" would leave visitors without one).
	$front = $ids['home'];
	$news  = $ids['news'];
	if ( $front && 'publish' === get_post_status( $front ) && 'posts' === get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front );
		if ( $news && 'publish' === get_post_status( $news ) ) {
			update_option( 'page_for_posts', $news );
		}
	}

	// Set only when every page is in place, so a failed insert is retried on the next activation.
	if ( ! in_array( 0, $ids, true ) ) {
		update_option( 'openmu_classic_pages_created', 1, false );
	}
}
add_action( 'after_switch_theme', 'openmu_classic_setup_site' );
