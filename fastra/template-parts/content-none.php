<?php
/**
 * Nothing found template part.
 *
 * @package Fastra
 */
?>
<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Nothing found', 'fastra' ); ?></h1>
	</header>
	<div class="page-content">
		<?php if ( is_search() ) : ?>
			<p><?php esc_html_e( 'Sorry, nothing matched your search. Please try again with different keywords.', 'fastra' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'It seems we cannot find what you are looking for. Perhaps searching can help.', 'fastra' ); ?></p>
		<?php endif; ?>
		<?php get_search_form(); ?>
	</div>
</section>
