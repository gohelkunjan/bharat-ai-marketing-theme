<?php
/**
 * Title: Stats Counter
 * Slug: bharat-ai-marketing/stats-counter
 * Categories: bharat-ai-marketing
 * Block Types: core/group
 * Description: 4-column stats bar with animated gradient numbers, SVG icons, and vertical dividers. CSS-only animation.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

	<!-- wp:html -->
	<style>
	.bharat-stats-section {
		position: relative;
		overflow: hidden;
	}
	.bharat-stats-section::before {
		content: '';
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		width: 70%;
		height: 120%;
		background: radial-gradient(ellipse at center, color-mix(in srgb, var(--wp--preset--color--secondary) 12%, transparent) 0%, transparent 60%);
		pointer-events: none;
	}
	.bharat-stats-container {
		display: grid;
		grid-template-columns: repeat(4, 1fr);
		max-width: 1200px;
		margin: 0 auto;
		background: rgba(255,255,255,0.02);
		border: 1px solid rgba(255,255,255,0.06);
		border-radius: 20px;
		backdrop-filter: blur(16px);
		-webkit-backdrop-filter: blur(16px);
		box-shadow: 0 8px 40px rgba(0,0,0,0.2);
		overflow: hidden;
		position: relative;
		z-index: 1;
	}
	.bharat-stat-item {
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		padding: 3rem 2rem;
		text-align: center;
		position: relative;
	}
	.bharat-stat-item:not(:last-child)::after {
		content: '';
		position: absolute;
		right: 0;
		top: 25%;
		height: 50%;
		width: 1px;
		background: rgba(255,255,255,0.1);
	}
	.bharat-stat-icon {
		width: 48px;
		height: 48px;
		background: color-mix(in srgb, var(--wp--preset--color--primary) 8%, transparent);
		border: 1px solid color-mix(in srgb, var(--wp--preset--color--primary) 15%, transparent);
		border-radius: 12px;
		display: flex;
		align-items: center;
		justify-content: center;
		color: var(--wp--preset--color--primary);
		margin: 0 auto 1.25rem;
		flex-shrink: 0;
	}
	.bharat-stat-icon:nth-child(1) { }
	.bharat-stat-number {
		font-size: clamp(2.5rem, 4vw, 3.5rem);
		font-weight: 800;
		line-height: 1;
		background: linear-gradient(135deg, var(--wp--preset--color--primary) 0%, var(--wp--preset--color--secondary) 100%);
		-webkit-background-clip: text;
		-webkit-text-fill-color: transparent;
		background-clip: text;
		margin-bottom: 0.5rem;
		letter-spacing: -0.03em;
		animation: bharat-count-in 1s cubic-bezier(0.16, 1, 0.3, 1) both;
	}
	@keyframes bharat-count-in {
		from { opacity: 0; transform: translateY(20px) scale(0.9); }
		to   { opacity: 1; transform: translateY(0) scale(1); }
	}
	.bharat-stat-item:nth-child(1) .bharat-stat-number { animation-delay: 0s; }
	.bharat-stat-item:nth-child(2) .bharat-stat-number { animation-delay: 0.1s; }
	.bharat-stat-item:nth-child(3) .bharat-stat-number { animation-delay: 0.2s; }
	.bharat-stat-item:nth-child(4) .bharat-stat-number { animation-delay: 0.3s; }
	.bharat-stat-label {
		font-size: 0.875rem;
		color: var(--wp--preset--color--text-muted);
		font-weight: 500;
		letter-spacing: 0.5px;
		text-transform: uppercase;
		margin: 0;
	}
	@media (max-width: 1024px) {
		.bharat-stats-container { grid-template-columns: repeat(2, 1fr); }
		.bharat-stat-item { padding: 2rem 1.5rem; }
		.bharat-stat-item:nth-child(2)::after,
		.bharat-stat-item:nth-child(4)::after { display: none; }
		.bharat-stat-item:nth-child(1),
		.bharat-stat-item:nth-child(2) {
			border-bottom: 1px solid rgba(255,255,255,0.08);
		}
	}
	@media (max-width: 600px) {
		.bharat-stats-container { grid-template-columns: 1fr; }
		.bharat-stat-item::after { display: none !important; }
		.bharat-stat-item {
			padding: 1.5rem 1rem;
			border-bottom: 1px solid rgba(255,255,255,0.06);
		}
		.bharat-stat-item:last-child { border-bottom: none; }
	}
	</style>

	<section class="bharat-stats-section">
		<div class="bharat-stats-container">

			<div class="bharat-stat-item">
				<div class="bharat-stat-icon" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
				</div>
				<div class="bharat-stat-number">10,000+</div>
				<p class="bharat-stat-label">Clients Served</p>
			</div>

			<div class="bharat-stat-item">
				<div class="bharat-stat-icon" aria-hidden="true" style="background:color-mix(in srgb, var(--wp--preset--color--secondary) 8%, transparent);border-color:color-mix(in srgb, var(--wp--preset--color--secondary) 15%, transparent);color:var(--wp--preset--color--secondary);">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
				</div>
				<div class="bharat-stat-number">3.8×</div>
				<p class="bharat-stat-label">Average ROI</p>
			</div>

			<div class="bharat-stat-item">
				<div class="bharat-stat-icon" aria-hidden="true" style="background:color-mix(in srgb, var(--wp--preset--color--primary) 8%, transparent);border-color:color-mix(in srgb, var(--wp--preset--color--primary) 15%, transparent);color:var(--wp--preset--color--primary);">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
				</div>
				<div class="bharat-stat-number">99.9%</div>
				<p class="bharat-stat-label">Uptime SLA</p>
			</div>

			<div class="bharat-stat-item">
				<div class="bharat-stat-icon" aria-hidden="true" style="background:color-mix(in srgb, var(--wp--preset--color--secondary) 8%, transparent);border-color:color-mix(in srgb, var(--wp--preset--color--secondary) 15%, transparent);color:var(--wp--preset--color--secondary);">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
				</div>
				<div class="bharat-stat-number">2.4B+</div>
				<p class="bharat-stat-label">API Requests / Month</p>
			</div>

		</div>
	</section>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
