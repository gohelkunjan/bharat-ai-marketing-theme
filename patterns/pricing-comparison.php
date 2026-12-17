<?php
/**
 * Title: Pricing Comparison
 * Slug: bharat-ai-marketing/pricing-comparison
 * Categories: pricing
 * Description: 3-column glassmorphism pricing cards.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="pricing" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"0.75rem"}},"typography":{"fontWeight":"700"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:0.75rem;font-weight:700">Transparent Pricing for <span class="bharat-gradient-text">Every Stage</span></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"text-muted","style":{"spacing":{"margin":{"bottom":"1.5rem"}}}} -->
	<p class="has-text-align-center has-text-muted-color has-text-color" style="margin-bottom:1.5rem">Start free, scale as you grow. No hidden fees.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<div class="bharat-pricing-toggle-wrap">
		<input type="radio" id="bharat-bill-monthly" name="bharat-billing" class="bharat-bill-radio" checked>
		<input type="radio" id="bharat-bill-yearly" name="bharat-billing" class="bharat-bill-radio">
		<div class="bharat-pricing-toggle-pill" role="group" aria-label="Billing cycle">
			<label for="bharat-bill-monthly" class="bharat-bill-lbl">Monthly</label>
			<label for="bharat-bill-yearly" class="bharat-bill-lbl">Yearly <span class="bharat-save-tag">Save 20%</span></label>
		</div>
	<!-- /wp:html -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"1.25rem"}}}} -->
	<div class="wp-block-columns alignwide">

		<!-- wp:column {"className":"bharat-glass bharat-pricing-card","style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"2rem","right":"1.75rem","bottom":"2rem","left":"1.75rem"}}}} -->
		<div class="wp-block-column bharat-glass bharat-pricing-card" style="border-radius:16px;padding-top:2rem;padding-right:1.75rem;padding-bottom:2rem;padding-left:1.75rem">
			<!-- wp:heading {"level":6,"textColor":"text-muted","style":{"typography":{"fontSize":"0.8125rem","fontWeight":"500"},"spacing":{"margin":{"bottom":"0.5rem","top":"0"}}}} -->
			<h6 class="wp-block-heading has-text-muted-color has-text-color" style="font-size:0.8125rem;font-weight:500;margin-top:0;margin-bottom:0.5rem">Starter</h6>
			<!-- /wp:heading -->
			<!-- wp:heading {"level":2,"textColor":"text","style":{"typography":{"fontSize":"2.5rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"1.25rem","top":"0"}}}} -->
			<h2 class="wp-block-heading has-text-color has-text-color" style="font-size:2.5rem;font-weight:800;margin-top:0;margin-bottom:1.25rem">$0</h2>
			<!-- /wp:heading -->
			<!-- wp:html -->
			<ul style="list-style:none;padding:0;margin:0 0 1.75rem 0;display:flex;flex-direction:column;gap:0.5rem;font-size:0.875rem;color:var(--wp--preset--color--text-muted);">
				<li>✓ Up to 1,000 requests/mo</li>
				<li>✓ Standard models</li>
				<li>✓ Community support</li>
			</ul>
			<!-- /wp:html -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"width":100,"className":"is-style-outline","style":{"border":{"radius":"8px"}}} -->
				<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" style="border-radius:8px">Get Started</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"bharat-glass bharat-pricing-card bharat-pricing-card--popular","style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"3rem","right":"1.75rem","bottom":"2rem","left":"1.75rem"}}}} -->
		<div class="wp-block-column bharat-glass bharat-pricing-card bharat-pricing-card--popular" style="border-radius:16px;padding-top:3rem;padding-right:1.75rem;padding-bottom:2rem;padding-left:1.75rem">
			<!-- wp:html -->
			<div style="position:absolute;top:-13px;left:50%;transform:translateX(-50%);background:var(--wp--preset--color--primary);color:var(--wp--preset--color--base);padding:4px 14px;border-radius:9999px;font-size:0.6875rem;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;white-space:nowrap;z-index:2;">Most Popular</div>
			<!-- /wp:html -->
			<!-- wp:heading {"level":6,"textColor":"primary","style":{"typography":{"fontSize":"0.8125rem","fontWeight":"500"},"spacing":{"margin":{"bottom":"0.5rem","top":"0"}}}} -->
			<h6 class="wp-block-heading has-primary-color has-text-color" style="font-size:0.8125rem;font-weight:500;margin-top:0;margin-bottom:0.5rem">Pro</h6>
			<!-- /wp:heading -->
			<!-- wp:heading {"level":2,"textColor":"text","style":{"spacing":{"margin":{"bottom":"1.25rem","top":"0"}}}} -->
			<h2 class="wp-block-heading has-text-color has-text-color" style="margin-top:0;margin-bottom:1.25rem"><span class="bharat-price-monthly"><span style="font-size:2.5rem;font-weight:800">$49</span><span style="font-size:1rem;font-weight:400;color:var(--wp--preset--color--text-muted)"> /mo</span></span><span class="bharat-price-yearly"><span style="font-size:2.5rem;font-weight:800">$39</span><span style="font-size:1rem;font-weight:400;color:var(--wp--preset--color--text-muted)"> /mo</span></span></h2>
			<!-- /wp:heading -->
			<!-- wp:html -->
			<ul style="list-style:none;padding:0;margin:0 0 1.75rem 0;display:flex;flex-direction:column;gap:0.5rem;font-size:0.875rem;color:var(--wp--preset--color--text-muted);">
				<li>✓ Up to 50,000 requests/mo</li>
				<li>✓ Advanced AI models</li>
				<li>✓ Priority email support</li>
			</ul>
			<!-- /wp:html -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"width":100,"backgroundColor":"primary","textColor":"base","style":{"border":{"radius":"8px"}}} -->
				<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link has-base-color has-primary-background-color has-text-color has-background wp-element-button" style="border-radius:8px">Start Free Trial</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"bharat-glass bharat-pricing-card","style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"2rem","right":"1.75rem","bottom":"2rem","left":"1.75rem"}}}} -->
		<div class="wp-block-column bharat-glass bharat-pricing-card" style="border-radius:16px;padding-top:2rem;padding-right:1.75rem;padding-bottom:2rem;padding-left:1.75rem">
			<!-- wp:heading {"level":6,"textColor":"text-muted","style":{"typography":{"fontSize":"0.8125rem","fontWeight":"500"},"spacing":{"margin":{"bottom":"0.5rem","top":"0"}}}} -->
			<h6 class="wp-block-heading has-text-muted-color has-text-color" style="font-size:0.8125rem;font-weight:500;margin-top:0;margin-bottom:0.5rem">Enterprise</h6>
			<!-- /wp:heading -->
			<!-- wp:heading {"level":2,"textColor":"text","style":{"typography":{"fontSize":"2.5rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"1.25rem","top":"0"}}}} -->
			<h2 class="wp-block-heading has-text-color has-text-color" style="font-size:2.5rem;font-weight:800;margin-top:0;margin-bottom:1.25rem">Custom</h2>
			<!-- /wp:heading -->
			<!-- wp:html -->
			<ul style="list-style:none;padding:0;margin:0 0 1.75rem 0;display:flex;flex-direction:column;gap:0.5rem;font-size:0.875rem;color:var(--wp--preset--color--text-muted);">
				<li>✓ Unlimited requests</li>
				<li>✓ Custom fine-tuned models</li>
				<li>✓ 24/7 dedicated support</li>
			</ul>
			<!-- /wp:html -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"width":100,"className":"is-style-outline","style":{"border":{"radius":"8px"}}} -->
				<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" style="border-radius:8px">Contact Sales</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:html -->
	</div>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
