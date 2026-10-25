<?php
/**
 * Title: Features Tabs
 * Slug: bharat-ai-marketing/features-tabs
 * Categories: bharat-ai-marketing
 * Description: Three-tab feature showcase using pure CSS radio trick — zero JavaScript.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"0.75rem"}},"typography":{"fontWeight":"700"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:0.75rem;font-weight:700">One Platform, <span class="bharat-gradient-text">Three Superpowers</span></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"text-muted","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|lg"}}}} -->
	<p class="has-text-align-center has-text-muted-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--lg)">Everything your team needs to automate, analyse, and convert — built into a single dashboard.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<div class="bharat-tabs-wrap" role="tablist" aria-label="Feature categories">

		<!-- Hidden radio inputs — the pure-CSS tab switch mechanism -->
		<input class="bharat-tab-radio" type="radio" id="bharat-tab-1" name="bharat-tabs" checked aria-controls="bharat-panel-1" />
		<input class="bharat-tab-radio" type="radio" id="bharat-tab-2" name="bharat-tabs" aria-controls="bharat-panel-2" />
		<input class="bharat-tab-radio" type="radio" id="bharat-tab-3" name="bharat-tabs" aria-controls="bharat-panel-3" />

		<!-- Tab Nav Labels -->
		<div class="bharat-tab-nav">
			<label class="bharat-tab-label" for="bharat-tab-1" role="tab" aria-selected="true">
				<svg class="bharat-tab-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
				Automate
			</label>
			<label class="bharat-tab-label" for="bharat-tab-2" role="tab">
				<svg class="bharat-tab-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
				Analyse
			</label>
			<label class="bharat-tab-label" for="bharat-tab-3" role="tab">
				<svg class="bharat-tab-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
				Convert
			</label>
		</div>

		<!-- Panel 1: Automate -->
		<div class="bharat-tab-panel bharat-glass" id="bharat-panel-1" role="tabpanel" aria-labelledby="bharat-tab-1">
			<div class="bharat-tab-panel__inner">
				<div class="bharat-tab-panel__text">
					<div class="bharat-tab-panel__badge">Automate</div>
					<h3 class="bharat-tab-panel__title">Put Your Marketing on Autopilot</h3>
					<p class="bharat-tab-panel__desc">Deploy AI-driven campaigns that run 24/7 without manual intervention. Bharat AI handles scheduling, A/B testing, and audience segmentation so your team can focus on strategy.</p>
					<ul class="bharat-tab-panel__list">
						<li><span class="bharat-tab-check">✓</span> Smart campaign scheduling</li>
						<li><span class="bharat-tab-check">✓</span> Auto A/B testing with winner selection</li>
						<li><span class="bharat-tab-check">✓</span> Audience segmentation engine</li>
						<li><span class="bharat-tab-check">✓</span> Workflow triggers &amp; webhooks</li>
					</ul>
				</div>
				<div class="bharat-tab-panel__visual">
					<div class="bharat-tab-mockup">
						<div class="bharat-tab-mockup__bar">
							<span></span><span></span><span></span>
						</div>
						<div class="bharat-tab-mockup__body">
							<div class="bharat-tab-mockup__row">
								<div class="bharat-tab-mockup__label">Campaign A</div>
								<div class="bharat-tab-mockup__progress"><div style="width:84%;background:linear-gradient(90deg,#7c3aed,#06b6d4);"></div></div>
								<div class="bharat-tab-mockup__val" style="color:#10b981;">84%</div>
							</div>
							<div class="bharat-tab-mockup__row">
								<div class="bharat-tab-mockup__label">Campaign B</div>
								<div class="bharat-tab-mockup__progress"><div style="width:61%;background:linear-gradient(90deg,#7c3aed,#8b5cf6);"></div></div>
								<div class="bharat-tab-mockup__val">61%</div>
							</div>
							<div class="bharat-tab-mockup__row">
								<div class="bharat-tab-mockup__label">Email Seq.</div>
								<div class="bharat-tab-mockup__progress"><div style="width:92%;background:linear-gradient(90deg,#06b6d4,#10b981);"></div></div>
								<div class="bharat-tab-mockup__val" style="color:#10b981;">92%</div>
							</div>
							<div class="bharat-tab-mockup__badge">🤖 AI Running 3 Active Workflows</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Panel 2: Analyse -->
		<div class="bharat-tab-panel bharat-glass" id="bharat-panel-2" role="tabpanel" aria-labelledby="bharat-tab-2">
			<div class="bharat-tab-panel__inner">
				<div class="bharat-tab-panel__text">
					<div class="bharat-tab-panel__badge" style="background:color-mix(in srgb,#06b6d4 15%,transparent);color:#06b6d4;border-color:color-mix(in srgb,#06b6d4 30%,transparent);">Analyse</div>
					<h3 class="bharat-tab-panel__title">Insights That Drive Decisions</h3>
					<p class="bharat-tab-panel__desc">Real-time analytics powered by machine learning. Understand user behaviour, track funnel performance, and surface the insights that matter — before your competitors even notice the trend.</p>
					<ul class="bharat-tab-panel__list">
						<li><span class="bharat-tab-check">✓</span> Real-time funnel tracking</li>
						<li><span class="bharat-tab-check">✓</span> Predictive churn modelling</li>
						<li><span class="bharat-tab-check">✓</span> Revenue attribution reports</li>
						<li><span class="bharat-tab-check">✓</span> Custom KPI dashboards</li>
					</ul>
				</div>
				<div class="bharat-tab-panel__visual">
					<div class="bharat-tab-mockup">
						<div class="bharat-tab-mockup__bar">
							<span></span><span></span><span></span>
						</div>
						<div class="bharat-tab-mockup__body">
							<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
								<div style="background:rgba(6,182,212,0.08);border:1px solid rgba(6,182,212,0.2);border-radius:8px;padding:10px;text-align:center;">
									<div style="font-size:1.4rem;font-weight:800;color:#06b6d4;">+38%</div>
									<div style="font-size:0.7rem;color:rgba(255,255,255,0.5);margin-top:2px;">Conversions</div>
								</div>
								<div style="background:rgba(139,92,246,0.08);border:1px solid rgba(139,92,246,0.2);border-radius:8px;padding:10px;text-align:center;">
									<div style="font-size:1.4rem;font-weight:800;color:#8b5cf6;">2.1×</div>
									<div style="font-size:0.7rem;color:rgba(255,255,255,0.5);margin-top:2px;">ROAS</div>
								</div>
							</div>
							<div class="bharat-tab-mockup__badge" style="background:rgba(6,182,212,0.1);border-color:rgba(6,182,212,0.2);color:#06b6d4;">📊 Live — Updated 2 min ago</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Panel 3: Convert -->
		<div class="bharat-tab-panel bharat-glass" id="bharat-panel-3" role="tabpanel" aria-labelledby="bharat-tab-3">
			<div class="bharat-tab-panel__inner">
				<div class="bharat-tab-panel__text">
					<div class="bharat-tab-panel__badge" style="background:color-mix(in srgb,#10b981 15%,transparent);color:#10b981;border-color:color-mix(in srgb,#10b981 30%,transparent);">Convert</div>
					<h3 class="bharat-tab-panel__title">Turn Visitors into Loyal Customers</h3>
					<p class="bharat-tab-panel__desc">AI-personalised landing pages, dynamic CTAs, and smart exit-intent overlays that adapt to each visitor in real time — dramatically lifting conversion rates without lifting a finger.</p>
					<ul class="bharat-tab-panel__list">
						<li><span class="bharat-tab-check">✓</span> AI-personalised landing pages</li>
						<li><span class="bharat-tab-check">✓</span> Dynamic CTA optimisation</li>
						<li><span class="bharat-tab-check">✓</span> Exit-intent smart overlays</li>
						<li><span class="bharat-tab-check">✓</span> One-click upsell flows</li>
					</ul>
				</div>
				<div class="bharat-tab-panel__visual">
					<div class="bharat-tab-mockup">
						<div class="bharat-tab-mockup__bar">
							<span></span><span></span><span></span>
						</div>
						<div class="bharat-tab-mockup__body">
							<div class="bharat-tab-mockup__row">
								<div class="bharat-tab-mockup__label">Visitors</div>
								<div class="bharat-tab-mockup__progress"><div style="width:100%;background:rgba(255,255,255,0.12);"></div></div>
								<div class="bharat-tab-mockup__val">12.4k</div>
							</div>
							<div class="bharat-tab-mockup__row">
								<div class="bharat-tab-mockup__label">Leads</div>
								<div class="bharat-tab-mockup__progress"><div style="width:68%;background:linear-gradient(90deg,#10b981,#06b6d4);"></div></div>
								<div class="bharat-tab-mockup__val" style="color:#10b981;">8.4k</div>
							</div>
							<div class="bharat-tab-mockup__row">
								<div class="bharat-tab-mockup__label">Customers</div>
								<div class="bharat-tab-mockup__progress"><div style="width:29%;background:linear-gradient(90deg,#7c3aed,#10b981);"></div></div>
								<div class="bharat-tab-mockup__val" style="color:#10b981;">3.6k</div>
							</div>
							<div class="bharat-tab-mockup__badge" style="background:rgba(16,185,129,0.1);border-color:rgba(16,185,129,0.2);color:#10b981;">🎯 29.0% Conversion Rate</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div><!-- /.bharat-tabs-wrap -->
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
