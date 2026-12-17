<?php
/**
 * Footer template.
 *
 * @package Fastra
 */
?>
<footer id="colophon" class="site-footer">
	<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
		<div class="container footer-widgets">
			<?php dynamic_sidebar( 'footer-1' ); ?>
		</div>
	<?php endif; ?>

	<div class="container footer-inner">
		<?php
		$fastra_socials = array(
			'x'         => __( 'X', 'fastra' ),
			'github'    => __( 'GitHub', 'fastra' ),
			'instagram' => __( 'Instagram', 'fastra' ),
			'linkedin'  => __( 'LinkedIn', 'fastra' ),
		);
		$fastra_links = array();
		foreach ( $fastra_socials as $fastra_key => $fastra_label ) {
			$fastra_url = get_theme_mod( 'fastra_social_' . $fastra_key, '' );
			if ( $fastra_url ) {
				$fastra_links[] = sprintf(
					'<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
					esc_url( $fastra_url ),
					esc_html( $fastra_label )
				);
			}
		}
		if ( $fastra_links ) {
			echo '<nav class="social-links" aria-label="' . esc_attr__( 'Social links', 'fastra' ) . '">' . implode( '', $fastra_links ) . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		}

		if ( has_nav_menu( 'footer' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'menu_id'        => 'footer-menu',
				'container'      => 'nav',
				'container_class' => 'footer-navigation',
				'depth'          => 1,
			) );
		}

		$fastra_footer_text = get_theme_mod( 'fastra_footer_text', '' );
		?>
		<p class="site-info">
			<?php
			if ( $fastra_footer_text ) {
				echo esc_html( $fastra_footer_text );
			} else {
				printf(
					/* translators: 1: year, 2: site name */
					esc_html__( '&copy; %1$s %2$s. All rights reserved.', 'fastra' ),
					esc_html( date_i18n( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
			}
			?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
