<?php
/**
 * Title: Page not found
 * Slug: openmu-classic/page-404
 * Inserter: no
 * Description: A game message window for addresses that lead nowhere, with a search field.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"is-style-mu-window cls-404","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mu-window cls-404">
<!-- wp:heading {"level":1,"className":"mu-window__title"} -->
<h1 class="wp-block-heading mu-window__title"><?php echo esc_html__( 'Page not found', 'openmu-classic' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-notice"} -->
<p class="is-style-notice"><?php echo esc_html__( 'You cannot move to this place. The page may have been moved or removed.', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'openmu-classic' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search the news…', 'openmu-classic' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'openmu-classic' ); ?>"} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-gold"} -->
<div class="wp-block-button is-style-gold"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Back to the front page', 'openmu-classic' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
