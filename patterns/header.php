<?php
/**
 * Title: Header
 * Slug: openmu-classic/header
 * Inserter: no
 * Description: Top bar: small MU logo and site title, the menu (the site's pages until you build a menu) and the Play now button to the Download page.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

$openmu_classic_play = openmu_classic_page_url( 'download' );
?>
<!-- wp:group {"tagName":"header","className":"cls-topbar","layout":{"type":"constrained","contentSize":"1240px"}} -->
<header class="wp-block-group cls-topbar">
<!-- wp:group {"className":"cls-topbar__in","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group cls-topbar__in">
<!-- wp:group {"className":"cls-brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group cls-brand">
<!-- wp:image {"width":"74px","sizeSlug":"full","linkDestination":"custom","className":"cls-brand__logo"} -->
<figure class="wp-block-image size-full is-resized cls-brand__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/ui/mu-logo.webp' ); ?>" alt="<?php echo esc_attr__( 'MU Online', 'openmu-classic' ); ?>" style="width:74px"/></a></figure>
<!-- /wp:image -->
<!-- wp:site-title {"level":0,"fontSize":"large"} /-->
</div>
<!-- /wp:group -->
<!-- wp:navigation {"overlayMenu":"mobile","className":"cls-nav","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} /-->
<?php if ( '' !== $openmu_classic_play ) : ?>
<!-- wp:buttons {"className":"cls-topbar__play"} -->
<div class="wp-block-buttons cls-topbar__play"><!-- wp:button {"className":"is-style-gold"} -->
<div class="wp-block-button is-style-gold"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $openmu_classic_play ); ?>"><?php echo esc_html__( 'Play now', 'openmu-classic' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?>
</div>
<!-- /wp:group -->
</header>
<!-- /wp:group -->
