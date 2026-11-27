<?php
/**
 * Title: Item tooltip
 * Slug: openmu-classic/item-tooltip
 * Categories: openmu-classic
 * Description: An item description like in the game's inventory: name in excellent green, base values in white, options in blue. Change the lines and their colours (palette: game colours) as you like.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"is-style-item-tooltip","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-item-tooltip">
<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"excellent"} -->
<p class="has-excellent-color has-text-color" style="font-weight:700">Excellent Lightning Sword +13</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"white"} -->
<p class="has-white-color has-text-color"><?php echo esc_html__( 'One-handed damage: 168 ~ 179', 'openmu-classic' ); ?><br><?php echo esc_html__( 'Attack speed: 50', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"option"} -->
<p class="has-option-color has-text-color"><?php echo esc_html__( 'Luck (critical damage rate +5%)', 'openmu-classic' ); ?><br><?php echo esc_html__( 'Additional damage +16', 'openmu-classic' ); ?><br><?php echo esc_html__( 'Excellent damage rate +10%', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
