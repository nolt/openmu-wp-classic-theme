<?php
/**
 * Class roster: the seven starting classes with their renders (openmu-client/classes/ of the theme).
 * A class without a picture keeps its place with the name only.
 *
 * @package OpenMU_Classic
 */

defined( 'ABSPATH' ) || exit;

$openmu_classic_dir = get_template_directory() . '/openmu-client/classes/';
$openmu_classic_url = get_template_directory_uri() . '/openmu-client/classes/';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'cls-roster' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core helper escapes. ?>>
	<ul class="cls-roster__list">
		<?php foreach ( openmu_classic_classes() as $openmu_classic_slug => $openmu_classic_class ) : ?>
			<li class="cls-roster__class">
				<?php
				// Renders differ in size; the real size keeps the layout stable while they load.
				$openmu_classic_size = is_readable( $openmu_classic_dir . $openmu_classic_slug . '.webp' ) ? wp_getimagesize( $openmu_classic_dir . $openmu_classic_slug . '.webp' ) : false;
				if ( $openmu_classic_size ) :
					?>
					<img src="<?php echo esc_url( $openmu_classic_url . $openmu_classic_slug . '.webp' ); ?>" width="<?php echo esc_attr( (string) $openmu_classic_size[0] ); ?>" height="<?php echo esc_attr( (string) $openmu_classic_size[1] ); ?>" loading="lazy" decoding="async" alt="">
				<?php endif; ?>
				<b><?php echo esc_html( $openmu_classic_class[0] ); ?></b>
				<small><?php echo esc_html( $openmu_classic_class[1] ); ?></small>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
