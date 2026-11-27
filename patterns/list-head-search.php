<?php
/**
 * Title: Search heading
 * Slug: openmu-classic/list-head-search
 * Inserter: no
 * Description: Window title of the search results and the search field.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:query-title {"type":"search","level":1,"className":"mu-window__title"} /-->
<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'openmu-classic' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search the news…', 'openmu-classic' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'openmu-classic' ); ?>"} /-->
