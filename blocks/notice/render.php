<?php
/**
 * Notice line: the titles of the latest published news as the game's yellow "[Notice]" messages.
 *
 * All titles are in the markup as a list (readable without JavaScript and by screen readers);
 * assets/js/classic.js shows them one at a time. Posts behind a password are left out, so their
 * titles are not advertised on every page. Without news the site tagline is the only notice; with
 * neither the block prints nothing.
 *
 * @package OpenMU_Classic
 *
 * @var array $attributes Block attributes (count).
 */

defined( 'ABSPATH' ) || exit;

$openmu_classic_count = min( 8, max( 1, (int) ( $attributes['count'] ?? 4 ) ) );
$openmu_classic_posts = get_posts(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'has_password'        => false,
		'numberposts'         => $openmu_classic_count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

$openmu_classic_items = array();
foreach ( $openmu_classic_posts as $openmu_classic_post ) {
	$openmu_classic_title = get_the_title( $openmu_classic_post );
	if ( '' !== trim( wp_strip_all_tags( $openmu_classic_title ) ) ) {
		$openmu_classic_items[] = array( get_permalink( $openmu_classic_post ), $openmu_classic_title );
	}
}
if ( ! $openmu_classic_items && get_bloginfo( 'description' ) ) {
	$openmu_classic_items[] = array( '', get_bloginfo( 'description' ) );
}
if ( ! $openmu_classic_items ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'cls-notice' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core helper escapes. ?>>
	<span class="cls-notice__tag"><?php echo esc_html_x( '[Notice]', 'system message prefix as in the game', 'openmu-classic' ); ?></span>
	<ul class="cls-notice__list" aria-label="<?php echo esc_attr__( 'Latest news', 'openmu-classic' ); ?>">
		<?php foreach ( $openmu_classic_items as $openmu_classic_i => $openmu_classic_item ) : ?>
			<li class="cls-notice__item<?php echo 0 === $openmu_classic_i ? ' is-current' : ''; ?>">
				<?php if ( $openmu_classic_item[0] ) : ?>
					<a href="<?php echo esc_url( $openmu_classic_item[0] ); ?>"><?php echo esc_html( wp_strip_all_tags( $openmu_classic_item[1] ) ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $openmu_classic_item[1] ); ?>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
