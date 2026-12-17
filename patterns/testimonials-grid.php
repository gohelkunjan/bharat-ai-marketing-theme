<?php
/**
 * Title: Testimonials Grid
 * Slug: bharat-ai-marketing/testimonials-grid
 * Categories: bharat-ai-marketing
 * Block Types: core/group
 * Description: Social proof section with 6 glassmorphic testimonial cards, star ratings, avatars, and responsive 3-column grid.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"0.75rem"}},"typography":{"fontWeight":"700"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:0.75rem;font-weight:700">What Our <span class="bharat-gradient-text">Clients Say</span></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"text-muted","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|lg"}}}} -->
	<p class="has-text-align-center has-text-muted-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--lg)">Thousands of teams trust Bharat AI to power their growth. Here's what they say.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<style>
	.bharat-testimonials-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 2rem;
		max-width: 1440px;
		margin: 0 auto;
		padding: 0 1.5rem;
	}
	.bharat-testimonial-card {
		background: rgba(255,255,255,0.02);
		border: 1px solid rgba(255,255,255,0.06);
		border-radius: 16px;
		padding: 2rem;
		backdrop-filter: blur(16px);
		-webkit-backdrop-filter: blur(16px);
		box-shadow: 0 4px 30px rgba(0,0,0,0.15);
		transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
		display: flex;
		flex-direction: column;
	}
	.bharat-testimonial-card:hover {
		transform: translateY(-6px);
		border-color: color-mix(in srgb, var(--wp--preset--color--primary) 25%, transparent);
		box-shadow: 0 20px 40px rgba(0,0,0,0.4), 0 0 30px color-mix(in srgb, var(--wp--preset--color--primary) 8%, transparent);
	}
	.bharat-tc-stars {
		color: #F59E0B;
		font-size: 1.125rem;
		letter-spacing: 2px;
		margin-bottom: 1rem;
	}
	.bharat-tc-quote {
		font-style: italic;
		font-size: 1rem;
		line-height: 1.7;
		color: color-mix(in srgb, var(--wp--preset--color--text) 85%, transparent);
		margin: 0 0 1.5rem;
		flex: 1;
	}
	.bharat-tc-quote::before { content: '\201C'; }
	.bharat-tc-quote::after  { content: '\201D'; }
	.bharat-tc-author {
		display: flex;
		align-items: center;
		gap: 0.75rem;
		border-top: 1px solid rgba(255,255,255,0.05);
		padding-top: 1.25rem;
	}
	.bharat-tc-avatar {
		width: 42px;
		height: 42px;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		font-weight: 700;
		font-size: 0.875rem;
		color: #050B14;
		background: var(--wp--preset--color--primary);
		flex-shrink: 0;
	}
	.bharat-tc-name {
		font-weight: 600;
		font-size: 0.9375rem;
		color: var(--wp--preset--color--text, #F3F4F6);
		margin: 0;
		line-height: 1.3;
	}
	.bharat-tc-role {
		font-size: 0.8125rem;
		color: var(--wp--preset--color--text-muted);
		margin: 2px 0 0;
	}
	@media (max-width: 1024px) {
		.bharat-testimonials-grid { grid-template-columns: repeat(2, 1fr); }
	}
	@media (max-width: 600px) {
		.bharat-testimonials-grid { grid-template-columns: 1fr; }
	}
	</style>

	<section class="bharat-testimonials-grid" aria-label="Customer testimonials">

		<!-- Card 1 -->
		<article class="bharat-testimonial-card">
			<div class="bharat-tc-stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
			<p class="bharat-tc-quote">Bharat AI completely revolutionized how we approach our marketing funnels. The predictive modeling saved us countless hours and doubled our conversion rates.</p>
			<div class="bharat-tc-author">
				<div class="bharat-tc-avatar" style="background:linear-gradient(135deg,var(--wp--preset--color--primary),var(--wp--preset--color--secondary));" aria-hidden="true">SJ</div>
				<div>
					<p class="bharat-tc-name">Sarah Jenkins</p>
					<p class="bharat-tc-role">CMO at TechFlow</p>
				</div>
			</div>
		</article>

		<!-- Card 2 -->
		<article class="bharat-testimonial-card">
			<div class="bharat-tc-stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
			<p class="bharat-tc-quote">The cleanest, most intuitive AI interface we've ever used. Integration took under a day, and the ROI was immediate. Truly game-changing for our team.</p>
			<div class="bharat-tc-author">
				<div class="bharat-tc-avatar" style="background:linear-gradient(135deg,var(--wp--preset--color--secondary),var(--wp--preset--color--success, #10B981));" aria-hidden="true">MD</div>
				<div>
					<p class="bharat-tc-name">Marcus Doe</p>
					<p class="bharat-tc-role">Founder of Nexus SaaS</p>
				</div>
			</div>
		</article>

		<!-- Card 3 -->
		<article class="bharat-testimonial-card">
			<div class="bharat-tc-stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
			<p class="bharat-tc-quote">We reduced our customer acquisition cost by 40% in just three months. The AI-powered insights are incredibly accurate and actionable.</p>
			<div class="bharat-tc-author">
				<div class="bharat-tc-avatar" style="background:linear-gradient(135deg,var(--wp--preset--color--success, #10B981),var(--wp--preset--color--primary));" aria-hidden="true">AK</div>
				<div>
					<p class="bharat-tc-name">Amara Kofi</p>
					<p class="bharat-tc-role">VP Marketing, DataVerse</p>
				</div>
			</div>
		</article>

		<!-- Card 4 -->
		<article class="bharat-testimonial-card">
			<div class="bharat-tc-stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
			<p class="bharat-tc-quote">Onboarding was seamless. Within 48 hours, we had live dashboards pulling real-time data from every major channel. The support team is phenomenal.</p>
			<div class="bharat-tc-author">
				<div class="bharat-tc-avatar" style="background:linear-gradient(135deg,var(--wp--preset--color--primary),var(--wp--preset--color--secondary));" aria-hidden="true">RL</div>
				<div>
					<p class="bharat-tc-name">Riya Lal</p>
					<p class="bharat-tc-role">Growth Lead, Sparkly</p>
				</div>
			</div>
		</article>

		<!-- Card 5 -->
		<article class="bharat-testimonial-card">
			<div class="bharat-tc-stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
			<p class="bharat-tc-quote">Our email open rates jumped from 18% to 41% after implementing Bharat AI's personalization engine. The segmentation capabilities are unmatched in the market.</p>
			<div class="bharat-tc-author">
				<div class="bharat-tc-avatar" style="background:linear-gradient(135deg,var(--wp--preset--color--primary),var(--wp--preset--color--success, #10B981));" aria-hidden="true">TM</div>
				<div>
					<p class="bharat-tc-name">Tomás Mendes</p>
					<p class="bharat-tc-role">CTO, MarketWave</p>
				</div>
			</div>
		</article>

		<!-- Card 6 -->
		<article class="bharat-testimonial-card">
			<div class="bharat-tc-stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
			<p class="bharat-tc-quote">We replaced 3 separate tools with Bharat AI and cut our MarTech spend by 60%. The unified platform saves our team 15+ hours per week.</p>
			<div class="bharat-tc-author">
				<div class="bharat-tc-avatar" style="background:linear-gradient(135deg,var(--wp--preset--color--secondary),var(--wp--preset--color--primary));" aria-hidden="true">PS</div>
				<div>
					<p class="bharat-tc-name">Priya Sharma</p>
					<p class="bharat-tc-role">Operations Director, Scalify</p>
				</div>
			</div>
		</article>

	</section>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
