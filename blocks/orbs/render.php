<?php
/**
 * Server orbs: players in game (red, out of the "capacity" attribute) and server online (blue).
 *
 * The fill level is a CSS custom property set here, so the orbs are right without JavaScript;
 * classic.js only animates the fill from empty on first view. Without the OpenMU WP Connect plugin
 * (or while its API cannot be reached) the block prints nothing for visitors and a short hint for
 * people who can edit the site.
 *
 * @package OpenMU_Classic
 *
 * @var array $attributes Block attributes (capacity).
 */

defined( 'ABSPATH' ) || exit;

$openmu_classic_status = openmu_classic_server_status();
if ( null === $openmu_classic_status ) {
	if ( current_user_can( 'edit_theme_options' ) ) {
		echo '<p class="cls-hint">' . esc_html__( 'The server orbs show live data from the OpenMU WP Connect plugin. Install and connect it to see them.', 'openmu-classic' ) . '</p>';
	}
	return;
}

$openmu_classic_capacity = max( 1, (int) ( $attributes['capacity'] ?? 500 ) );
$openmu_classic_players  = $openmu_classic_status['online'] ? $openmu_classic_status['players'] : 0;
$openmu_classic_red      = (int) min( 100, round( $openmu_classic_players * 100 / $openmu_classic_capacity ) );
$openmu_classic_blue     = $openmu_classic_status['online'] ? 100 : 0;

$openmu_classic_orbs = array(
	array(
		'red',
		$openmu_classic_red,
		number_format_i18n( $openmu_classic_players ),
		/* translators: label under the number of players in game. */
		_n( 'player online', 'players online', $openmu_classic_players, 'openmu-classic' ),
	),
	array(
		'blue',
		$openmu_classic_blue,
		$openmu_classic_status['online'] ? __( 'Online', 'openmu-classic' ) : __( 'Offline', 'openmu-classic' ),
		__( 'server', 'openmu-classic' ),
	),
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'cls-orbs ' . ( $openmu_classic_status['online'] ? 'is-online' : 'is-offline' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core helper escapes. ?>>
	<?php foreach ( $openmu_classic_orbs as $openmu_classic_orb ) : ?>
		<figure class="cls-orb cls-orb--<?php echo esc_attr( $openmu_classic_orb[0] ); ?>" style="--cls-fill:<?php echo esc_attr( (string) $openmu_classic_orb[1] ); ?>">
			<div class="cls-orb__ball" aria-hidden="true"><div class="cls-orb__liquid"></div></div>
			<figcaption><b><?php echo esc_html( $openmu_classic_orb[2] ); ?></b> <?php echo esc_html( $openmu_classic_orb[3] ); ?></figcaption>
		</figure>
	<?php endforeach; ?>
</div>
