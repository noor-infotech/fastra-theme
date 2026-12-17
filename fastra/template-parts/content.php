<?php
/**
 * Post card in listings.
 *
 * @package Fastra
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( 'medium_large' ); ?>
		</a>
	<?php endif; ?>
	<div class="post-card-body">
		<header class="entry-header">
			<h2 class="entry-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
			<div class="entry-meta"><?php fastra_posted_meta(); ?></div>
		</header>
		<div class="entry-summary">
			<?php the_excerpt(); ?>
		</div>
		<a class="read-more" href="<?php the_permalink(); ?>">
			<?php
			printf(
				/* translators: %s: post title */
				esc_html__( 'Read more: %s', 'fastra' ),
				esc_html( get_the_title() )
			);
			?>
			<span aria-hidden="true">&rarr;</span>
		</a>
	</div>
</article>
