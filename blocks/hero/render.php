<?php
/**
 * Hero: the game's login screen art (Season 5 knights and wizard, or the red knight of the older login screen) with
 * the MU logo, the site title and tagline. "full" on the front page with the two buttons to the
 * Download and Account pages; "slim" is a short banner over inner pages with the page heading
 * left to the template.
 *
 * @package OpenMU_Classic
 *
 * @var array $attributes Block attributes (art, size).
 */

defined( 'ABSPATH' ) || exit;

$openmu_classic_art  = 'knight' === ( $attributes['art'] ?? '' ) ? 'knight' : 's5';
$openmu_classic_slim = 'slim' === ( $attributes['size'] ?? '' );
$openmu_classic_ui   = get_template_directory_uri() . '/assets/ui/';

$openmu_classic_buttons = array();
if ( ! $openmu_classic_slim ) {
	foreach (
		array(
			'download' => __( 'Download the game', 'openmu-classic' ),
			// A logged-in player (OpenMU WP Connect session) has an account already.
			'account'  => function_exists( 'openmu_wp_connect_account_current' ) && openmu_wp_connect_account_current()
				? __( 'My account', 'openmu-classic' )
				: __( 'Create an account', 'openmu-classic' ),
		) as $openmu_classic_slug => $openmu_classic_label
	) {
		$openmu_classic_url = openmu_classic_page_url( $openmu_classic_slug );
		if ( '' !== $openmu_classic_url ) {
			$openmu_classic_buttons[] = array( $openmu_classic_url, $openmu_classic_label );
		}
	}
}

$openmu_classic_classes = 'cls-hero cls-hero--' . $openmu_classic_art . ( $openmu_classic_slim ? ' cls-hero--slim' : '' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $openmu_classic_classes ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core helper escapes. ?>>
	<div class="cls-hero__in">
		<?php if ( $openmu_classic_slim ) : ?>
			<a class="cls-hero__home" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img class="cls-hero__logo" src="<?php echo esc_url( $openmu_classic_ui . 'mu-logo.webp' ); ?>" width="106" height="49" alt="">
				<span class="cls-hero__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
			</a>
		<?php else : ?>
			<img class="cls-hero__title" src="<?php echo esc_url( $openmu_classic_ui . 'mu-title.webp' ); ?>" width="216" height="138" alt="<?php echo esc_attr__( 'MU Online', 'openmu-classic' ); ?>">
			<p class="cls-hero__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<p class="cls-hero__tagline"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
			<?php endif; ?>
			<?php if ( $openmu_classic_buttons ) : ?>
				<div class="cls-hero__buttons">
					<?php foreach ( $openmu_classic_buttons as $openmu_classic_button ) : ?>
						<a class="cls-btn cls-btn--big" href="<?php echo esc_url( $openmu_classic_button[0] ); ?>"><?php echo esc_html( $openmu_classic_button[1] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>
