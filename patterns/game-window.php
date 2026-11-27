<?php
/**
 * Title: Game window
 * Slug: openmu-classic/game-window
 * Categories: openmu-classic
 * Description: A window of the game with a title and text. The first heading becomes the title in the frame.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"is-style-mu-window","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mu-window">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Window title', 'openmu-classic' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Write anything here: the window grows with its content.', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
