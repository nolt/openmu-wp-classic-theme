<?php
/**
 * Title: Post list
 * Slug: openmu-classic/post-list
 * Inserter: no
 * Description: The posts of the current list (news, archive, search) with picture, category, date and excerpt, then the page numbers.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:query {"queryId":21,"query":{"inherit":true},"className":"cls-list__query"} -->
<div class="wp-block-query cls-list__query">
<!-- wp:post-template -->
<!-- wp:group {"className":"cls-post cls-post--row","layout":{"type":"default"}} -->
<div class="wp-block-group cls-post cls-post--row">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"is-style-framed"} /-->
<!-- wp:group {"className":"cls-post__body","layout":{"type":"default"}} -->
<div class="wp-block-group cls-post__body">
<!-- wp:group {"className":"cls-post__meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group cls-post__meta"><!-- wp:post-terms {"term":"category","className":"cls-tag"} /--><!-- wp:post-date /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"level":2,"isLink":true} /-->
<!-- wp:post-excerpt {"moreText":"<?php echo esc_attr__( 'Read more »', 'openmu-classic' ); ?>","excerptLength":30} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Nothing found here.', 'openmu-classic' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
