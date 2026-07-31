<?php
/**
 * Title: Entradas destacadas (rejilla)
 * Slug: titanparts/featured-posts
 * Categories: titanparts, posts, query
 * Keywords: posts, entradas, rejilla, blog, grid
 * Block Types: core/query
 * Viewport Width: 1400
 *
 * @package TitanParts
 */

declare(strict_types=1);

defined('ABSPATH') || exit;
?>
<!-- wp:query {"queryId":10,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"displayLayout":{"type":"flex","columns":3},"align":"wide"} -->
<div class="wp-block-query alignwide">
	<!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|m"}}} -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"},"border":{"radius":"12px","color":"var:preset|color|border","width":"1px"}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:12px">
			<!-- wp:post-featured-image {"isLink":true,"height":"200px","style":{"border":{"radius":{"topLeft":"12px","topRight":"12px"}}}} /-->
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|s","right":"var:preset|spacing|s","bottom":"var:preset|spacing|s","left":"var:preset|spacing|s"},"blockGap":"var:preset|spacing|xs"}}} -->
			<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--s);padding-right:var(--wp--preset--spacing--s);padding-bottom:var(--wp--preset--spacing--s);padding-left:var(--wp--preset--spacing--s)">
				<!-- wp:post-terms {"term":"category","fontSize":"small"} /-->
				<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /-->
				<!-- wp:post-excerpt {"moreText":"Leer más","excerptLength":18} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph {"align":"center"} -->
		<p class="has-text-align-center"><?php esc_html_e('Aún no hay entradas para mostrar.', 'titanparts'); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
