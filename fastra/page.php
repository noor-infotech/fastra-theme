<?php
/**
 * Page template.
 *
 * @package Fastra
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container layout-with-sidebar">
		<div class="content-area">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="entry-header">
						<h1 class="entry-title"><?php the_title(); ?></h1>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="post-thumbnail"><?php the_post_thumbnail( 'large' ); ?></figure>
					<?php endif; ?>

					<div class="entry-content">
						<?php
						the_content();
						wp_link_pages( array(
							'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'fastra' ),
							'after'  => '</nav>',
						) );
						?>
					</div>
				</article>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</main>

<?php
get_footer();
