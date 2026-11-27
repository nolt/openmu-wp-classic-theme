<?php
/**
 * Title: Front page news
 * Slug: openmu-classic/front-news
 * Inserter: no
 * Description: The News window of the front page: the newest post large with its picture, three more below, a button to all news; then the class roster window.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

$openmu_classic_news = openmu_classic_page_url( 'news' );
?>
<!-- wp:group {"tagName":"div","className":"cls-main","layout":{"type":"default"}} -->
<div class="wp-block-group cls-main">
<!-- wp:group {"className":"is-style-mu-window cls-news","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-mu-window cls-news">
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'News', 'openmu-classic' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:query {"queryId":11,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"sticky":""},"className":"cls-news__lead"} -->
<div class="wp-block-query cls-news__lead">
<!-- wp:post-template -->
<!-- wp:group {"className":"cls-post cls-post--lead","layout":{"type":"default"}} -->
<div class="wp-block-group cls-post cls-post--lead">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"is-style-framed"} /-->
<!-- wp:group {"className":"cls-post__body","layout":{"type":"default"}} -->
<div class="wp-block-group cls-post__body">
<!-- wp:group {"className":"cls-post__meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group cls-post__meta"><!-- wp:post-terms {"term":"category","className":"cls-tag"} /--><!-- wp:post-date /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt {"moreText":"<?php echo esc_attr__( 'Read more »', 'openmu-classic' ); ?>","excerptLength":40} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No news yet.', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
<!-- wp:query {"queryId":12,"query":{"perPage":3,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","inherit":false,"sticky":""},"className":"cls-news__more"} -->
<div class="wp-block-query cls-news__more">
<!-- wp:post-template -->
<!-- wp:group {"className":"cls-post","layout":{"type":"default"}} -->
<div class="wp-block-group cls-post">
<!-- wp:group {"className":"cls-post__meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group cls-post__meta"><!-- wp:post-terms {"term":"category","className":"cls-tag"} /--><!-- wp:post-date /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt {"excerptLength":24} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
<?php if ( '' !== $openmu_classic_news ) : ?>
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $openmu_classic_news ); ?>"><?php echo esc_html__( 'All news', 'openmu-classic' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
