<?php
/**
 * Title: Team Grid
 * Slug: bharat-ai-marketing/team-grid
 * Categories: bharat-ai-marketing
 * Block Types: core/group
 * Description: 4-column portrait-orientation team cards with photo placeholder, name, role, bio, and social links. Hover glow effect.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"0.75rem"}},"typography":{"fontWeight":"700"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:0.75rem;font-weight:700">Meet the <span class="bharat-gradient-text">Team</span></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"text-muted","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|lg"}}}} -->
	<p class="has-text-align-center has-text-muted-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--lg)">The brilliant minds building the future of AI-powered marketing.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<style>
	.bharat-team-grid {
		display: grid;
		grid-template-columns: repeat(4, 1fr);
		gap: 2rem;
		max-width: 1440px;
		margin: 0 auto;
		padding: 0 1.5rem;
	}
	.bharat-team-card {
		background: rgba(255,255,255,0.02);
		border: 1px solid rgba(255,255,255,0.06);
		border-radius: 16px;
		overflow: hidden;
		transition: transform 0.4s cubic-bezier(0.175,0.885,0.32,1.275), box-shadow 0.4s ease, border-color 0.3s ease;
	}
	.bharat-team-card:hover {
		transform: translateY(-10px);
		border-color: color-mix(in srgb, var(--wp--preset--color--secondary) 40%, transparent);
		box-shadow: 0 25px 50px rgba(0,0,0,0.5), 0 0 40px color-mix(in srgb, var(--wp--preset--color--secondary) 15%, transparent);
	}
	.bharat-team-photo-wrap {
		position: relative;
		width: 100%;
		aspect-ratio: 1 / 1;
		overflow: hidden;
		background: linear-gradient(135deg, #0B1524 0%, #050B14 100%);
	}
	.bharat-team-photo-placeholder {
		width: 100%;
		height: 100%;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 3rem;
		font-weight: 800;
		color: rgba(255,255,255,0.15);
	}
	.bharat-team-photo-overlay {
		position: absolute;
		bottom: 0;
		left: 0;
		right: 0;
		height: 50%;
		background: linear-gradient(to top, rgba(5,11,20,0.95) 0%, transparent 100%);
	}
	.bharat-team-info {
		padding: 1.25rem 1.5rem 1.5rem;
	}
	.bharat-team-name {
		font-size: 1.125rem;
		font-weight: 700;
		color: var(--wp--preset--color--text, #F3F4F6);
		margin: 0 0 0.25rem;
		line-height: 1.3;
	}
	.bharat-team-role {
		font-size: 0.875rem;
		color: var(--wp--preset--color--primary);
		font-weight: 500;
		margin: 0 0 0.75rem;
	}
	.bharat-team-bio {
		font-size: 0.875rem;
		color: var(--wp--preset--color--text-muted);
		line-height: 1.6;
		margin: 0 0 1.25rem;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
	}
	.bharat-team-socials {
		display: flex;
		gap: 0.625rem;
	}
	.bharat-team-social-link {
		width: 34px;
		height: 34px;
		border-radius: 8px;
		background: rgba(255,255,255,0.04);
		border: 1px solid rgba(255,255,255,0.08);
		display: flex;
		align-items: center;
		justify-content: center;
		color: var(--wp--preset--color--text-muted);
		text-decoration: none;
		transition: all 0.25s ease;
	}
	.bharat-team-social-link:hover {
		background: color-mix(in srgb, var(--wp--preset--color--primary) 10%, transparent);
		border-color: color-mix(in srgb, var(--wp--preset--color--primary) 40%, transparent);
		color: var(--wp--preset--color--primary);
		transform: translateY(-2px);
	}
	.bharat-team-social-link svg {
		width: 15px;
		height: 15px;
		fill: currentColor;
	}
	@media (max-width: 1024px) {
		.bharat-team-grid { grid-template-columns: repeat(2, 1fr); }
	}
	@media (max-width: 600px) {
		.bharat-team-grid { grid-template-columns: 1fr; }
	}
	</style>

	<div class="bharat-team-grid">

		<!-- Team Member 1 -->
		<article class="bharat-team-card">
			<div class="bharat-team-photo-wrap">
				<div class="bharat-team-photo-placeholder" aria-hidden="true"
					style="background:linear-gradient(135deg,color-mix(in srgb, var(--wp--preset--color--primary) 15%, transparent),color-mix(in srgb, var(--wp--preset--color--secondary) 15%, transparent));">
					PG
				</div>
				<div class="bharat-team-photo-overlay"></div>
			</div>
			<div class="bharat-team-info">
				<h3 class="bharat-team-name">Priya Gupta</h3>
				<p class="bharat-team-role">CEO &amp; Co-founder</p>
				<p class="bharat-team-bio">Former Head of AI at Google India. Passionate about making enterprise AI accessible to every business.</p>
				<div class="bharat-team-socials">
					<a href="#" class="bharat-team-social-link" aria-label="Priya Gupta on LinkedIn">
						<svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
					</a>
					<a href="#" class="bharat-team-social-link" aria-label="Priya Gupta on X (Twitter)">
						<svg viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.736l7.737-8.852L1.254 2.25H8.08l4.259 5.63L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77z"/></svg>
					</a>
				</div>
			</div>
		</article>

		<!-- Team Member 2 -->
		<article class="bharat-team-card">
			<div class="bharat-team-photo-wrap">
				<div class="bharat-team-photo-placeholder" aria-hidden="true"
					style="background:linear-gradient(135deg,color-mix(in srgb, var(--wp--preset--color--secondary) 15%, transparent),color-mix(in srgb, var(--wp--preset--color--success) 15%, transparent));">
					RM
				</div>
				<div class="bharat-team-photo-overlay"></div>
			</div>
			<div class="bharat-team-info">
				<h3 class="bharat-team-name">Rohan Mehta</h3>
				<p class="bharat-team-role">CTO &amp; Co-founder</p>
				<p class="bharat-team-bio">10+ years in distributed systems. Built infra for 50M+ users at a leading fintech unicorn before founding Bharat AI.</p>
				<div class="bharat-team-socials">
					<a href="#" class="bharat-team-social-link" aria-label="Rohan Mehta on LinkedIn">
						<svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
					</a>
					<a href="#" class="bharat-team-social-link" aria-label="Rohan Mehta on GitHub">
						<svg viewBox="0 0 24 24"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
					</a>
				</div>
			</div>
		</article>

		<!-- Team Member 3 -->
		<article class="bharat-team-card">
			<div class="bharat-team-photo-wrap">
				<div class="bharat-team-photo-placeholder" aria-hidden="true"
					style="background:linear-gradient(135deg,color-mix(in srgb, var(--wp--preset--color--success) 15%, transparent),color-mix(in srgb, var(--wp--preset--color--primary) 15%, transparent));">
					AV
				</div>
				<div class="bharat-team-photo-overlay"></div>
			</div>
			<div class="bharat-team-info">
				<h3 class="bharat-team-name">Ananya Verma</h3>
				<p class="bharat-team-role">Head of Product</p>
				<p class="bharat-team-bio">Product veteran from Freshworks and Zoho. Obsesses over zero-friction UX that makes complex AI delightfully simple.</p>
				<div class="bharat-team-socials">
					<a href="#" class="bharat-team-social-link" aria-label="Ananya Verma on LinkedIn">
						<svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
					</a>
					<a href="#" class="bharat-team-social-link" aria-label="Ananya Verma on X (Twitter)">
						<svg viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.736l7.737-8.852L1.254 2.25H8.08l4.259 5.63L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77z"/></svg>
					</a>
				</div>
			</div>
		</article>

		<!-- Team Member 4 -->
		<article class="bharat-team-card">
			<div class="bharat-team-photo-wrap">
				<div class="bharat-team-photo-placeholder" aria-hidden="true"
					style="background:linear-gradient(135deg,color-mix(in srgb, var(--wp--preset--color--primary) 15%, transparent),color-mix(in srgb, var(--wp--preset--color--secondary) 15%, transparent));">
					KS
				</div>
				<div class="bharat-team-photo-overlay"></div>
			</div>
			<div class="bharat-team-info">
				<h3 class="bharat-team-name">Karan Shah</h3>
				<p class="bharat-team-role">Head of Growth</p>
				<p class="bharat-team-bio">Growth architect who scaled three SaaS companies to $10M+ ARR. Specializes in PLG motions and AI-driven retention.</p>
				<div class="bharat-team-socials">
					<a href="#" class="bharat-team-social-link" aria-label="Karan Shah on LinkedIn">
						<svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
					</a>
					<a href="#" class="bharat-team-social-link" aria-label="Karan Shah on X (Twitter)">
						<svg viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.736l7.737-8.852L1.254 2.25H8.08l4.259 5.63L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77z"/></svg>
					</a>
				</div>
			</div>
		</article>

	</div>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
