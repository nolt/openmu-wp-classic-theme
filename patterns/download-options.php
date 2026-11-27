<?php
/**
 * Title: Download options
 * Slug: openmu-classic/download-options
 * Categories: openmu-classic
 * Description: One inset per way to get the game: the launcher (Linux and Windows) and the full client for Linux and for Windows. Put your download address on each button and delete the options you don't offer.
 * Keywords: download, client, launcher, linux, windows
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Pick one. All of them connect to the same server.', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"cls-download","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"grid","minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group cls-download">
<!-- wp:group {"className":"is-style-mu-inset","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mu-inset">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Launcher', 'openmu-classic' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Installs the game and keeps it up to date', 'openmu-classic' ); ?><br><?php echo esc_html__( 'System: Linux and Windows', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"option"} -->
<p class="has-option-color has-text-color"><?php echo esc_html__( 'Recommended for most players', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-gold"} -->
<div class="wp-block-button is-style-gold"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Download the launcher', 'openmu-classic' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-mu-inset","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mu-inset">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Full client: Linux', 'openmu-classic' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'The whole game in one archive', 'openmu-classic' ); ?><br><?php echo esc_html__( 'System: 64-bit Linux', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"option"} -->
<p class="has-option-color has-text-color"><?php echo esc_html__( 'For players who update by hand', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Download for Linux', 'openmu-classic' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-mu-inset","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mu-inset">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html__( 'Full client: Windows', 'openmu-classic' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'The whole game in one archive', 'openmu-classic' ); ?><br><?php echo esc_html__( 'System: Windows 10 or newer', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"option"} -->
<p class="has-option-color has-text-color"><?php echo esc_html__( 'For players who update by hand', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Download for Windows', 'openmu-classic' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
