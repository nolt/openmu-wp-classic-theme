<?php
/**
 * OpenMU Classic: theme setup and assets.
 *
 * A classic server portal in the Season 6 game interface. Pieces:
 * - inc/client-assets.php  hands the bundled game client files (openmu-client/) to OpenMU WP Connect;
 * - inc/block-styles.php   block styles: game window, inset, item tooltip, stone/gold buttons, ornament;
 * - inc/blocks.php         theme blocks: hero, notice line, server orbs, class roster, account window (blocks/*);
 * - inc/site-setup.php     first activation: pages of the portal, front page and news page.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

define( 'OPENMU_CLASSIC_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

require_once __DIR__ . '/inc/client-assets.php';
require_once __DIR__ . '/inc/block-styles.php';
require_once __DIR__ . '/inc/blocks.php';
require_once __DIR__ . '/inc/site-setup.php';

/**
 * Theme supports, translations and the editor stylesheets.
 *
 * The editor loads the same stylesheet as the site (the editor looks like the page), plus a
 * small sheet for things that exist only in the editor (placeholders of the theme blocks).
 */
function openmu_classic_setup(): void {
	load_theme_textdomain( 'openmu-classic', get_template_directory() . '/languages' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_editor_style( array( 'assets/css/classic.css', 'assets/css/editor.css' ) );
}
add_action( 'after_setup_theme', 'openmu_classic_setup' );

/**
 * Site stylesheet and the small script (notice line, orbs). The script is deferred and only
 * enhances: without it the first notice and the orb levels are already in the markup.
 */
function openmu_classic_assets(): void {
	$uri = get_template_directory_uri() . '/assets';
	wp_enqueue_style( 'openmu-classic', $uri . '/css/classic.css', array(), OPENMU_CLASSIC_VERSION );
	wp_enqueue_script(
		'openmu-classic',
		$uri . '/js/classic.js',
		array(),
		OPENMU_CLASSIC_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'openmu_classic_assets' );

/**
 * Hands the plugin's colour variables the theme palette, after the plugin's own stylesheets
 * (OpenMU WP Connect defines neutral defaults on :root; the theme's values win by order).
 */
function openmu_classic_plugin_colors(): void {
	$css = ':root{--openmu-excellent:#1aff80;--openmu-option:#80b3ff;--openmu-requirement:#ff5a3c;'
		. '--openmu-muted:#a39a8b;--openmu-tooltip-bg:rgb(0 0 0/88%);--openmu-tooltip-text:#fff}';
	wp_add_inline_style( 'openmu-classic', $css );
}
add_action( 'wp_enqueue_scripts', 'openmu_classic_plugin_colors', 20 );

/**
 * Marks the page as scripted before it paints, so the notice line starts as one message
 * instead of a list that collapses a moment later (classic.js sets the same class).
 */
function openmu_classic_js_mark(): void {
	wp_print_inline_script_tag( "document.documentElement.classList.add('cls-js');" );
}
add_action( 'wp_head', 'openmu_classic_js_mark', 1 );

/**
 * Default site icon (a small gold diamond in a silver frame, drawn for the theme)
 * for sites without their own Site Icon; WordPress prints the admin's icon instead when set.
 */
function openmu_classic_default_icon(): void {
	if ( has_site_icon() ) {
		return;
	}
	$uri = get_template_directory_uri() . '/assets/icons/';
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $uri . 'favicon.svg' ) );
	printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( $uri . 'favicon-32.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $uri . 'apple-touch-icon.png' ) );
}
add_action( 'wp_head', 'openmu_classic_default_icon' );

/**
 * Dark colour scheme for native controls (scrollbars, date pickers, select lists) on the site.
 */
function openmu_classic_color_scheme(): void {
	echo '<meta name="color-scheme" content="dark">' . "\n";
}
add_action( 'wp_head', 'openmu_classic_color_scheme', 1 );
