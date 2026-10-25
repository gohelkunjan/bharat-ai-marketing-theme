<?php
/**
 * Title: FAQ Accordion
 * Slug: bharat-ai-marketing/faq-accordion
 * Categories: bharat-ai-marketing
 * Block Types: core/group
 * Description: Accessible FAQ accordion using native core/details block. 6 items, glassmorphic style, keyboard navigable.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"0.75rem"}},"typography":{"fontWeight":"700"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:0.75rem;font-weight:700">Frequently Asked <span class="bharat-gradient-text">Questions</span></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"text-muted","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|lg"}}}} -->
	<p class="has-text-align-center has-text-muted-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--lg)">Everything you need to know before getting started with Bharat AI.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<style>
	.bharat-faq-wrapper {
		max-width: 820px;
		margin: 0 auto;
		display: flex;
		flex-direction: column;
		gap: 0;
	}
	.bharat-faq-wrapper details {
		background: rgba(255,255,255,0.02);
		border: 1px solid rgba(255,255,255,0.06);
		border-radius: 12px;
		margin-bottom: 0.75rem;
		overflow: hidden;
		transition: border-color 0.3s ease, box-shadow 0.3s ease;
		position: relative;
	}
	.bharat-faq-wrapper details::before {
		content: '';
		display: block;
		height: 2px;
		width: 100%;
		background: linear-gradient(90deg, var(--wp--preset--color--secondary), var(--wp--preset--color--primary));
		position: absolute;
		top: 0;
		left: 0;
		opacity: 0;
		transition: opacity 0.3s ease;
	}
	.bharat-faq-wrapper details[open] {
		border-color: color-mix(in srgb, var(--wp--preset--color--primary) 20%, transparent);
		box-shadow: 0 8px 30px rgba(0,0,0,0.2), 0 0 20px color-mix(in srgb, var(--wp--preset--color--primary) 4%, transparent);
	}
	.bharat-faq-wrapper details[open]::before {
		opacity: 1;
	}
	.bharat-faq-wrapper summary {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 1.5rem 1.75rem;
		cursor: pointer;
		list-style: none;
		color: var(--wp--preset--color--text, #F3F4F6);
		font-size: 1.0625rem;
		font-weight: 600;
		line-height: 1.4;
		gap: 1rem;
		-webkit-tap-highlight-color: transparent;
	}
	.bharat-faq-wrapper summary::-webkit-details-marker { display: none; }
	.bharat-faq-wrapper summary::after {
		content: '+';
		font-size: 1.5rem;
		line-height: 1;
		color: var(--wp--preset--color--primary);
		font-weight: 300;
		flex-shrink: 0;
		transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
		min-width: 24px;
		text-align: center;
	}
	.bharat-faq-wrapper details[open] > summary::after {
		content: '−';
		transform: rotate(180deg);
	}
	.bharat-faq-wrapper summary:hover {
		color: var(--wp--preset--color--primary);
	}
	.bharat-faq-content {
		padding: 0 1.75rem 1.5rem;
		color: color-mix(in srgb, var(--wp--preset--color--text) 85%, transparent);
		font-size: 0.9375rem;
		line-height: 1.75;
	}
	.bharat-faq-cta {
		text-align: center;
		margin-top: 2.5rem;
	}
	.bharat-faq-cta a {
		color: var(--wp--preset--color--primary);
		text-decoration: none;
		font-weight: 600;
		font-size: 1rem;
		transition: opacity 0.2s ease;
	}
	.bharat-faq-cta a:hover { opacity: 0.75; }
	</style>

	<div class="bharat-faq-wrapper">

		<details name="bharat-faq" open>
			<summary>Can I upgrade or downgrade my plan anytime?</summary>
			<div class="bharat-faq-content">
				Yes, absolutely. You can change your plan from your dashboard at any point during your billing cycle. Upgrades take effect immediately; downgrades apply at the start of the next billing period. No penalties or hidden fees.
			</div>
		</details>

		<details name="bharat-faq">
			<summary>Do you offer custom AI model integrations?</summary>
			<div class="bharat-faq-content">
				Yes — for our Enterprise customers. We support custom fine-tuned models, bespoke API hooks, and dedicated data connectors. Reach out to our sales team to discuss your specific requirements and get a tailored onboarding plan.
			</div>
		</details>

		<details name="bharat-faq">
			<summary>Is my business data secure with Bharat AI?</summary>
			<div class="bharat-faq-content">
				Absolutely. We use end-to-end encryption (AES-256 at rest, TLS 1.3 in transit), are SOC 2 Type II certified, and never share your data with third parties. All data is processed in isolated, single-tenant environments.
			</div>
		</details>

		<details name="bharat-faq">
			<summary>What happens after my 14-day free trial ends?</summary>
			<div class="bharat-faq-content">
				Once your trial ends, you'll be automatically moved to the free Starter plan with no charge. No credit card is required to start, and you will never be billed without your explicit consent. You can upgrade to Pro at any time.
			</div>
		</details>

		<details name="bharat-faq">
			<summary>How long does onboarding typically take?</summary>
			<div class="bharat-faq-content">
				Most teams are fully set up within 24–48 hours. Our guided wizard walks you through data connection, model configuration, and campaign launch. Enterprise plans include a dedicated Customer Success Manager for hands-on onboarding.
			</div>
		</details>

		<details name="bharat-faq">
			<summary>What integrations does Bharat AI support?</summary>
			<div class="bharat-faq-content">
				We natively integrate with 100+ tools including HubSpot, Salesforce, Slack, Google Analytics, Meta Ads, LinkedIn, Mailchimp, and more — all via OAuth or our REST API. Custom webhooks are available on Pro and Enterprise plans.
			</div>
		</details>

		<div class="bharat-faq-cta">
			<a href="#contact">Still have questions? Contact us →</a>
		</div>

	</div>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
