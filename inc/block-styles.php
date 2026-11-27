<?php
/**
 * Block styles of the theme, picked in the editor's Styles panel (no class names to type).
 *
 * - Group "Game window": the Season 6 character window frame with stone inside. The first
 *   heading in it becomes the window title. Same class as the OpenMU WP Connect blocks use for
 *   their own windows (is-style-mu-window), so plugin windows and theme windows match.
 * - Group "Inset": the game's table frame (dark field with a thin silver edge).
 * - Group "Item tooltip": black box with centred lines, like an item description in game;
 *   colour the lines with the palette's game colours (Excellent green, Option blue ...).
 * - Group "Numbered steps": every group inside it gets a gold number in a round medallion
 *   (1, 2, 3 ...); steps can be added or reordered and the numbers follow.
 * - Button "Gold": stone button with gold lettering, for the main call to action.
 * - Separator "Ornament": the client's silver flourish instead of a line.
 * - Paragraph "Notice": a yellow system message line ("[Notice] ..." in game).
 * - List "Jewels": list marks drawn as small gems.
 * - Image "Framed": the inset frame around a picture.
 * - Table "Game table": rows with the client's thin lines, header in gold.
 *
 * All drawing lives in assets/css/classic.css under the is-style-* classes.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the block styles.
 */
function openmu_classic_block_styles(): void {
	$styles = array(
		'core/group'     => array(
			'mu-window'    => _x( 'Game window', 'block style', 'openmu-classic' ),
			'mu-inset'     => _x( 'Inset', 'block style', 'openmu-classic' ),
			'item-tooltip' => _x( 'Item tooltip', 'block style', 'openmu-classic' ),
			'steps'        => _x( 'Numbered steps', 'block style', 'openmu-classic' ),
		),
		'core/button'    => array(
			'gold' => _x( 'Gold', 'block style', 'openmu-classic' ),
		),
		'core/separator' => array(
			'ornament' => _x( 'Ornament', 'block style', 'openmu-classic' ),
		),
		'core/paragraph' => array(
			'notice' => _x( 'Notice', 'block style', 'openmu-classic' ),
		),
		'core/list'      => array(
			'jewels' => _x( 'Jewels', 'block style', 'openmu-classic' ),
		),
		'core/image'     => array(
			'framed' => _x( 'Framed', 'block style', 'openmu-classic' ),
		),
		'core/table'     => array(
			'game' => _x( 'Game table', 'block style', 'openmu-classic' ),
		),
	);

	foreach ( $styles as $block => $list ) {
		foreach ( $list as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'openmu_classic_block_styles' );

/**
 * Pattern category for the theme's insertable patterns (game window, item tooltip, notice, classes, download options).
 */
function openmu_classic_pattern_category(): void {
	register_block_pattern_category( 'openmu-classic', array( 'label' => _x( 'MU Online', 'pattern category', 'openmu-classic' ) ) );
}
add_action( 'init', 'openmu_classic_pattern_category' );
