=== Bharat AI Marketing ===
Contributors: gohelkunjan
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.0.1
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, one-column, custom-colors, custom-logo, editor-style, featured-images, full-site-editing, block-patterns, wide-blocks

== Copyright ==
Bharat AI Marketing WordPress Theme, Copyright (C) 2026 gohelkunjan
Bharat AI Marketing is distributed under the terms of the GNU GPL v2 or later.

A high-conversion, futuristic Block Theme designed for AI SaaS, digital marketing agencies, and technology startups. Fully compatible with the Bharat AI Marketing Pro Addon companion plugin.

== Description ==

Bharat AI Marketing is a modern WordPress Block Theme with a striking dark-mode aesthetic, glassmorphism UI components, and conversion-optimized block patterns. Designed for AI SaaS products, digital marketing agencies, and tech startups who want a premium, high-performance website.

Fully compatible with the [Bharat AI Marketing Pro Addon](https://checkout.freemius.com/widget/30430/plan/50001/) companion plugin to unlock **9 premium global styling variations** — including the **new Christmas 2026 festive skin** (Midnight Evergreen, Holly Crimson & Starlight Gold), Luxury Obsidian Gold, Midnight Emerald, Neon Cyberpunk, Slate Tech, Royal Amethyst, Electric Amber, and Prismatic Light Mode — plus interactive FSE block elements.

**What's New in Pro Addon (Christmas 2026 Edition):**

* **New Christmas 2026 Global Skin:** 1-click holiday transformation with Midnight Evergreen, Deep Pine Surface, Holly Crimson, Starlight Gold, and Mistletoe Green accents
* **9 Global Style Variations:** Instant 1-click theme skin swapper in `Appearance > Bharat AI Pro`
* **Conversion-Focused Pro Patterns:** Interactive ROI Pricing Calculator, Live OpenRouter AI Chatbot, Complex SaaS Hero Dashboard, Festive Flash Sale Hero with live countdown, and Festive Deals Pricing Cards
* **[Get Bharat AI Marketing Pro Addon](https://checkout.freemius.com/widget/30430/plan/50001/)**

**Key Features:**

* Dark mode design with Electric Cyan and Deep Violet accent palette
* Glassmorphism card effects throughout all patterns
* 15 pre-built, conversion-optimized block patterns (Services Glow Cards, Step-by-Step AI Process Timeline, Impact Stats & Numbers Banner, Hero, Features, Workflow, Testimonials Grid, Pricing, FAQ Accordion, Stats Counter, Team Grid, Blog Posts, CTA, and more)
* CSS-only dashboard mockup in the hero section — no external dependencies
* Fluid responsive typography using CSS clamp()
* Full Site Editing support with customizable templates
* WooCommerce ready
* No external resources — all assets are local and GPL compatible

== Installation ==

1. In your admin panel, go to Appearance > Themes and click the Add New button.
2. Click Upload Theme and choose the theme zip file.
3. Click Install Now.
4. Click Activate to use your new theme right away.

== Frequently Asked Questions ==

= Does this theme support Full Site Editing? =
Yes, Bharat AI Marketing is a 100% block-based theme supporting Full Site Editing (FSE).

= Do I need the Pro Addon? =
The base theme works beautifully on its own, but the [Bharat AI Marketing Pro Addon](https://checkout.freemius.com/widget/30430/plan/50001/) unlocks 9 global style variations (including Christmas 2026) and exclusive blocks (like the ROI calculator, live AI chatbot, and typing headline effect).

== Changelog ==

= 3.0.1 =
* Fix: Replaced all remaining decorative `--wp--preset--color--success` and hardcoded accent colors across `patterns/*.php` and `style.css` (Trust Bar icons, Services Glow Cards, AI Integrations Hub, AI Workflow Steps, How It Works, Hero KPI, Team Grid, Testimonials, Pricing Save tag, AI Prompt outcomes, Case Study badges) with `--wp--preset--color--primary` and `--wp--preset--color--secondary` so every section adapts 100% to any active style variation.
* Fix: Updated `.bharat-separator` to use `--wp--preset--color--primary`.
* Enhancement: Full compatibility with Bharat AI Pro Addon v1.4.1 (Glassmorphism 2.0, Global Trending Skins, and Block Editor preview parity).

= 3.0.0 =
* New: Added **3 Free Built-in Site Editor Style Variations** (`styles/arctic-light.json`, `styles/emerald-saas.json`, `styles/amethyst-dark.json`) with automatic light-mode body class detection.
* New: Added **AI Integrations Hub** pattern (`bharat-ai-marketing/ai-integrations-hub`) and **Before vs. After Case Study Results** pattern (`bharat-ai-marketing/case-study-results`).
* New: Added **4 Dedicated Page Templates** (`Landing Page`, `Pricing Page`, `About & Team Page`, `Contact Page`) registered in `theme.json`.
* New: Added pure-CSS **Monthly / Yearly Pricing Toggle** (Save 20%) in `patterns/pricing-comparison.php` and **1-Click Copy Prompt** buttons in `patterns/ai-prompt-showcase.php`.
* Enhancement: Removed the Sticky Top Promo Bar and stripped ~985 lines of legacy promo-bar/Diwali CSS for faster page loads and cleaner WordPress.org compliance.

= 2.2.5 =
* New: Added **Bento Grid AI Showcase** pattern (`bharat-ai-marketing/bento-grid-showcase`) featuring an asymmetric SaaS Bento layout with live metric highlights and 1-click skin swatches.
* New: Added **AI Prompt Playbook Showcase** pattern (`bharat-ai-marketing/ai-prompt-showcase`) with ready-to-run Paid Ads, SEO, and Lifecycle Email prompt cards.
* New: Registered two native Gutenberg block styles — **Bharat Glow Card** (`core/group`) and **Bharat Gradient Pill** (`core/button`) — with full Dark & Prismatic Light Mode support.
* Enhancement: Upgraded the entire theme to a unified **Full-Theme Glassmorphism** design system with fixed ambient radial mesh glows, translucent section surfaces, specular top borders, and frosted `backdrop-filter` depth across all cards, stats, FAQs, blog posts, and footer (both Dark and Light modes).
* Fix: Resolved unclickable Pro CTA link in the top promo bar when logged in (`body.admin-bar`), properly offsetting `#bharat-promo-bar` and `.bharat-floating-header` below the WordPress Admin Bar across desktop and mobile viewports.
* Enhancement: Restricted the Sticky Promo Bar to WordPress.org live preview / Playground only (hidden on user installations), expanded the live claim ticker to 33 global & Indian cities with countries, and added glowing claim pill highlights.

= 2.2.4 =
* New: Added the Christmas 2026 Special Promo block pattern (`bharat-ai-marketing/christmas-2026-promo`) with highlight-driven cards and CTAs, and integrated it into `templates/front-page.html` and `templates/home.html`.
* Enhancement: Upgraded the Sticky Top Promo Bar with the Christmas 2026 Special highlight design (Midnight Evergreen, Holly Crimson, and Starlight Gold accents) and updated rotating holiday messaging.
* Enhancement: Added theme-adaptive highlight design utilities (`.bharat-christmas-card`, `.bharat-christmas-badge`, `.bharat-christmas-highlight-box`, `.bharat-highlight-card`, `.bharat-highlight-pill`) supporting all dark global style variations as well as Prismatic Light Mode.
* Enhancement: Synchronized `.bharat-floating-header` top offset with the active Sticky Promo Bar (`html.bharat-promo-bar-active`) across desktop and mobile viewports.
* Responsive: Standardized top/bottom section padding across desktop and tablet/mobile viewports, eliminated `is-layout-flow` vertical block-gap stacking between full-width sections, normalized inner subtitle margins, and prevented Trust Bar double-padding.
* Fix: Fixed mobile `.bharat-gradient-text` forced font-size override, replaced placeholder copy in `patterns/features-grid.php`, switched asset versioning from `time()` to the theme version for proper browser caching, and improved admin AJAX error notices.

= 2.2.3 =
* Enhancement: Highlighted the new **Christmas 2026** Pro style in the Theme Dashboard (`Appearance > Bharat AI Theme`) top header banner with palette swatches, direct Freemius Pro Addon CTA, and a full-width Pro spotlight card.
* Enhancement: Updated WordPress.org theme description and FAQ with all 9 Pro global style variations and direct Pro Addon links.
* Update: Removed Indian Festival Diwali Mode (frontend canvas/props, floating controller widget, admin dashboard toggle, and Diwali-specific CSS/JS).
* Update: Simplified the Sticky Top Promo Bar to use the standard styling, copy, and rotating ticker.

= 2.2.2 =
* Feature: Added Indian Festival Diwali Celebration Mode featuring high-performance 60fps canvas fireworks, ascending fire rockets, multi-color particle bursts, continuous flower pot (anar) spark fountains, spinning chakedi (chakri) ground fireworks, flickering clay Diyas (Dipak) with 3-layer animated flames, and overhead decorative toran fairy lights.
* Feature: Added Web Audio API synthesized festive sound effects for rocket launches and firework bursts with zero external audio assets required.
* Feature: Added dual-layer festive toggle control — dedicated AJAX switch in Theme Dashboard (`Appearance > Bharat AI Theme`) and frontend interactive floating controller widget with persistent `localStorage` synchronization.
* Enhancement: Completely redesigned modern Sticky Promo Bar with midnight sapphire glassmorphism, animated shimmer beam, live countdown timer, dynamic rotating ticker, high-conversion CTA pill, and Diwali theme styling.
* Enhancement: Improved Theme Dashboard UI layout with strict flexbox alignment to ensure toggle switches remain neatly pinned to the right across all screen sizes.
* Fix: Ensured frontend festive elements and canvas scripts are completely disabled and hidden when Diwali Mode is toggled off.

= 2.2.1 =
* Feature: Added 3 new Pro Addon showcase cards to the Theme Dashboard (Complex SaaS Hero Dashboard, Festive Deals Pricing Cards, and Festive Seasonal Flash Sale Hero).
* Enhancement: Added high-resolution preview graphics for newly introduced Pro Gutenberg patterns.
* Update: Synchronized theme dashboard installation badge dynamically with active theme version.

= 2.2.0 =
* Feature: Added Services Glow Cards pattern (`bharat-ai-marketing/services-glow-cards`) — modern 3-column AI services grid with glowing top border, micro tags, and hover effects.
* Feature: Added Step-by-Step AI Process Timeline pattern (`bharat-ai-marketing/how-it-works-process`) — 4-step responsive process onboarding flow with glowing numbers and connected indicators.
* Feature: Added Impact Stats & Numbers Banner pattern (`bharat-ai-marketing/impact-stats-banner`) — futuristic metrics showcase with ambient neon glow, gradient counters, and growth percentage tags.
* Update: Integrated newly created sections into default `front-page.html` and `home.html` templates for enhanced conversions and visual hierarchy.
* Tweak: Cleaned block validation markup across all newly added patterns for seamless Gutenberg Block Editor compatibility.

= 2.1.3 =
* Fix: Improved mobile view layout for the Trust Bar stat badges to use a neat flex-wrap grid instead of awkward vertical stacking.
* Update: Removed 15 August holiday promotional banners from the frontend header, admin dashboard, and backend notices.

= 2.1.2 =
* Feature: Added highly converting Independence Day (15 August) animated promo ticker.
* Update: Overhauled the Pro Addon admin notice with a stunning festive Indian tricolor theme.
* Update: Updated theme screenshot.png with a fresh v2.1.2 layout preview.
* Tweak: Streamlined checkout banner layout.

= 2.1.1 =
* New: Added sticky dismissible top promo bar (Feature 2 & 8) — gradient fixed bar with "7-Day Money-Back Guarantee · Get Pro Addon →" CTA. Dismissed via localStorage, hidden when Pro is active, animates closed on dismiss.
* New: Admin Onboarding Checklist (Feature 5) — progress bar + 5-step checklist on the Bharat AI Theme dashboard tracking logo upload, site editor visit, pattern usage, and Pro upgrade. State persisted in user_meta.
* New: Languages/.pot file created (Feature 9) — bharat-ai-marketing.pot template covering all translatable strings in functions.php for community translations.
* Performance: Added lazy loading filter (Feature 10) — render_block filter adds loading="lazy" to all undecorated <img> tags in block HTML. Added dns-prefetch hint for checkout.freemius.com.
* New: Added Trust Bar pattern (bharat-ai-marketing/trust-bar) — five glassmorphism stat pill badges (10,000+ Sites Powered, 4.9★ Rating, 100% GPL, Zero Config Setup, 7-Day Money-Back) and an infinite CSS marquee of seven partner logos with fade-mask edges. Pattern is inserted automatically between the Hero and Stats Counter sections on both front-page.html and home.html.
* New: Implemented Freemius Inline Checkout Modal on the Bharat AI Theme admin dashboard — Freemius checkout.min.js is now enqueued only on that admin page, and the purchase button opens a secure in-dashboard overlay instead of redirecting to an external tab. Includes graceful JS fallback to the direct Freemius URL.
* Enhancement: Upgraded Call To Action pattern with a 4-avatar social proof stack (colour-coded gradient circles with hover lift), ★★★★★ star rating, "Join 10,000+ marketers" copy, and a four-item trust badge row beneath the buttons (7-Day Money-Back · SSL Secured · Cancel Anytime · Setup in Minutes).
* Update: Revised admin dashboard Pro upgrade panel guarantee copy to: "Unlock premium features instantly with secure Freemius Checkout integration, seamless in-dashboard upgrades, and a 7-day, 100% money-back guarantee."
* Update: Changed money-back guarantee period from 10-day to 7-day across all admin-facing promo surfaces.
* Fix: Synced Active Installation badge to v2.1.1.
* Enhancement: Added 🔒 lock emoji trust signal to the guarantee line beneath the Pro Addon checkout button for improved visual credibility.

= 2.1.0 =
* Responsive: Standardized outer section paddings and inner card spacing (including the stats counter section) for a consistent layout across mobile and tablet viewports.
* Responsive: Aligned team and testimonial card grids to exactly match the floating header width in mobile/tablet viewports.
* Responsive: Standardized all premium Pro blocks and card container widths to 1280px on desktop, achieving pixel-perfect vertical alignment with the floating header.

= 2.0.0 =
* Performance: Compressed large preview image files (logo and layout screenshots) inside `assets/images/` to under 100 KB each to resolve WordPress Theme Check warnings.
* Fix: Solved muddy gray background overlays in the ROI calculator on the prismatic-light skin by applying bright translucent white card backgrounds and high-contrast dark slate typography.
* Responsive: Adjusted compare table "Get Started Today" button padding constraints, fixed timeline pointer alignments, made tab navigation stack at 100% width on mobile, and standardized block margins.
* Fix: Added overflow: hidden to prevent card scrollbars, centered tab buttons, and balanced card/column spacing.
* Compatibility: Fully compatible with the Bharat AI Marketing Pro Addon companion plugin (with premium skin swapping and onboarding settings dashboard).
* Fix: Resolved footer template validation error and extracted inline styles to external stylesheet.

= 1.1.3 =
* New: Added Brand Logo Slider pattern (bharat-ai-marketing/brand-logo-slider) featuring an infinite scrolling CSS marquee of client brand logos.
* Fix: Resolved mobile layout issues in the Hero Dashboard mockup by replacing hardcoded grid styles with the responsive `.bharat-mockup-stats` class.

= 1.1.2 =
* Fix: Synchronized home.html with front-page.html pattern structure to ensure consistent Live Previews on WordPress.org.
* Fix: Final audit of block template part names and pattern slugs for maximum compatibility.

= 1.1.1 =
* New: Added premium 404 template (templates/404.html) with futuristic AI theme.
* New: Updated FAQ to true accordion behavior — opening one item now automatically closes others.
* New: Updated Playground blueprint to ensure Live Previews correctly show v1.1.1 features.
* Fix: Standardized card gaps and side margins (2rem) across all grid sections.
* Fix: Cleaned up redundant old pattern files to avoid confusion in the block editor.

= 1.1.0 =
* New: Added Testimonials Grid pattern (bharat-ai-marketing/testimonials-grid) — 6 glassmorphic cards, star ratings with ARIA labels, gradient avatars, 3-col responsive grid.
* New: Added FAQ Accordion pattern (bharat-ai-marketing/faq-accordion) — native HTML details/summary, no JS, keyboard navigable, 6 items, purple-to-cyan gradient top rule on open.
* New: Added Stats Counter pattern (bharat-ai-marketing/stats-counter) — 4-col stats bar, gradient numbers (clamp 2.5rem–3.5rem), SVG icons, vertical dividers, CSS-only animation.
* New: Added Team Grid pattern (bharat-ai-marketing/team-grid) — 4-col portrait cards, gradient photo placeholder, name, role (cyan), bio, social icon links with ARIA labels.
* New: Added Blog Latest Posts pattern (bharat-ai-marketing/blog-latest-posts) — core/query block, 3 dynamic posts, category badges, featured image, excerpt, date meta, CTA button.
* Fix: Removed hardcoded nav ref ID from header.html — navigation block now auto-discovers the active menu instead of failing silently on fresh installs.
* Fix: Registered 'primary' nav menu location and added auto-setup function that creates and assigns Primary Menu on theme activation.

= 1.0.5 =
* New: Added premium WooCommerce styling for Shop, Single Product, Cart, and Checkout pages.
* Fix: Optimized top/bottom spacing for WooCommerce pages to prevent header overlapping.
* Fix: Styled WooCommerce headings and product cards with theme-consistent glassmorphism and gradients.
* Fix: Completely redesigned the mobile navigation overlay with premium glassmorphism and submenus.
* Fix: Resolved mobile toggle functionality and correctly integrated the dynamic WordPress menu.
* Fix: Centered the footer container to 1440px on desktop and optimized mobile column layouts.
* Fix: Added explicit close (X) button to mobile menu for improved user experience.
* Fix: Enforced strict body overflow-x hidden to eliminate horizontal scrolling on mobile browsers.
* Fix: Aligned header width with wide content (1440px).
* Fix: Adjusted mobile paddings and typography for better readability across all devices.

= 1.0.4 =
* Fix: Added home.html template so the landing page sections display correctly in the WordPress.org theme preview (wp-themes.com uses "latest posts" mode by default).
* Fix: Removed invalid block-themes tag from style.css and readme.txt.

= 1.0.3 =
* Fix: Rebuilt front-page.html to embed all 7 block patterns directly, resolving blank live preview on WordPress.org.
* New: Added assets/blueprints/blueprint.json for WordPress Playground live preview support.

= 1.0.2 =
* Compliance: Fixed theme.json CSS variable typo and alignment settings.
* Compliance: Updated theme tags and synchronized versioning.
* Compliance: Removed internal development files.

= 1.0.1 =
* Compliance: Added missing theme supports (post-thumbnails, automatic-feed-links, html5).
* Compliance: Moved inline scroll-to-top script to external file.
* Compliance: Removed manual demo importer UI in favor of automatic generation on activation.

= 1.0.0 =
* Initial release.

== Copyright and Licenses ==

Bharat AI Marketing WordPress Theme, (C) 2026 gohelkunjan.
Bharat AI Marketing is distributed under the terms of the GNU GPL.

This theme uses the system font stack (Inter, system-ui) and does not bundle any external font files.
All visual effects (glassmorphism, gradients, SVG icons) are CSS-only and created by the theme author.

Assets used in the screenshot:
The screenshot assets are created by the theme author and are distributed under the terms of the GNU GPL v2 or later.
