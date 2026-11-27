<?php
/**
 * Account window: what the sidebar offers depends on the player's session.
 *
 * Visitor:          a short line, "Log in" and "Register" (Register only when the account block
 *                   on the account page allows registration).
 * Logged-in player: the login name, the characters (each opens its view on the account page),
 *                   "My account" and a "Log out" form.
 *
 * Players are not WordPress users: the session belongs to the OpenMU WP Connect plugin
 * (openmu_wp_connect_account_current()). The plugin also keeps pages out of page caches while its
 * session cookie is present, so one player's window is never shown to someone else. The logout
 * form is the plugin's own (action + nonce from openmu_wp_connect_account_form_fields()); it is
 * posted to the account page, which the plugin answers with a redirect.
 *
 * Rendered fresh on every request; nothing here is stored in the template.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

$openmu_classic_account_url = openmu_classic_page_url( 'account' );
if ( '' === $openmu_classic_account_url ) {
	return;
}

$openmu_classic_player     = function_exists( 'openmu_wp_connect_account_current' ) ? openmu_wp_connect_account_current() : null;
$openmu_classic_can_logout = $openmu_classic_player && function_exists( 'openmu_wp_connect_account_form_fields' );

// Player data must never end up in a page cache. The plugin already marks such requests on
// template_redirect; asking again here keeps the window safe even if that hook ever changes.
if ( $openmu_classic_player && function_exists( 'openmu_wp_connect_account_send_no_cache' ) ) {
	openmu_wp_connect_account_send_no_cache();
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'wp-block-group is-style-mu-window cls-account' . ( $openmu_classic_player ? ' is-logged-in' : '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core helper escapes. ?>>
	<h2 class="wp-block-heading mu-window__title"><?php echo esc_html__( 'Account', 'openmu-classic' ); ?></h2>
	<?php if ( $openmu_classic_player ) : ?>
		<p class="cls-account__who">
			<?php
			printf(
				/* translators: %s: login name of the player. */
				esc_html__( 'Logged in as %s', 'openmu-classic' ),
				'<strong>' . esc_html( (string) $openmu_classic_player['loginName'] ) . '</strong>'
			);
			?>
		</p>
		<?php if ( ! empty( $openmu_classic_player['characters'] ) ) : ?>
			<ul class="cls-account__chars">
				<?php foreach ( array_slice( (array) $openmu_classic_player['characters'], 0, 5 ) as $openmu_classic_char ) : ?>
					<?php
					// The plugin's own helper builds on the current address; the sidebar needs the account page.
					$openmu_classic_char_url = defined( 'OPENMU_WP_CONNECT_ACCOUNT_CHARACTER_ARG' )
						? add_query_arg( OPENMU_WP_CONNECT_ACCOUNT_CHARACTER_ARG, rawurlencode( (string) $openmu_classic_char['name'] ), $openmu_classic_account_url )
						: $openmu_classic_account_url;
					?>
					<li>
						<a href="<?php echo esc_url( $openmu_classic_char_url ); ?>"><?php echo esc_html( (string) $openmu_classic_char['name'] ); ?></a>
						<span>
							<?php
							echo esc_html(
								sprintf(
									/* translators: 1: character class, 2: character level. */
									__( '%1$s, level %2$s', 'openmu-classic' ),
									(string) $openmu_classic_char['className'],
									number_format_i18n( (int) $openmu_classic_char['level'] )
								)
							);
							?>
						</span>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="has-small-font-size"><?php echo esc_html__( 'No characters yet: create one in the game.', 'openmu-classic' ); ?></p>
		<?php endif; ?>
		<div class="wp-block-buttons cls-account__actions">
			<div class="wp-block-button is-style-gold"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $openmu_classic_account_url ); ?>"><?php echo esc_html__( 'My account', 'openmu-classic' ); ?></a></div>
			<?php if ( $openmu_classic_can_logout ) : ?>
				<form class="cls-account__logout" method="post" action="<?php echo esc_url( $openmu_classic_account_url ); ?>">
					<?php openmu_wp_connect_account_form_fields( 'logout' ); ?>
					<button type="submit" class="wp-element-button"><?php echo esc_html__( 'Log out', 'openmu-classic' ); ?></button>
				</form>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<p class="has-small-font-size"><?php echo esc_html__( 'One account for the game and this site: log in to see your characters or change your password.', 'openmu-classic' ); ?></p>
		<div class="wp-block-buttons cls-account__actions">
			<div class="wp-block-button is-style-gold"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $openmu_classic_account_url ); ?>"><?php echo esc_html__( 'Log in', 'openmu-classic' ); ?></a></div>
			<?php if ( openmu_classic_registration_open() ) : ?>
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $openmu_classic_account_url . '#openmu-register-name' ); ?>"><?php echo esc_html__( 'Register', 'openmu-classic' ); ?></a></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
