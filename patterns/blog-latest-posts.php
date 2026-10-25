<?php
/**
 * Title: Blog Latest Posts
 * Slug: bharat-ai-marketing/blog-latest-posts
 * Categories: bharat-ai-marketing
 * Block Types: core/group
 * Description: Dynamic 3-column blog post grid using core/query block. Glassmorphic cards, category badges, featured images, and View All CTA.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"0.75rem"}},"typography":{"fontWeight":"700"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:0.75rem;font-weight:700">Latest <span class="bharat-gradient-text">Insights</span></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"text-muted","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|lg"}}}} -->
	<p class="has-text-align-center has-text-muted-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--lg)">Stay ahead with actionable AI marketing strategies from our team.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<style>
	.bharat-blog-grid .wp-block-post-template {
		display: grid !important;
		grid-template-columns: repeat(3, 1fr) !important;
		gap: 1.5rem !important;
		list-style: none !important;
		padding: 0 !important;
		margin: 0 !important;
	}
	.bharat-blog-grid .wp-block-post {
		background: rgba(255,255,255,0.02) !important;
		border: 1px solid rgba(255,255,255,0.06) !important;
		border-radius: 16px !important;
		overflow: hidden !important;
		display: flex !important;
		flex-direction: column !important;
		margin: 0 !important;
		transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.3s ease !important;
	}
	.bharat-blog-grid .wp-block-post:hover {
		transform: translateY(-8px) !important;
		border-color: color-mix(in srgb, var(--wp--preset--color--primary) 25%, transparent) !important;
		box-shadow: 0 20px 40px rgba(0,0,0,0.4), 0 0 25px color-mix(in srgb, var(--wp--preset--color--primary) 6%, transparent) !important;
	}
	/* Featured image wrapper */
	.bharat-blog-grid .wp-block-post-featured-image {
		aspect-ratio: 16 / 9;
		overflow: hidden;
		position: relative;
		flex-shrink: 0;
		margin: 0 !important;
	}
	.bharat-blog-grid .wp-block-post-featured-image:empty {
		display: none !important;
	}
	.bharat-blog-grid .wp-block-post-featured-image img {
		width: 100% !important;
		height: 100% !important;
		object-fit: cover !important;
		transition: transform 0.5s ease !important;
	}
	.bharat-blog-grid .wp-block-post:hover .wp-block-post-featured-image img {
		transform: scale(1.06) !important;
	}
	/* Card content - force tight flex spacing and height expansion */
	.bharat-blog-grid .wp-block-post > .wp-block-group {
		gap: 0.5rem !important;
		flex: 1 !important;
		display: flex !important;
		flex-direction: column !important;
	}
	/* Category badge */
	.bharat-blog-grid .wp-block-post-terms {
		margin: 0 !important;
	}
	.bharat-blog-grid .wp-block-post-terms a {
		display: inline-block;
		background: linear-gradient(135deg, color-mix(in srgb, var(--wp--preset--color--secondary) 25%, transparent), color-mix(in srgb, var(--wp--preset--color--primary) 15%, transparent));
		border: 1px solid color-mix(in srgb, var(--wp--preset--color--secondary) 35%, transparent);
		color: var(--wp--preset--color--secondary, #8B5CF6);
		font-size: 0.75rem;
		font-weight: 600;
		letter-spacing: 0.5px;
		text-transform: uppercase;
		padding: 4px 12px;
		border-radius: 9999px;
		text-decoration: none;
		transition: all 0.2s ease;
	}
	.bharat-blog-grid .wp-block-post-terms a:hover {
		background: linear-gradient(135deg, color-mix(in srgb, var(--wp--preset--color--secondary) 40%, transparent), color-mix(in srgb, var(--wp--preset--color--primary) 25%, transparent));
		color: #fff;
	}
	/* Card content */
	.bharat-blog-inner {
		padding: 1.5rem;
		display: flex;
		flex-direction: column;
		flex: 1;
	}
	/* Post title */
	.bharat-blog-grid .wp-block-post-title {
		margin: 0 !important;
	}
	.bharat-blog-grid .wp-block-post-title a {
		color: var(--wp--preset--color--text, #F3F4F6) !important;
		text-decoration: none !important;
		font-size: 1.125rem !important;
		font-weight: 700 !important;
		line-height: 1.4 !important;
		transition: color 0.25s ease !important;
	}
	.bharat-blog-grid .wp-block-post-title a:hover {
		color: var(--wp--preset--color--primary) !important;
	}
	/* Excerpt */
	.bharat-blog-grid .wp-block-post-excerpt {
		color: var(--wp--preset--color--text-muted) !important;
		font-size: 0.9rem !important;
		line-height: 1.65 !important;
		flex: 1;
		margin: 0 !important;
	}
	.bharat-blog-grid .wp-block-post-excerpt p {
		display: -webkit-box;
		-webkit-line-clamp: 3;
		-webkit-box-orient: vertical;
		overflow: hidden;
		margin: 0;
	}
	/* Date meta */
	.bharat-blog-grid .wp-block-post-date {
		margin-top: auto !important; /* Pushes the date container to the bottom */
		padding-top: 0.75rem !important;
		border-top: 1px solid rgba(255,255,255,0.05) !important;
	}
	.bharat-blog-grid .wp-block-post-date time {
		color: var(--wp--preset--color--text-muted, #9CA3AF) !important;
		font-size: 0.8125rem !important;
	}
	/* No posts fallback */
	.bharat-blog-grid .wp-block-query-no-results p {
		text-align: center;
		color: var(--wp--preset--color--text-muted);
		font-style: italic;
		padding: 3rem;
	}
	/* CTA */
	.bharat-blog-cta {
		text-align: center;
		margin-top: 3rem;
	}
	@media (max-width: 1024px) {
		.bharat-blog-grid .wp-block-post-template {
			grid-template-columns: repeat(2, 1fr) !important;
		}
	}
	@media (max-width: 600px) {
		.bharat-blog-grid .wp-block-post-template {
			grid-template-columns: 1fr !important;
		}
	}
	</style>
	<!-- /wp:html -->

	<!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"bharat-blog-grid","align":"wide"} -->
	<div class="wp-block-query alignwide bharat-blog-grid">

		<!-- wp:post-template -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"1.25rem","right":"1.5rem","bottom":"1.5rem","left":"1.5rem"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
			<div class="wp-block-group" style="padding-top:1.25rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
				<!-- wp:post-terms {"term":"category","style":{"spacing":{"margin":{"bottom":"0.5rem"}}}} /-->
				<!-- wp:post-title {"isLink":true,"style":{"spacing":{"margin":{"bottom":"0.75rem"}}}} /-->
				<!-- wp:post-excerpt {"moreText":"","excerptLength":25} /-->
				<!-- wp:post-date {"format":"F j, Y","style":{"spacing":{"margin":{"top":"1rem"}},"typography":{"fontSize":"0.8125rem"}}} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"textColor":"text-muted","align":"center"} -->
			<p class="has-text-align-center has-text-muted-color has-text-color" style="font-style:italic">No posts yet — check back soon!</p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->

	</div>
	<!-- /wp:query -->

	<!-- wp:html -->
	<div class="bharat-blog-cta">
	<!-- /wp:html -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-outline","style":{"border":{"radius":"8px"}}} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/blog" style="border-radius:8px">View All Posts →</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:html -->
	</div>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
