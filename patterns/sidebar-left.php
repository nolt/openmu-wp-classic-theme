<?php
/**
 * Title: Left sidebar
 * Slug: openmu-classic/sidebar-left
 * Inserter: no
 * Description: Two game windows: Account (the openmu-classic/account block: Log in and Register for visitors, the characters and Log out for a logged-in player) and Server (live orbs and the server's rates; edit the rates in the Site Editor).
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"aside","className":"cls-side cls-side--left","layout":{"type":"default"}} -->
<aside class="wp-block-group cls-side cls-side--left">
<!-- wp:openmu-classic/account /-->
<!-- wp:group {"className":"is-style-mu-window","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mu-window">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Server', 'openmu-classic' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:openmu-classic/orbs /-->
<!-- wp:table {"className":"is-style-game cls-rates"} -->
<figure class="wp-block-table is-style-game cls-rates"><table><tbody>
<tr><td><?php echo esc_html__( 'Version', 'openmu-classic' ); ?></td><td>Season 6 Ep. 3</td></tr>
<tr><td><?php echo esc_html__( 'Experience', 'openmu-classic' ); ?></td><td>×100</td></tr>
<tr><td><?php echo esc_html__( 'Item drop', 'openmu-classic' ); ?></td><td>40%</td></tr>
<tr><td><?php echo esc_html__( 'Max level', 'openmu-classic' ); ?></td><td>400</td></tr>
</tbody></table></figure>
<!-- /wp:table -->
</div>
<!-- /wp:group -->
</aside>
<!-- /wp:group -->
