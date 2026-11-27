<?php
/**
 * Title: Footer
 * Slug: openmu-classic/footer
 * Inserter: no
 * Description: The silver ornament, the copyright of the game's owner and the OpenMU credit.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

$openmu_classic_credit = sprintf(
	/* translators: %s: link to the OpenMU project. */
	esc_html__( 'MU Online is a trademark of Webzen Inc.; the game graphics on this site belong to Webzen. This server runs on %s.', 'openmu-classic' ),
	'<a href="https://github.com/MUnique/OpenMU">OpenMU</a>'
);
?>
<!-- wp:group {"tagName":"footer","className":"cls-footer","layout":{"type":"constrained"}} -->
<footer class="wp-block-group cls-footer">
<!-- wp:separator {"className":"is-style-ornament"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-ornament"/>
<!-- /wp:separator -->
<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php echo wp_kses_post( $openmu_classic_credit ); ?></p>
<!-- /wp:paragraph -->
</footer>
<!-- /wp:group -->
