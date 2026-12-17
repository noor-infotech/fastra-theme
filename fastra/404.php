<?php
/**
 * 404 template.
 *
 * @package Fastra
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container">
		<section class="error-404 not-found">
			<header class="page-header">
				<p class="error-code" aria-hidden="true">404</p>
				<h1 class="page-title"><?php esc_html_e( 'Page not found', 'fastra' ); ?></h1>
			</header>
			<div class="page-content">
				<p><?php esc_html_e( 'The page you are looking for may have been moved or no longer exists. Try searching, or go back to the homepage.', 'fastra' ); ?></p>
				<?php get_search_form(); ?>
				<p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to homepage', 'fastra' ); ?></a></p>
			</div>
		</section>
	</div>
</main>

<?php
get_footer();
