<?php
/**
 * Title: Right sidebar
 * Slug: openmu-classic/sidebar-right
 * Inserter: no
 * Description: Two game windows: the top five characters and the next events (both from OpenMU WP Connect), each with a link to its full page.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

$openmu_classic_ranking = openmu_classic_page_url( 'ranking' );
$openmu_classic_events  = openmu_classic_page_url( 'events' );
?>
<!-- wp:group {"tagName":"aside","className":"cls-side cls-side--right","layout":{"type":"default"}} -->
<aside class="wp-block-group cls-side cls-side--right">
<!-- wp:group {"className":"is-style-mu-window cls-compact","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mu-window cls-compact">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Top players', 'openmu-classic' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:openmu/ranking {"limit":5} /-->
<?php if ( '' !== $openmu_classic_ranking ) : ?>
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><a href="<?php echo esc_url( $openmu_classic_ranking ); ?>"><?php echo esc_html__( 'Full ranking »', 'openmu-classic' ); ?></a></p>
<!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-mu-window cls-compact","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mu-window cls-compact">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Events', 'openmu-classic' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:openmu/events {"limit":5} /-->
<?php if ( '' !== $openmu_classic_events ) : ?>
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><a href="<?php echo esc_url( $openmu_classic_events ); ?>"><?php echo esc_html__( 'All events »', 'openmu-classic' ); ?></a></p>
<!-- /wp:paragraph -->
<?php endif; ?>
</div>
<!-- /wp:group -->
</aside>
<!-- /wp:group -->
