<?php
/**
 * Search results template.
 *
 * @package Fastra
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container layout-with-sidebar">
		<div class="content-area">
			<?php if ( have_posts() ) : ?>
				<header class="page-header">
					<h1 class="page-title">
						<?php
						printf(
							/* translators: %s: search query */
							esc_html__( 'Search Results for: %s', 'fastra' ),
							'<span>' . esc_html( get_search_query() ) . '</span>'
						);
						?>
					</h1>
				</header>

				<div class="posts-list">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content' );
					endwhile;
					?>
				</div>

				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</main>

<?php
get_footer();
