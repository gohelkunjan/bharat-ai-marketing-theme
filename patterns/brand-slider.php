<?php
/**
 * Title: Brand Logo Slider
 * Slug: bharat-ai-marketing/brand-logo-slider
 * Categories: bharat-ai-marketing
 * Block Types: core/group
 * Description: An infinite scrolling CSS marquee of client brand logos.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"3rem"}},"typography":{"fontWeight":"700"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:3rem;font-weight:700">Trusted by Innovative Teams <span class="bharat-gradient-text">Worldwide</span></h2>
	<!-- /wp:heading -->

	<!-- wp:html -->
	<style>
	.bharat-logo-slider {
		overflow: hidden;
		padding: 2rem 0;
		background: transparent;
		white-space: nowrap;
		position: relative;
	}
	.bharat-logo-slider::before,
	.bharat-logo-slider::after {
		content: '';
		position: absolute;
		top: 0;
		width: 150px;
		height: 100%;
		z-index: 2;
	}
	.bharat-logo-slider::before {
		left: 0;
		background: linear-gradient(to right, var(--wp--preset--color--base), transparent);
	}
	.bharat-logo-slider::after {
		right: 0;
		background: linear-gradient(to left, var(--wp--preset--color--base), transparent);
	}
	.bharat-logo-track {
		display: inline-flex;
		gap: 4rem;
		animation: bharat-scroll 30s linear infinite;
	}
	.bharat-logo-item {
		display: flex;
		align-items: center;
		gap: 0.75rem;
		opacity: 0.5;
		filter: grayscale(100%);
		transition: opacity 0.3s ease, filter 0.3s ease;
	}
	.bharat-logo-item:hover {
		opacity: 1;
		filter: grayscale(0%);
	}
	.bharat-logo-icon {
		width: 32px;
		height: 32px;
		color: var(--wp--preset--color--text, #F3F4F6);
	}
	.bharat-logo-text {
		font-size: 1.25rem;
		font-weight: 700;
		color: var(--wp--preset--color--text, #F3F4F6);
		letter-spacing: -0.02em;
	}
	@keyframes bharat-scroll {
		0% { transform: translateX(0); }
		100% { transform: translateX(-50%); }
	}
	@media (max-width: 768px) {
		.bharat-logo-slider::before,
		.bharat-logo-slider::after { width: 50px; }
		.bharat-logo-track { gap: 2rem; }
	}
	</style>

	<div class="bharat-logo-slider">
		<div class="bharat-logo-track">
			<!-- Logo Set 1 -->
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 22h20L12 2z"/></svg>
				<span class="bharat-logo-text">AcmeCorp</span>
			</div>
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/></svg>
				<span class="bharat-logo-text">Globex</span>
			</div>
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"/></svg>
				<span class="bharat-logo-text">Soylent</span>
			</div>
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
				<span class="bharat-logo-text">Initech</span>
			</div>
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
				<span class="bharat-logo-text">Massive</span>
			</div>
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
				<span class="bharat-logo-text">Stark</span>
			</div>

			<!-- Logo Set 2 (Duplicate for infinite scroll) -->
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 22h20L12 2z"/></svg>
				<span class="bharat-logo-text">AcmeCorp</span>
			</div>
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/></svg>
				<span class="bharat-logo-text">Globex</span>
			</div>
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"/></svg>
				<span class="bharat-logo-text">Soylent</span>
			</div>
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
				<span class="bharat-logo-text">Initech</span>
			</div>
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
				<span class="bharat-logo-text">Massive</span>
			</div>
			<div class="bharat-logo-item">
				<svg class="bharat-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
				<span class="bharat-logo-text">Stark</span>
			</div>
		</div>
	</div>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
