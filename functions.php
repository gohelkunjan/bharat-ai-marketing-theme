<?php
/**
 * Bharat AI Marketing functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Bharat_AI
 */

if ( ! function_exists( 'bharat_ai_support' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @return void
	 */
	function bharat_ai_support() {
		// Add support for core custom logo.
		add_theme_support(
			'custom-logo',
			array(
				'height'               => 100,
				'width'                => 400,
				'flex-height'          => true,
				'flex-width'           => true,
				'unlink-homepage-logo' => true,
			)
		);

		// Add support for full and wide align images.
		add_theme_support( 'align-wide' );
		
		// Add support for responsive embedded content.
		add_theme_support( 'responsive-embeds' );

		// Add support for core block visual styles.
		add_theme_support( 'wp-block-styles' );

		// Enqueue editor styles.
		add_editor_style( 'style.css' );

		// Make theme available for translation.
		load_theme_textdomain( 'bharat-ai-marketing', get_template_directory() . '/languages' );
		
		// Add support for post thumbnails.
		add_theme_support( 'post-thumbnails' );

		// Add support for automatic feed links.
		add_theme_support( 'automatic-feed-links' );

		// Add support for HTML5.
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Declare WooCommerce support.
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		// Register navigation menu location.
		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'bharat-ai-marketing' ),
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'bharat_ai_support' );

/**
 * Auto-create and assign a Primary Menu on theme activation.
 * Runs once per activation using a transient flag.
 *
 * @return void
 */
function bharat_ai_auto_setup_nav() {
	if ( get_transient( 'bharat_ai_nav_created' ) ) {
		return;
	}

	$menu_name     = __( 'Primary Menu', 'bharat-ai-marketing' );
	$menu_location = 'primary';

	// Check if a menu named "Primary Menu" already exists.
	$menu = get_term_by( 'name', $menu_name, 'nav_menu' );

	if ( ! $menu ) {
		// Create the classic nav menu.
		$menu_id = wp_create_nav_menu( $menu_name );

		if ( ! is_wp_error( $menu_id ) ) {
			// Add default Home link.
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'   => __( 'Home', 'bharat-ai-marketing' ),
					'menu-item-url'     => home_url( '/' ),
					'menu-item-status'  => 'publish',
					'menu-item-type'    => 'custom',
				)
			);

			// Add standard links.
			$default_items = array(
				array(
					'title' => __( 'Features', 'bharat-ai-marketing' ),
					'url'   => '#features',
				),
				array(
					'title' => __( 'Pricing', 'bharat-ai-marketing' ),
					'url'   => '#pricing',
				),
				array(
					'title' => __( 'Blog', 'bharat-ai-marketing' ),
					'url'   => home_url( '/blog/' ),
				),
				array(
					'title' => __( 'Contact', 'bharat-ai-marketing' ),
					'url'   => home_url( '/contact/' ),
				),
			);

			foreach ( $default_items as $item ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'  => $item['title'],
						'menu-item-url'    => $item['url'],
						'menu-item-status' => 'publish',
						'menu-item-type'   => 'custom',
					)
				);
			}

			// Assign this menu to the primary location.
			$locations = get_theme_mod( 'nav_menu_locations', array() );
			$locations[ $menu_location ] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	} else {
		// Menu exists — just make sure it's assigned to the primary location.
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		if ( empty( $locations[ $menu_location ] ) ) {
			$locations[ $menu_location ] = $menu->term_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	set_transient( 'bharat_ai_nav_created', true, YEAR_IN_SECONDS );
}
add_action( 'after_setup_theme', 'bharat_ai_auto_setup_nav' );

if ( ! function_exists( 'bharat_ai_register_patterns' ) ) :
	/**
	 * Register block pattern category and block styles.
	 *
	 * @return void
	 */
	function bharat_ai_register_patterns() {
		// Register block pattern category.
		register_block_pattern_category(
			'bharat-ai-marketing',
			array( 'label' => __( 'Bharat AI', 'bharat-ai-marketing' ) )
		);

		// Register a custom outline button block style.
		register_block_style(
			'core/button',
			array(
				'name'  => 'bharat-outline',
				'label' => __( 'Bharat Outline', 'bharat-ai-marketing' ),
			)
		);
	}
endif;
add_action( 'init', 'bharat_ai_register_patterns' );

if ( ! function_exists( 'bharat_ai_styles' ) ) :
	/**
	 * Enqueue styles.
	 *
	 * @return void
	 */
	function bharat_ai_styles() {
		// Register theme stylesheet.
		$theme_version = wp_get_theme()->get( 'Version' );

		$version_string = time(); // Dynamic timestamp cache buster to force browser loading our latest css changes
		wp_register_style(
			'bharat-ai-marketing-style',
			get_template_directory_uri() . '/style.css',
			array(),
			$version_string
		);

		wp_register_script(
			'bharat-ai-marketing-scroll-top',
			get_template_directory_uri() . '/assets/js/scroll-top.js',
			array(),
			$version_string,
			true
		);

		$diwali_enabled = (bool) get_option( 'bharat_ai_diwali_mode_enabled', 1 );
		if ( $diwali_enabled ) {
			wp_register_script(
				'bharat-ai-marketing-diwali',
				get_template_directory_uri() . '/assets/js/diwali-festive.js',
				array(),
				$version_string,
				true
			);

			wp_localize_script(
				'bharat-ai-marketing-diwali',
				'bharatDiwaliConfig',
				array(
					'enabled'     => true,
					'isFrontPage' => (bool) ( is_front_page() || is_home() ),
				)
			);

			wp_enqueue_script( 'bharat-ai-marketing-diwali' );
		}

		wp_enqueue_style( 'bharat-ai-marketing-style' );
		wp_enqueue_script( 'bharat-ai-marketing-scroll-top' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'bharat_ai_styles' );

/**
 * Enqueue Freemius Checkout JS only on the Bharat AI Theme dashboard page.
 * Keeps the admin inside WordPress during the entire purchase flow.
 *
 * @return void
 */
function bharat_ai_enqueue_freemius_checkout() {
	if ( ! isset( $_GET['page'] ) || 'bharat-ai-theme-dashboard' !== $_GET['page'] ) {
		return;
	}
	// Load official Freemius Checkout overlay SDK (external, PCI-compliant).
	wp_enqueue_script(
		'freemius-checkout',
		'https://checkout.freemius.com/checkout.min.js',
		array(),
		null,
		true
	);
	// After the SDK loads, initialise a reusable handler using the correct
	// Freemius API: FS.Checkout.configure() — NOT new FS.Checkout().
	// The handler is stored globally so the button onclick can call .open().
	$success_url = admin_url( 'themes.php?page=bharat-ai-theme-dashboard&bharat_pro_activated=1' );
	wp_add_inline_script(
		'freemius-checkout',
		'window.bharatFSHandler = null;
		function bharatInitFS() {
			if ( typeof FS !== "undefined" && FS.Checkout && FS.Checkout.configure ) {
				window.bharatFSHandler = FS.Checkout.configure({
					plugin_id  : 30430,
					plan_id    : 50001,
					name       : "Bharat AI Marketing Pro Addon",
					licenses   : 1,
					purchaseCompleted: function( response ) {
						window.location.href = "' . esc_js( $success_url ) . '";
					}
				});
			}
		}
		if ( document.readyState === "loading" ) {
			document.addEventListener( "DOMContentLoaded", bharatInitFS );
		} else {
			bharatInitFS();
		}',
		'after'
	);
}
add_action( 'admin_enqueue_scripts', 'bharat_ai_enqueue_freemius_checkout' );


if ( ! function_exists( 'bharat_ai_scroll_to_top' ) ) :
	/**
	 * Output the scroll-to-top button in the footer.
	 *
	 * @return void
	 */
	function bharat_ai_scroll_to_top() {
    ?>
    <button id="bharat-scroll-top" aria-label="<?php esc_attr_e( 'Scroll to top', 'bharat-ai-marketing' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
				<polyline points="18 15 12 9 6 15"></polyline>
			</svg>
		</button>
		<?php
	}
endif;
add_action( 'wp_footer', 'bharat_ai_scroll_to_top' );

/**
 * Add the 'blog' class to the body if the front page is set to show latest posts.
 * This ensures compliance with WordPress theme requirements for the blog index.
 */
function bharat_ai_body_classes( $classes ) {
	if ( is_home() ) {
		$classes[] = 'blog';
	}
	return $classes;
}
add_filter( 'body_class', 'bharat_ai_body_classes' );

/**
 * ============================================================================
 * PROMOTION & ONBOARDING DASHBOARD (Appearance > Bharat AI Theme)
 * ============================================================================
 */
function bharat_ai_theme_add_promo_menu() {
	// Only add this dashboard menu if the Pro plugin is NOT active to avoid redundancy.
	if ( ! defined( 'BHARAT_AI_PRO_VERSION' ) ) {
		add_submenu_page(
			'themes.php',
			__( 'Bharat AI Theme Dashboard', 'bharat-ai-marketing' ),
			__( 'Bharat AI Theme', 'bharat-ai-marketing' ),
			'manage_options',
			'bharat-ai-theme-dashboard',
			'bharat_ai_theme_promo_page_html'
		);
	}
}
add_action( 'admin_menu', 'bharat_ai_theme_add_promo_menu' );

/**
 * Save handler: promo bar enable/disable toggle.
 * Triggered by admin-post action bharat_ai_save_promo_toggle.
 */
function bharat_ai_save_promo_toggle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorised.', 'bharat-ai-marketing' ) );
	}
	check_admin_referer( 'bharat_ai_promo_toggle_nonce', 'bharat_ai_promo_nonce' );
	$enabled = ( ! empty( $_POST['bharat_ai_promo_bar_enabled'] ) && '1' === (string) $_POST['bharat_ai_promo_bar_enabled'] ) ? 1 : 0;
	update_option( 'bharat_ai_promo_bar_enabled', $enabled );
	wp_safe_redirect(
		add_query_arg(
			array( 'page' => 'bharat-ai-theme-dashboard', 'promo_saved' => '1' ),
			admin_url( 'themes.php' )
		)
	);
	exit;
}
add_action( 'admin_post_bharat_ai_save_promo_toggle', 'bharat_ai_save_promo_toggle' );

/**
 * AJAX Save handler: promo bar enable/disable toggle.
 * Hooked to wp_ajax_bharat_ai_save_promo_toggle.
 */
function bharat_ai_save_promo_toggle_ajax() {
	check_ajax_referer( 'bharat_ai_promo_toggle_nonce', 'bharat_ai_promo_nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Unauthorised.', 'bharat-ai-marketing' ) ) );
	}
	$enabled = ( ! empty( $_POST['bharat_ai_promo_bar_enabled'] ) && '1' === (string) $_POST['bharat_ai_promo_bar_enabled'] ) ? 1 : 0;
	update_option( 'bharat_ai_promo_bar_enabled', $enabled );
	wp_send_json_success( array(
		'message' => $enabled ? __( 'Sticky Promo Bar enabled.', 'bharat-ai-marketing' ) : __( 'Sticky Promo Bar disabled.', 'bharat-ai-marketing' ),
		'enabled' => $enabled
	) );
}
add_action( 'wp_ajax_bharat_ai_save_promo_toggle', 'bharat_ai_save_promo_toggle_ajax' );

/**
 * Save handler: Diwali Festive Mode toggle.
 * Triggered by admin-post action bharat_ai_save_diwali_toggle.
 */
function bharat_ai_save_diwali_toggle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorised.', 'bharat-ai-marketing' ) );
	}
	check_admin_referer( 'bharat_ai_diwali_toggle_nonce', 'bharat_ai_diwali_nonce' );
	$enabled = ( ! empty( $_POST['bharat_ai_diwali_mode_enabled'] ) && '1' === (string) $_POST['bharat_ai_diwali_mode_enabled'] ) ? 1 : 0;
	update_option( 'bharat_ai_diwali_mode_enabled', $enabled );
	wp_safe_redirect(
		add_query_arg(
			array( 'page' => 'bharat-ai-theme-dashboard', 'diwali_saved' => '1' ),
			admin_url( 'themes.php' )
		)
	);
	exit;
}
add_action( 'admin_post_bharat_ai_save_diwali_toggle', 'bharat_ai_save_diwali_toggle' );

/**
 * AJAX Save handler: Diwali Festive Mode toggle.
 * Hooked to wp_ajax_bharat_ai_save_diwali_toggle.
 */
function bharat_ai_save_diwali_toggle_ajax() {
	check_ajax_referer( 'bharat_ai_diwali_toggle_nonce', 'bharat_ai_diwali_nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Unauthorised.', 'bharat-ai-marketing' ) ) );
	}
	$enabled = ( ! empty( $_POST['bharat_ai_diwali_mode_enabled'] ) && '1' === (string) $_POST['bharat_ai_diwali_mode_enabled'] ) ? 1 : 0;
	update_option( 'bharat_ai_diwali_mode_enabled', $enabled );
	wp_send_json_success( array(
		'message' => $enabled ? __( 'Diwali Festival Mode enabled.', 'bharat-ai-marketing' ) : __( 'Diwali Festival Mode disabled.', 'bharat-ai-marketing' ),
		'enabled' => $enabled
	) );
}
add_action( 'wp_ajax_bharat_ai_save_diwali_toggle', 'bharat_ai_save_diwali_toggle_ajax' );

function bharat_ai_theme_promo_page_html() {
	$promo_enabled  = (bool) get_option( 'bharat_ai_promo_bar_enabled', 1 );
	$diwali_enabled = (bool) get_option( 'bharat_ai_diwali_mode_enabled', 1 );
	?>
	<div class="wrap" style="max-width: 100%; padding-right: 20px; box-sizing: border-box; margin-top: 20px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">

		<!-- ── Dynamic AJAX Notice Container ── -->
		<div id="bharat-promo-notice-container" style="margin-bottom: 18px; display: none; transition: opacity 0.3s ease;"></div>

		<!-- ── Settings Toggle Cards Grid ── -->
		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 16px; margin-bottom: 24px;">

			<!-- 1. Sticky Promo Bar Toggle Card -->
			<div style="background:#fff;padding:18px 24px;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,0.06);border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;gap:16px;box-sizing:border-box;">
				<div style="display:flex;align-items:center;gap:14px;min-width:0;flex:1;">
					<div id="bharat-toggle-icon-bg" style="width:44px;height:44px;background:<?php echo $promo_enabled ? 'linear-gradient(135deg,#7c3aed,#06b6d4)' : '#f1f5f9'; ?>;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background 0.3s;">
						<svg id="bharat-toggle-icon-svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="<?php echo $promo_enabled ? '#fff' : '#94a3b8'; ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
					</div>
					<div style="min-width:0;flex:1;">
						<div style="font-size:0.95rem;font-weight:700;color:#0f172a;">Sticky Promo Bar</div>
						<div id="bharat-promo-status-desc" style="font-size:0.8125rem;color:#64748b;margin-top:3px;">
							<?php if ( $promo_enabled ) : ?>
								<span style="color:#10b981;">●</span> <strong>Enabled</strong> — Visible to all site visitors
							<?php else : ?>
								<span style="color:#ef4444;">●</span> <strong>Disabled</strong> — Hidden from site visitors
							<?php endif; ?>
						</div>
					</div>
				</div>
				<form id="bharat-promo-toggle-form" method="post" style="display:flex;align-items:center;gap:12px;flex-shrink:0;margin:0;">
					<?php wp_nonce_field( 'bharat_ai_promo_toggle_nonce', 'bharat_ai_promo_nonce' ); ?>
					<label for="bharat-promo-toggle" style="display:flex;align-items:center;gap:10px;cursor:pointer;margin:0;">
						<div style="position:relative;width:52px;height:28px;">
							<input
								type="checkbox"
								id="bharat-promo-toggle"
								name="bharat_ai_promo_bar_enabled"
								value="1"
								<?php checked( $promo_enabled, true ); ?>
								style="opacity:0;width:0;height:0;position:absolute;"
								onchange="bharatTogglePromoBar(this)"
							/>
							<div id="bharat-toggle-track" style="
								width:52px;height:28px;border-radius:9999px;
								background:<?php echo $promo_enabled ? 'linear-gradient(90deg,#7c3aed,#06b6d4)' : '#cbd5e1'; ?>;
								position:relative;cursor:pointer;
								box-shadow:<?php echo $promo_enabled ? '0 0 0 3px rgba(124,58,237,0.18)' : 'none'; ?>;
								transition:background 0.25s ease,box-shadow 0.25s ease;
							">
								<div id="bharat-toggle-knob" style="
									position:absolute;top:3px;
									left:<?php echo $promo_enabled ? '27px' : '3px'; ?>;
									width:22px;height:22px;border-radius:50%;
									background:#fff;box-shadow:0 1px 4px rgba(0,0,0,0.2);
									transition:left 0.25s ease;
								"></div>
							</div>
						</div>
						<span id="bharat-toggle-status-label" style="font-size:0.875rem;font-weight:700;color:<?php echo $promo_enabled ? '#7c3aed' : '#94a3b8'; ?>;min-width:28px;"><?php echo $promo_enabled ? 'ON' : 'OFF'; ?></span>
					</label>
				</form>
			</div>

			<!-- 2. Indian Festival Diwali Mode Toggle Card -->
			<div style="background:#fff;padding:18px 24px;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,0.06);border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;gap:16px;box-sizing:border-box;">
				<div style="display:flex;align-items:center;gap:14px;min-width:0;flex:1;">
					<div id="bharat-diwali-icon-bg" style="width:44px;height:44px;background:<?php echo $diwali_enabled ? 'linear-gradient(135deg,#f59e0b,#ea580c)' : '#f1f5f9'; ?>;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background 0.3s;font-size:22px;">
						🪔
					</div>
					<div style="min-width:0;flex:1;">
						<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
							<span style="font-size:0.95rem;font-weight:700;color:#0f172a;">Indian Festival Diwali Mode</span>
							<span style="background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.4);color:#b45309;font-size:0.7rem;font-weight:700;padding:2px 8px;border-radius:9999px;">Festive Edition</span>
						</div>
						<div id="bharat-diwali-status-desc" style="font-size:0.8125rem;color:#64748b;margin-top:3px;line-height:1.4;">
							<?php if ( $diwali_enabled ) : ?>
								<span style="color:#10b981;">●</span> <strong>Active</strong> — Diyas, fire rockets, flower pots, and ground spinner fireworks are visible.
							<?php else : ?>
								<span style="color:#ef4444;">●</span> <strong>Inactive</strong> — Standard theme view
							<?php endif; ?>
						</div>
						<div style="display:flex;gap:6px;margin-top:6px;flex-wrap:wrap;">
							<span style="font-size:0.7rem;background:#f8fafc;border:1px solid #e2e8f0;color:#475569;padding:2px 6px;border-radius:4px;">🪔 Dipak (Diyas)</span>
							<span style="font-size:0.7rem;background:#f8fafc;border:1px solid #e2e8f0;color:#475569;padding:2px 6px;border-radius:4px;">🚀 Fire Rockets</span>
							<span style="font-size:0.7rem;background:#f8fafc;border:1px solid #e2e8f0;color:#475569;padding:2px 6px;border-radius:4px;">🎆 Flower Pot (Anar)</span>
							<span style="font-size:0.7rem;background:#f8fafc;border:1px solid #e2e8f0;color:#475569;padding:2px 6px;border-radius:4px;">🌀 Chakedi (Chakri)</span>
						</div>
					</div>
				</div>
				<form id="bharat-diwali-toggle-form" method="post" style="display:flex;align-items:center;gap:12px;flex-shrink:0;margin:0;">
					<?php wp_nonce_field( 'bharat_ai_diwali_toggle_nonce', 'bharat_ai_diwali_nonce' ); ?>
					<label for="bharat-diwali-toggle" style="display:flex;align-items:center;gap:10px;cursor:pointer;margin:0;">
						<div style="position:relative;width:52px;height:28px;">
							<input
								type="checkbox"
								id="bharat-diwali-toggle"
								name="bharat_ai_diwali_mode_enabled"
								value="1"
								<?php checked( $diwali_enabled, true ); ?>
								style="opacity:0;width:0;height:0;position:absolute;"
								onchange="bharatToggleDiwaliMode(this)"
							/>
							<div id="bharat-diwali-toggle-track" style="
								width:52px;height:28px;border-radius:9999px;
								background:<?php echo $diwali_enabled ? 'linear-gradient(90deg,#f59e0b,#ea580c)' : '#cbd5e1'; ?>;
								position:relative;cursor:pointer;
								box-shadow:<?php echo $diwali_enabled ? '0 0 0 3px rgba(245,158,11,0.2)' : 'none'; ?>;
								transition:background 0.25s ease,box-shadow 0.25s ease;
							">
								<div id="bharat-diwali-toggle-knob" style="
									position:absolute;top:3px;
									left:<?php echo $diwali_enabled ? '27px' : '3px'; ?>;
									width:22px;height:22px;border-radius:50%;
									background:#fff;box-shadow:0 1px 4px rgba(0,0,0,0.2);
									transition:left 0.25s ease;
								"></div>
							</div>
						</div>
						<span id="bharat-diwali-toggle-status-label" style="font-size:0.875rem;font-weight:700;color:<?php echo $diwali_enabled ? '#ea580c' : '#94a3b8'; ?>;min-width:28px;"><?php echo $diwali_enabled ? 'ON' : 'OFF'; ?></span>
					</label>
				</form>
			</div>

		</div>
		<!-- /Settings Toggle Cards Grid -->

		<script>
		function bharatShowNotice(message, isSuccess) {
			const container = document.getElementById('bharat-promo-notice-container');
			if (!container) return;
			const borderCol = isSuccess ? '#10b981' : '#ef4444';
			container.innerHTML = `
				<div class="notice notice-success is-dismissible" style="margin: 0; border-radius: 8px; border-left-color: ${borderCol}; display: flex; align-items: center; justify-content: space-between; padding: 12px 18px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: #fff; border: 1px solid #e2e8f0; border-left-width: 4px;">
					<p style="margin: 0; font-weight: 600; color: #1e293b;">✨ ${message}</p>
					<button type="button" class="notice-dismiss" style="position: static; padding: 0; background: none; border: none; cursor: pointer; color: #94a3b8;" onclick="document.getElementById('bharat-promo-notice-container').style.display='none';">
						<span class="screen-reader-text">Dismiss this notice.</span>
					</button>
				</div>
			`;
			container.style.display = 'block';
			container.style.opacity = '1';
			setTimeout(() => {
				container.style.opacity = '0';
				setTimeout(() => {
					if (container.style.opacity === '0') container.style.display = 'none';
				}, 300);
			}, 4000);
		}

		function bharatTogglePromoBar(checkbox) {
			const isChecked = checkbox.checked;
			const form = checkbox.form;
			const toggleTrack = document.getElementById('bharat-toggle-track');
			const toggleKnob = document.getElementById('bharat-toggle-knob');
			const toggleLabel = document.getElementById('bharat-toggle-status-label');
			const toggleIconBg = document.getElementById('bharat-toggle-icon-bg');
			const toggleIconSvg = document.getElementById('bharat-toggle-icon-svg');
			const statusDesc = document.getElementById('bharat-promo-status-desc');

			if (isChecked) {
				toggleTrack.style.background = 'linear-gradient(90deg,#7c3aed,#06b6d4)';
				toggleTrack.style.boxShadow = '0 0 0 3px rgba(124,58,237,0.18)';
				toggleKnob.style.left = '27px';
				toggleLabel.textContent = 'ON';
				toggleLabel.style.color = '#7c3aed';
				if (toggleIconBg) toggleIconBg.style.background = 'linear-gradient(135deg,#7c3aed,#06b6d4)';
				if (toggleIconSvg) toggleIconSvg.setAttribute('stroke', '#fff');
				if (statusDesc) statusDesc.innerHTML = '<span style="color:#10b981;">●</span> <strong>Enabled</strong> — Visible to all site visitors';
			} else {
				toggleTrack.style.background = '#cbd5e1';
				toggleTrack.style.boxShadow = 'none';
				toggleKnob.style.left = '3px';
				toggleLabel.textContent = 'OFF';
				toggleLabel.style.color = '#94a3b8';
				if (toggleIconBg) toggleIconBg.style.background = '#f1f5f9';
				if (toggleIconSvg) toggleIconSvg.setAttribute('stroke', '#94a3b8');
				if (statusDesc) statusDesc.innerHTML = '<span style="color:#ef4444;">●</span> <strong>Disabled</strong> — Hidden from site visitors';
			}

			const formData = new FormData();
			formData.append('action', 'bharat_ai_save_promo_toggle');
			formData.append('bharat_ai_promo_nonce', form.querySelector('[name="bharat_ai_promo_nonce"]').value);
			formData.append('bharat_ai_promo_bar_enabled', isChecked ? '1' : '0');

			fetch(ajaxurl, { method: 'POST', body: formData })
				.then(r => r.json())
				.then(data => {
					if (data.success) {
						bharatShowNotice(data.data.message, true);
					} else {
						alert(data.data.message || 'Error saving settings.');
					}
				})
				.catch(err => console.error('AJAX Error:', err));
		}

		function bharatToggleDiwaliMode(checkbox) {
			const isChecked = checkbox.checked;
			const form = checkbox.form;
			const toggleTrack = document.getElementById('bharat-diwali-toggle-track');
			const toggleKnob = document.getElementById('bharat-diwali-toggle-knob');
			const toggleLabel = document.getElementById('bharat-diwali-toggle-status-label');
			const toggleIconBg = document.getElementById('bharat-diwali-icon-bg');
			const statusDesc = document.getElementById('bharat-diwali-status-desc');

			if (isChecked) {
				toggleTrack.style.background = 'linear-gradient(90deg,#f59e0b,#ea580c)';
				toggleTrack.style.boxShadow = '0 0 0 3px rgba(245,158,11,0.2)';
				toggleKnob.style.left = '27px';
				toggleLabel.textContent = 'ON';
				toggleLabel.style.color = '#ea580c';
				if (toggleIconBg) toggleIconBg.style.background = 'linear-gradient(135deg,#f59e0b,#ea580c)';
				if (statusDesc) statusDesc.innerHTML = '<span style="color:#10b981;">●</span> <strong>Active</strong> — Diyas, fire rockets, flower pots, and ground spinner fireworks are visible.';
			} else {
				toggleTrack.style.background = '#cbd5e1';
				toggleTrack.style.boxShadow = 'none';
				toggleKnob.style.left = '3px';
				toggleLabel.textContent = 'OFF';
				toggleLabel.style.color = '#94a3b8';
				if (toggleIconBg) toggleIconBg.style.background = '#f1f5f9';
				if (statusDesc) statusDesc.innerHTML = '<span style="color:#ef4444;">●</span> <strong>Inactive</strong> — Standard theme view';
			}

			// Also sync localStorage so preview matches immediately
			localStorage.setItem('bharat_diwali_mode', isChecked ? '1' : '0');

			const formData = new FormData();
			formData.append('action', 'bharat_ai_save_diwali_toggle');
			formData.append('bharat_ai_diwali_nonce', form.querySelector('[name="bharat_ai_diwali_nonce"]').value);
			formData.append('bharat_ai_diwali_mode_enabled', isChecked ? '1' : '0');

			fetch(ajaxurl, { method: 'POST', body: formData })
				.then(r => r.json())
				.then(data => {
					if (data.success) {
						bharatShowNotice(data.data.message, true);
					} else {
						alert(data.data.message || 'Error saving settings.');
					}
				})
				.catch(err => console.error('AJAX Error:', err));
		}
		</script>

		<!-- Header Banner -->
		<div style="background: linear-gradient(135deg, #1e0b36 0%, #050b1a 100%); padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.25); color: #fff; position: relative; overflow: hidden; margin-bottom: 30px;">
			<div style="position: relative; z-index: 2;">
				<span style="background: rgba(0, 242, 255, 0.1); border: 1px solid rgba(0, 242, 255, 0.3); color: #00f0ff; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Active Installation: v<?php echo esc_html( wp_get_theme()->get( 'Version' ) ); ?></span>
				<h1 style="color: #fff; font-size: 2.5rem; margin: 15px 0 10px 0; font-weight: 800; letter-spacing: -0.5px;">Welcome to Bharat AI Marketing!</h1>
				<p style="font-size: 1.15rem; color: #a2b4cc; line-height: 1.6; max-width: 100%; margin: 0 0 20px 0;">
					Thank you for using Bharat AI Marketing! You are part of our growing community of 100+ active installs. Ready to take your site aesthetics and conversions to the next level?
				</p>
				<a href="https://wordpress.org/themes/bharat-ai-marketing/" target="_blank" class="button button-primary" style="background: #00f2ff; border-color: #00f2ff; color: #050B14; font-weight: 700; padding: 6px 20px; font-size: 0.95rem; height: auto; border-radius: 6px; box-shadow: 0 4px 15px rgba(0, 242, 255, 0.3); text-shadow: none;">Leave a Review ★★★★★</a>
			</div>
			<!-- Design backdrop glows -->
			<div style="position: absolute; right: -50px; top: -50px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(139, 92, 246, 0.2) 0%, rgba(0,0,0,0) 70%); border-radius: 50%;"></div>
		</div>

		<!-- Pro Features Grid -->
		<div style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
			<h2 style="font-size: 1.6rem; color: #0f172a; margin-top: 0; margin-bottom: 10px; font-weight: 700;">Supercharge with Bharat AI Pro Addon</h2>
			<p style="color: #64748b; font-size: 1rem; margin-bottom: 25px;">Unlock high-conversion Gutenberg elements and dynamic, 1-click global styling skins tailored for SaaS platforms and marketing desks.</p>

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(265px, 1fr)); gap: 20px;">
				<div style="border: 1px solid #f1f5f9; border-radius: 8px; padding: 20px; background: #fafbfe; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="font-size: 1.5rem; display: block; margin-bottom: 10px;">🎨</span>
						<strong style="color: #0f172a; font-size: 1.05rem; display: block; margin-bottom: 5px;">8 Premium Global Style Variations</strong>
						<span style="color: #475569; font-size: 0.9rem; line-height: 1.5; display: block;">
							Instantly transform your entire site skin with custom presets: Luxury Obsidian Gold, Midnight Emerald, Neon Cyberpunk, Slate Tech, Royal Amethyst, Electric Amber, and a pristine Light Mode.
						</span>
					</div>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/style_variations_preview.png?v=2.0.0' ); ?>" style="width: 100%; border-radius: 6px; margin-top: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);" alt="Global Style Variations Preview" />
				</div>
				
				<div style="border: 1px solid #f1f5f9; border-radius: 8px; padding: 20px; background: #fafbfe; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="font-size: 1.5rem; display: block; margin-bottom: 10px;">🎚️</span>
						<strong style="color: #0f172a; font-size: 1.05rem; display: block; margin-bottom: 5px;">Interactive ROI Pricing Slider</strong>
						<span style="color: #475569; font-size: 0.9rem; line-height: 1.5; display: block;">
							Let visitors slide to select custom limits and dynamically calculate system costs and net cost-savings on-screen.
						</span>
					</div>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/roi_calculator_preview.png?v=2.0.0' ); ?>" style="width: 100%; border-radius: 6px; margin-top: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);" alt="ROI Calculator Preview" />
				</div>

				<div style="border: 1px solid #f1f5f9; border-radius: 8px; padding: 20px; background: #fafbfe; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="font-size: 1.5rem; display: block; margin-bottom: 10px;">💬</span>
						<strong style="color: #0f172a; font-size: 1.05rem; display: block; margin-bottom: 5px;">Interactive AI Chatbot Mockups</strong>
						<span style="color: #475569; font-size: 0.9rem; line-height: 1.5; display: block;">
							Stunning glassmorphic chatbot frame that automatically types simulated customer query interactions.
						</span>
					</div>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/chatbot_preview.png?v=2.0.0' ); ?>" style="width: 100%; border-radius: 6px; margin-top: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);" alt="Chatbot Mockup Preview" />
				</div>

				<div style="border: 1px solid #f1f5f9; border-radius: 8px; padding: 20px; background: #fafbfe; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="font-size: 1.5rem; display: block; margin-bottom: 10px;">📈</span>
						<strong style="color: #0f172a; font-size: 1.05rem; display: block; margin-bottom: 5px;">Roadmap Timelines & Tab Showcases</strong>
						<span style="color: #475569; font-size: 0.9rem; line-height: 1.5; display: block;">
							Sophisticated modular elements like horizontal/vertical timelines with glowing connecting lines, and tabbed showcases.
						</span>
					</div>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/features_showcase_preview.png?v=2.0.0' ); ?>" style="width: 100%; border-radius: 6px; margin-top: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);" alt="Roadmap & Tabs Preview" />
				</div>

				<div style="border: 1px solid #f1f5f9; border-radius: 8px; padding: 20px; background: #fafbfe; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="font-size: 1.5rem; display: block; margin-bottom: 10px;">✍️</span>
						<strong style="color: #0f172a; font-size: 1.05rem; display: block; margin-bottom: 5px;">Typing Auto-Writer Headlines</strong>
						<span style="color: #475569; font-size: 0.9rem; line-height: 1.5; display: block;">
							Futuristic header layouts incorporating a dynamic typewriter auto-writer effect that highlights changing key features.
						</span>
					</div>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/typing_headline_preview.png?v=2.0.0' ); ?>" style="width: 100%; border-radius: 6px; margin-top: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);" alt="Typing Auto-Writer Headline Preview" />
				</div>

				<div style="border: 1px solid #f1f5f9; border-radius: 8px; padding: 20px; background: #fafbfe; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="font-size: 1.5rem; display: block; margin-bottom: 10px;">📊</span>
						<strong style="color: #0f172a; font-size: 1.05rem; display: block; margin-bottom: 5px;">SaaS Feature Comparison Matrix</strong>
						<span style="color: #475569; font-size: 0.9rem; line-height: 1.5; display: block;">
							A clean, responsive matrix table comparing capabilities and custom tiers to simplify checkout decisions.
						</span>
					</div>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/feature_matrix_preview.png?v=2.0.0' ); ?>" style="width: 100%; border-radius: 6px; margin-top: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);" alt="SaaS Feature Comparison Matrix Preview" />
				</div>

				<div style="border: 1px solid #f1f5f9; border-radius: 8px; padding: 20px; background: #fafbfe; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="font-size: 1.5rem; display: block; margin-bottom: 10px;">🚀</span>
						<strong style="color: #0f172a; font-size: 1.05rem; display: block; margin-bottom: 5px;"><?php esc_html_e( 'Complex SaaS Hero Dashboard', 'bharat-ai-marketing' ); ?></strong>
						<span style="color: #475569; font-size: 0.9rem; line-height: 1.5; display: block;">
							<?php esc_html_e( 'High-conversion SaaS hero dashboard mockup featuring real-time marketing KPI metrics, interactive charts, conversion trends, and neon glassmorphism.', 'bharat-ai-marketing' ); ?>
						</span>
					</div>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/complex_hero_dashboard_preview.png?v=2.0.0' ); ?>" style="width: 100%; border-radius: 6px; margin-top: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);" alt="<?php esc_attr_e( 'Complex SaaS Hero Dashboard Preview', 'bharat-ai-marketing' ); ?>" />
				</div>

				<div style="border: 1px solid #f1f5f9; border-radius: 8px; padding: 20px; background: #fafbfe; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="font-size: 1.5rem; display: block; margin-bottom: 10px;">🎁</span>
						<strong style="color: #0f172a; font-size: 1.05rem; display: block; margin-bottom: 5px;"><?php esc_html_e( 'Festive Deals Pricing Cards', 'bharat-ai-marketing' ); ?></strong>
						<span style="color: #475569; font-size: 0.9rem; line-height: 1.5; display: block;">
							<?php esc_html_e( 'Festive discount deal cards with dark-mode neon border glows, strike-through original pricing, holiday urgency badges, and high-impact feature lists.', 'bharat-ai-marketing' ); ?>
						</span>
					</div>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/festive_deal_cards_preview.png?v=2.0.0' ); ?>" style="width: 100%; border-radius: 6px; margin-top: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);" alt="<?php esc_attr_e( 'Festive Deals Pricing Cards Preview', 'bharat-ai-marketing' ); ?>" />
				</div>

				<div style="border: 1px solid #f1f5f9; border-radius: 8px; padding: 20px; background: #fafbfe; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="font-size: 1.5rem; display: block; margin-bottom: 10px;">⚡</span>
						<strong style="color: #0f172a; font-size: 1.05rem; display: block; margin-bottom: 5px;"><?php esc_html_e( 'Festive Seasonal Flash Sale Hero', 'bharat-ai-marketing' ); ?></strong>
						<span style="color: #475569; font-size: 0.9rem; line-height: 1.5; display: block;">
							<?php esc_html_e( 'Urgency-driving seasonal flash sale hero equipped with a live real-time countdown timer, 1-click copy coupon code badge, and celebratory sparkles.', 'bharat-ai-marketing' ); ?>
						</span>
					</div>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/festive_flash_sale_preview.png?v=2.0.0' ); ?>" style="width: 100%; border-radius: 6px; margin-top: 15px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);" alt="<?php esc_attr_e( 'Festive Seasonal Flash Sale Hero Preview', 'bharat-ai-marketing' ); ?>" />
				</div>
			</div>

			<div style="margin-top: 30px; margin-bottom: 25px; border-top: 1px solid #f1f5f9; padding-top: 25px; text-align: center;">
				<!-- Mega Freedom Sale Image Banner -->
				<?php /* $promo_link = get_option( 'bharat_ai_pro_checkout_url', 'https://checkout.freemius.com/widget/30430/plan/50001/' ); ?>
				
				<a href="<?php echo esc_url( $promo_link ); ?>" target="_blank" style="display: block; max-width: 850px; margin: 0 auto 25px auto; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.12); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.12)';">
					<!-- Note: Upload your beautiful Independence Day graphic to the assets/images/ folder and name it '15-august-sale.jpg' -->
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/15-august-sale.jpg' ); ?>" alt="15 August Independence Day Sale" style="width: 100%; height: auto; display: block; object-fit: cover;" />
				</a>
				<?php */ ?>
			</div>
		</div>

		<?php
		// --- Onboarding Checklist ---
		$user_id         = get_current_user_id();
		$checklist_state = get_user_meta( $user_id, 'bharat_ai_onboarding', true );
		if ( ! is_array( $checklist_state ) ) {
		    $checklist_state = array();
		}
		$has_logo  = (bool) get_theme_mod( 'custom_logo' );
		$steps = array(
		    'activated'   => array( 'label' => __( 'Theme Activated', 'bharat-ai-marketing' ),          'done' => true,  'link' => '' ),
		    'logo'        => array( 'label' => __( 'Upload Your Logo', 'bharat-ai-marketing' ),           'done' => $has_logo, 'link' => admin_url( 'customize.php?autofocus[section]=title_tagline' ) ),
		    'site_editor' => array( 'label' => __( 'Explore the Site Editor', 'bharat-ai-marketing' ),   'done' => isset( $checklist_state['site_editor'] ), 'link' => admin_url( 'site-editor.php?postType=wp_template' ) ),
		    'pattern'     => array( 'label' => __( 'Add a Block Pattern to a Page', 'bharat-ai-marketing' ), 'done' => isset( $checklist_state['pattern'] ), 'link' => admin_url( 'post-new.php?post_type=page' ) ),
		    'upgrade'     => array( 'label' => __( 'Upgrade to Pro Addon', 'bharat-ai-marketing' ),      'done' => defined( 'BHARAT_AI_PRO_VERSION' ), 'link' => esc_url( get_option( 'bharat_ai_pro_checkout_url', 'https://checkout.freemius.com/widget/30430/plan/50001/' ) ) ),
		);
		$done_count  = count( array_filter( array_column( $steps, 'done' ) ) );
		$total_count = count( $steps );
		$pct         = (int) round( ( $done_count / $total_count ) * 100 );
		?>
		<div style="background:#fff;padding:30px;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,0.05);border:1px solid #e2e8f0;margin-bottom:30px;">
		    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
		        <h2 style="font-size:1.3rem;color:#0f172a;margin:0;font-weight:700;">🚀 <?php esc_html_e( 'Getting Started Checklist', 'bharat-ai-marketing' ); ?></h2>
		        <span style="font-size:0.875rem;color:#64748b;"><?php printf( esc_html__( '%1$d of %2$d complete', 'bharat-ai-marketing' ), $done_count, $total_count ); ?></span>
		    </div>
		    <!-- Progress bar -->
		    <div style="background:#f1f5f9;border-radius:9999px;height:6px;margin-bottom:22px;overflow:hidden;">
		        <div style="background:linear-gradient(90deg,#7c3aed,#06b6d4);height:100%;width:<?php echo $pct; ?>%;border-radius:9999px;transition:width 0.4s ease;"></div>
		    </div>
		    <!-- Steps -->
		    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px;">
		    <?php foreach ( $steps as $key => $step ) : ?>
		        <li style="display:flex;align-items:center;gap:12px;padding:12px 14px;background:<?php echo $step['done'] ? '#f0fdf4' : '#fafbfe'; ?>;border:1px solid <?php echo $step['done'] ? '#bbf7d0' : '#f1f5f9'; ?>;border-radius:8px;">
		            <span style="width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:0.8rem;font-weight:700;
		                background:<?php echo $step['done'] ? '#22c55e' : '#e2e8f0'; ?>;color:<?php echo $step['done'] ? '#fff' : '#94a3b8'; ?>;">
		                <?php echo $step['done'] ? '✓' : '○'; ?>
		            </span>
		            <span style="flex:1;font-size:0.9375rem;color:<?php echo $step['done'] ? '#15803d' : '#0f172a'; ?>;font-weight:<?php echo $step['done'] ? '500' : '400'; ?>;">
		                <?php echo esc_html( $step['label'] ); ?>
		            </span>
		            <?php if ( ! $step['done'] && ! empty( $step['link'] ) ) : ?>
		                <a href="<?php echo esc_url( $step['link'] ); ?>" style="font-size:0.8125rem;color:#7c3aed;font-weight:600;text-decoration:none;">Go →</a>
		            <?php endif; ?>
		        </li>
		    <?php endforeach; ?>
		    </ul>
		</div>

	</div>
	<?php
}

/**
 * ============================================================================
 * DEFAULT SITE LOGO FALLBACK TO PREMIUM GENERATED LOGO
 * ============================================================================
 * 
 * Automatically serves the high-resolution generated premium logo if the admin
 * has not yet uploaded a custom logo via the database customize settings.
 */
add_filter( 'get_custom_logo', 'bharat_ai_default_logo_fallback', 10, 1 );
function bharat_ai_default_logo_fallback( $html ) {
	if ( empty( $html ) ) {
		$logo_url = get_template_directory_uri() . '/assets/images/logo.png';
		$html = sprintf(
			'<a href="%1$s" class="custom-logo-link" rel="home"><img src="%2$s" class="custom-logo" alt="%3$s" /></a>',
			esc_url( home_url( '/' ) ),
			esc_url( $logo_url ),
			esc_attr( get_bloginfo( 'name' ) )
		);
	}
	return $html;
}

add_filter( 'render_block', 'bharat_ai_default_site_logo_block_render', 10, 2 );
function bharat_ai_default_site_logo_block_render( $block_content, $block ) {
	if ( 'core/site-logo' === $block['name'] && ( empty( $block_content ) || ! strpos( $block_content, 'src=' ) ) ) {
		$logo_url = get_template_directory_uri() . '/assets/images/logo.png';
		return sprintf(
			'<div class="wp-block-site-logo"><a href="%1$s" class="custom-logo-link" rel="home"><img src="%2$s" class="custom-logo" alt="%3$s" /></a></div>',
			esc_url( home_url( '/' ) ),
			esc_url( $logo_url ),
			esc_attr( get_bloginfo( 'name' ) )
		);
	}
	return $block_content;
}

/**
 * ============================================================================
 * WP ADMIN TOP PROMO BANNER FOR BHARAT AI PRO
 * ============================================================================
 */
function bharat_ai_dismiss_promo_notice() {
	if ( isset( $_GET['bharat_ai_dismiss_promo'] ) && check_admin_referer( 'bharat_ai_dismiss_promo_nonce' ) ) {
		// Set cookie for 1 year (365 days)
		setcookie( 'bharat_ai_promo_dismissed', '1', time() + YEAR_IN_SECONDS, '/' );
		wp_safe_redirect( remove_query_arg( array( 'bharat_ai_dismiss_promo', '_wpnonce' ) ) );
		exit;
	}
}
add_action( 'admin_init', 'bharat_ai_dismiss_promo_notice' );

function bharat_ai_show_promo_notice() {
	// Only show if the Pro plugin is NOT active
	if ( defined( 'BHARAT_AI_PRO_VERSION' ) ) {
		return;
	}

	// Do not show on the theme dashboard page to avoid layout duplication
	if ( isset( $_GET['page'] ) && 'bharat-ai-theme-dashboard' === $_GET['page'] ) {
		return;
	}

	// Check if user has dismissed the promo notice via cookie
	if ( isset( $_COOKIE['bharat_ai_promo_dismissed'] ) && '1' === $_COOKIE['bharat_ai_promo_dismissed'] ) {
		return;
	}

	$checkout_url = 'https://checkout.freemius.com/widget/30430/plan/50001/';
	$dismiss_url = wp_nonce_url( add_query_arg( 'bharat_ai_dismiss_promo', '1' ), 'bharat_ai_dismiss_promo_nonce' );
	?>
	<div style="background: linear-gradient(135deg, #ff9933 0%, #ffffff 50%, #138808 100%); padding: 3px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); margin: 20px 20px 10px 0; position: relative; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
		<div style="background: #fff; border-radius: 10px; padding: 25px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; position: relative; overflow: hidden;">
			<!-- Ashoka Chakra background accent -->
			<svg style="position: absolute; right: -30px; bottom: -60px; opacity: 0.05; width: 280px; height: 280px;" viewBox="0 0 100 100">
				<circle cx="50" cy="50" r="45" stroke="#000080" stroke-width="2" fill="none"/>
				<circle cx="50" cy="50" r="8" fill="#000080"/>
				<g stroke="#000080" stroke-width="1.5">
					<line x1="50" y1="50" x2="50" y2="5"/> <line x1="50" y1="50" x2="50" y2="95"/>
					<line x1="50" y1="50" x2="5" y2="50"/> <line x1="50" y1="50" x2="95" y2="50"/>
					<line x1="50" y1="50" x2="18.18" y2="18.18"/> <line x1="50" y1="50" x2="81.82" y2="81.82"/>
					<line x1="50" y1="50" x2="18.18" y2="81.82"/> <line x1="50" y1="50" x2="81.82" y2="18.18"/>
					<line x1="50" y1="50" x2="27.5" y2="11.0"/> <line x1="50" y1="50" x2="72.5" y2="89.0"/>
					<line x1="50" y1="50" x2="11.0" y2="27.5"/> <line x1="50" y1="50" x2="89.0" y2="72.5"/>
					<line x1="50" y1="50" x2="72.5" y2="11.0"/> <line x1="50" y1="50" x2="27.5" y2="89.0"/>
					<line x1="50" y1="50" x2="89.0" y2="27.5"/> <line x1="50" y1="50" x2="11.0" y2="72.5"/>
				</g>
			</svg>
			
			<div style="max-width: 680px; position: relative; z-index: 2;">
				<span style="background: #f97316; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; display: inline-block; margin-bottom: 8px; box-shadow: 0 2px 10px rgba(249,115,22,0.3);">🇮🇳 15 August Special Offer</span>
				<h2 style="color: #0f172a; font-size: 1.6rem; margin: 0 0 8px 0; font-weight: 800; letter-spacing: -0.5px; line-height: 1.2;">Supercharge Your Site with Bharat AI Pro Addon</h2>
				<p style="font-size: 0.95rem; color: #475569; line-height: 1.5; margin: 0;">
					<strong style="color: #16a34a; font-size: 1rem;">⭐⭐⭐⭐⭐ Trusted by 200+ Websites!</strong><br>
					Unlock 8 premium style variations, interactive ROI calculator slider, type-headline writing effect, responsive timeline maps, and secure AI live chat support!
				</p>
			</div>
			<div style="display: flex; align-items: center; gap: 15px; position: relative; z-index: 2;">
				<a href="<?php echo esc_url( $checkout_url ); ?>" target="_blank" style="background: #16a34a; color: #fff; font-weight: 800; padding: 12px 24px; font-size: 1rem; border-radius: 8px; box-shadow: 0 4px 15px rgba(22,163,74,0.4); text-decoration: none; display: inline-block; border: 2px solid #15803d; transition: transform 0.2s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">Claim Offer — $19/year</a>
				<a href="<?php echo esc_url( $dismiss_url ); ?>" style="color: #64748b; font-size: 0.9rem; font-weight: 600; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#0f172a'" onmouseout="this.style.color='#64748b'">Dismiss</a>
			</div>
		</div>
	</div>
	<?php
}
// add_action( 'admin_notices', 'bharat_ai_show_promo_notice' );

/**
 * Redesigned Sticky Top Promo Bar (Standard & Diwali Editions).
 * Shown above the header on the frontend.
 * Dismissed via JS localStorage; hidden when Pro is active.
 */
function bharat_ai_sticky_promo_bar() {
    if ( defined( 'BHARAT_AI_PRO_VERSION' ) ) {
        return;
    }
    // Respect the admin Enable/Disable toggle — default ON (1).
    if ( ! get_option( 'bharat_ai_promo_bar_enabled', 1 ) ) {
        return;
    }
    $checkout_url   = get_option( 'bharat_ai_pro_checkout_url', 'https://checkout.freemius.com/widget/30430/plan/50001/' );
    $diwali_enabled = (bool) get_option( 'bharat_ai_diwali_mode_enabled', 1 );
    ?>
    <div id="bharat-promo-bar" class="<?php echo $diwali_enabled ? 'bharat-promo-bar--diwali' : ''; ?>" role="banner" aria-label="<?php esc_attr_e( 'Promotional offer', 'bharat-ai-marketing' ); ?>" style="display:none;">
        <!-- Moving Shimmer Beam -->
        <div class="bharat-promo-bar__shimmer" aria-hidden="true"></div>

        <div class="bharat-promo-bar__inner">
            <!-- Left: Pulsing Badge -->
            <div class="bharat-promo-bar__badge-wrapper">
                <span class="bharat-promo-bar__badge">
                    <span class="bharat-promo-bar__badge-dot"></span>
                    <span class="bharat-promo-bar__badge-text"><?php echo $diwali_enabled ? '🪔 DIWALI SPECIAL' : '⚡ LIMITED OFFER'; ?></span>
                </span>
            </div>

            <!-- Center: Rotating Social Proof Ticker + Countdown Timer -->
            <div class="bharat-promo-bar__center">
                <div class="bharat-promo-bar__ticker-wrap">
                    <span id="bharat-promo-ticker" class="bharat-promo-bar__ticker">
                        <?php if ( $diwali_enabled ) : ?>
                            🪔 <strong>Happy Diwali Sale:</strong> Flat 50% OFF Pro Addon — Light Up Your Business!
                        <?php else : ?>
                            🎉 <strong>7-Day Money-Back Guarantee</strong> — 100% Risk-Free Trial
                        <?php endif; ?>
                    </span>
                </div>

                <div class="bharat-promo-bar__countdown" id="bharat-promo-countdown" title="<?php esc_attr_e( 'Limited time discount offer', 'bharat-ai-marketing' ); ?>">
                    <span class="bharat-promo-bar__countdown-label">Ends in:</span>
                    <span class="bharat-promo-bar__countdown-timer">
                        <span class="timer-box" id="b-hours">04</span><span class="timer-sep">:</span>
                        <span class="timer-box" id="b-mins">36</span><span class="timer-sep">:</span>
                        <span class="timer-box" id="b-secs">20</span>
                    </span>
                </div>
            </div>

            <!-- Right: High-Converting CTA & Accessible Dismiss Button -->
            <div class="bharat-promo-bar__actions">
                <a href="<?php echo esc_url( $checkout_url ); ?>" target="_blank" rel="noopener noreferrer" class="bharat-promo-bar__cta">
                    <span class="bharat-promo-bar__cta-text"><?php echo $diwali_enabled ? esc_html__( 'Claim Diwali Deal', 'bharat-ai-marketing' ) : esc_html__( 'Get Pro Addon', 'bharat-ai-marketing' ); ?></span>
                    <svg class="bharat-promo-bar__cta-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>

                <button id="bharat-promo-bar-dismiss" class="bharat-promo-bar__dismiss" aria-label="<?php esc_attr_e( 'Dismiss offer bar', 'bharat-ai-marketing' ); ?>" title="<?php esc_attr_e( 'Dismiss', 'bharat-ai-marketing' ); ?>">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <script>
    (function() {
        var bar = document.getElementById('bharat-promo-bar');
        var btn = document.getElementById('bharat-promo-bar-dismiss');
        if (!bar) return;
        if (localStorage.getItem('bharat_promo_dismissed') === '1') return;

        bar.style.display = 'block';
        document.documentElement.classList.add('bharat-promo-bar-active');

        // Dynamically compute exact bar height for seamless body padding
        function updateBarHeight() {
            if (bar && bar.offsetHeight) {
                document.documentElement.style.setProperty('--bharat-promo-height', bar.offsetHeight + 'px');
            }
        }
        updateBarHeight();
        window.addEventListener('resize', updateBarHeight);

        btn && btn.addEventListener('click', function() {
            bar.style.transform = 'translateY(-100%)';
            bar.style.opacity = '0';
            setTimeout(function() {
                bar.style.display = 'none';
                document.documentElement.classList.remove('bharat-promo-bar-active');
                document.documentElement.style.removeProperty('--bharat-promo-height');
            }, 350);
            localStorage.setItem('bharat_promo_dismissed', '1');
        });

        // Live synchronized countdown timer (ends midnight or persistent urgency)
        function initCountdown() {
            var hEl = document.getElementById('b-hours');
            var mEl = document.getElementById('b-mins');
            var sEl = document.getElementById('b-secs');
            if (!hEl || !mEl || !sEl) return;

            var targetTime = Date.now() + (4 * 3600 + 36 * 60 + 20) * 1000;
            function tick() {
                var remaining = Math.max(0, Math.floor((targetTime - Date.now()) / 1000));
                if (remaining <= 0) {
                    targetTime = Date.now() + 6 * 3600 * 1000;
                    remaining = 6 * 3600;
                }
                var h = Math.floor(remaining / 3600);
                var m = Math.floor((remaining % 3600) / 60);
                var s = remaining % 60;
                hEl.textContent = (h < 10 ? '0' : '') + h;
                mEl.textContent = (m < 10 ? '0' : '') + m;
                sEl.textContent = (s < 10 ? '0' : '') + s;
            }
            setInterval(tick, 1000);
            tick();
        }
        initCountdown();

        // Dynamic ticker animation with sliding messages
        var ticker = document.getElementById('bharat-promo-ticker');
        if (ticker) {
            var isDiwali = bar.classList.contains('bharat-promo-bar--diwali') || document.documentElement.classList.contains('bharat-diwali-active');
            var diwaliMessages = [
                "🪔 <strong>Happy Diwali!</strong> Flat 50% OFF Pro Addon — Light Up Your Business! ✨",
                "🎉 <strong>Festive Guarantee:</strong> 7-Day 100% Money-Back Guarantee, Risk Free!",
                "⭐⭐⭐⭐⭐ <strong>Trusted by 250+ Agencies:</strong> Supercharge conversions today!",
                "🔥 <strong>Dhamaka Deal:</strong> Only 5 Discount Slots Left at this price!"
            ];
            var standardMessages = [
                "🎉 <strong>7-Day Money-Back Guarantee</strong> — 100% Risk Free Trial!",
                "⭐⭐⭐⭐⭐ <strong>Trusted by 200+ Websites:</strong> Boost marketing ROI by 300%!",
                "🔥 <strong>Limited Time Offer:</strong> Hurry, get exclusive Pro Addon modules today!",
                "🚀 <strong>Supercharge Your Site:</strong> AI live chat, ROI sliders & style variations!"
            ];
            var cities = ["Mumbai, India", "New York, USA", "London, UK", "New Delhi, India", "Tokyo, Japan", "Bengaluru, India", "Sydney, Australia", "Toronto, Canada", "Dubai, UAE", "Singapore", "Berlin, Germany", "Paris, France"];
            var pool = isDiwali ? diwaliMessages : standardMessages;
            var index = 0;

            setInterval(function() {
                ticker.style.opacity = '0';
                ticker.style.transform = 'translateY(6px)';
                setTimeout(function() {
                    var showSale = Math.random() > 0.45;
                    var finalMsg = "";
                    if (showSale) {
                        var city = cities[Math.floor(Math.random() * cities.length)];
                        finalMsg = "🔔 <strong>1 Pro License</strong> just claimed in " + city + "!";
                    } else {
                        index = (index + 1) % pool.length;
                        finalMsg = pool[index];
                    }
                    ticker.innerHTML = finalMsg;
                    ticker.style.opacity = '1';
                    ticker.style.transform = 'translateY(0)';
                }, 300);
            }, 4000);
        }
    })();
    </script>
    <?php
}
add_action( 'wp_body_open', 'bharat_ai_sticky_promo_bar' );

/**
 * Indian Festival Diwali Base Style: Stage, Dipak, Rockets, Flower Pot, Chakedi & Floating Toggle
 * Rendered on the frontend to celebrate the Festival of Lights.
 */
function bharat_ai_diwali_festival_frontend() {
    $diwali_enabled = (bool) get_option( 'bharat_ai_diwali_mode_enabled', 1 );
    if ( ! $diwali_enabled ) {
        return;
    }
    ?>
    <!-- ── Overhead Toran & Fairy Lights (Diwali) ── -->
    <div class="bharat-diwali-toran" aria-hidden="true">
        <div class="bharat-diwali-toran__cable"></div>
        <div class="bharat-diwali-toran__bulbs">
            <div class="toran-bulb"></div>
            <div class="toran-flower"></div>
            <div class="toran-bulb"></div>
            <div class="toran-bulb"></div>
            <div class="toran-flower"></div>
            <div class="toran-bulb"></div>
            <div class="toran-flower"></div>
            <div class="toran-bulb"></div>
            <div class="toran-bulb"></div>
            <div class="toran-flower"></div>
            <div class="toran-bulb"></div>
            <div class="toran-flower"></div>
            <div class="toran-bulb"></div>
            <div class="toran-flower"></div>
            <div class="toran-bulb"></div>
        </div>
    </div>

    <!-- ── Fullscreen Firework & Celebration Stage ── -->
    <div id="bharat-diwali-stage" class="bharat-diwali-stage" aria-hidden="true" style="<?php echo $diwali_enabled ? 'display:block;' : 'display:none;'; ?>">
        <!-- High-Performance 60fps Firework & Spark Canvas -->
        <canvas id="bharat-diwali-canvas"></canvas>

        <!-- 1. Left Dipak (Diya / Deepam) -->
        <div class="bharat-diwali-diya bharat-diwali-diya--left" title="<?php esc_attr_e( 'Click Diya for Diwali Blessings! 🪔', 'bharat-ai-marketing' ); ?>">
            <div class="diya-flame-container">
                <div class="diya-flame-aura"></div>
                <div class="diya-flame-outer"></div>
                <div class="diya-flame-inner"></div>
            </div>
            <!-- Terracotta Clay Diya with Gold Rim -->
            <svg class="diya-base-svg" viewBox="0 0 100 70" fill="none">
                <defs>
                    <linearGradient id="diyaClayGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#d97706"/>
                        <stop offset="45%" stop-color="#b45309"/>
                        <stop offset="100%" stop-color="#78350f"/>
                    </linearGradient>
                    <linearGradient id="diyaGoldTrim" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#fbbf24"/>
                        <stop offset="50%" stop-color="#fef08a"/>
                        <stop offset="100%" stop-color="#f59e0b"/>
                    </linearGradient>
                </defs>
                <!-- Base Shadow Platter -->
                <ellipse cx="50" cy="62" rx="42" ry="6" fill="#000" opacity="0.3"/>
                <!-- Brass/Clay Saucer -->
                <path d="M12 56 Q50 66 88 56 Q50 50 12 56 Z" fill="url(#diyaGoldTrim)"/>
                <!-- Diya Bowl Body -->
                <path d="M18 42 C18 60 82 60 82 42 C74 45 60 48 50 48 C40 48 26 45 18 42 Z" fill="url(#diyaClayGrad)"/>
                <!-- Diya Lip & Spout -->
                <path d="M18 42 C28 36 72 36 82 42 C72 45 28 45 18 42 Z" fill="#92400e" stroke="url(#diyaGoldTrim)" stroke-width="2"/>
                <!-- Oil Reservoir Glow -->
                <ellipse cx="50" cy="41" rx="24" ry="4" fill="#fbbf24" opacity="0.85"/>
                <!-- Cotton Wick -->
                <path d="M48 40 Q49 32 50 25" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
        </div>

        <!-- 2. Right Dipak (Diya / Deepam) -->
        <div class="bharat-diwali-diya bharat-diwali-diya--right" title="<?php esc_attr_e( 'Click Diya for Diwali Blessings! 🪔', 'bharat-ai-marketing' ); ?>">
            <div class="diya-flame-container">
                <div class="diya-flame-aura"></div>
                <div class="diya-flame-outer"></div>
                <div class="diya-flame-inner"></div>
            </div>
            <!-- Terracotta Clay Diya with Gold Rim -->
            <svg class="diya-base-svg" viewBox="0 0 100 70" fill="none">
                <ellipse cx="50" cy="62" rx="42" ry="6" fill="#000" opacity="0.3"/>
                <path d="M12 56 Q50 66 88 56 Q50 50 12 56 Z" fill="url(#diyaGoldTrim)"/>
                <path d="M18 42 C18 60 82 60 82 42 C74 45 60 48 50 48 C40 48 26 45 18 42 Z" fill="url(#diyaClayGrad)"/>
                <path d="M18 42 C28 36 72 36 82 42 C72 45 28 45 18 42 Z" fill="#92400e" stroke="url(#diyaGoldTrim)" stroke-width="2"/>
                <ellipse cx="50" cy="41" rx="24" ry="4" fill="#fbbf24" opacity="0.85"/>
                <path d="M48 40 Q49 32 50 25" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
        </div>

        <!-- 3. Flower Pot (Anar / Kothi) Fountain Firecracker -->
        <div id="bharat-diwali-anar-prop" class="bharat-diwali-prop bharat-diwali-prop--anar" title="<?php esc_attr_e( 'Flower Pot (Anar) — Click to burst spark fountain! 🎆', 'bharat-ai-marketing' ); ?>">
            <div class="anar-nozzle-glow"></div>
            <svg class="anar-pot-svg" viewBox="0 0 60 70" fill="none">
                <defs>
                    <linearGradient id="anarConeGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#ef4444"/>
                        <stop offset="50%" stop-color="#dc2626"/>
                        <stop offset="100%" stop-color="#991b1b"/>
                    </linearGradient>
                    <linearGradient id="anarFoilGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#f59e0b"/>
                        <stop offset="50%" stop-color="#fde047"/>
                        <stop offset="100%" stop-color="#d97706"/>
                    </linearGradient>
                </defs>
                <!-- Ground base shadow -->
                <ellipse cx="30" cy="65" rx="24" ry="4" fill="#000" opacity="0.4"/>
                <!-- Terracotta Anar Cone -->
                <path d="M26 12 L8 62 Q30 68 52 62 L34 12 Z" fill="url(#anarConeGrad)" stroke="#7f1d1d" stroke-width="1.5"/>
                <!-- Festive Gold Foil Pattern Bands -->
                <path d="M22 24 L38 24 M18 36 L42 36 M14 48 L46 48" stroke="url(#anarFoilGrad)" stroke-width="2.5" stroke-linecap="round"/>
                <!-- Top Nozzle Neck -->
                <rect x="25" y="8" width="10" height="6" rx="2" fill="#451a03" stroke="#fbbf24" stroke-width="1.5"/>
                <!-- Burning Ember Fuse -->
                <circle cx="30" cy="8" r="3" fill="#ffffff"/>
            </svg>
        </div>

        <!-- 4. Chakedi (Chakri / Ground Spinner) Wheel Firecracker -->
        <div id="bharat-diwali-chakri-prop" class="bharat-diwali-prop bharat-diwali-prop--chakri" title="<?php esc_attr_e( 'Chakedi (Chakri) — Click for turbo spinning fire! 🌀', 'bharat-ai-marketing' ); ?>">
            <div class="chakri-ground-aura"></div>
            <!-- Spinning Concentric Rangoli Disc -->
            <svg class="chakri-disc-svg" viewBox="0 0 80 80" fill="none">
                <defs>
                    <radialGradient id="chakriSparks" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#ffffff"/>
                        <stop offset="35%" stop-color="#fde047"/>
                        <stop offset="70%" stop-color="#f97316"/>
                        <stop offset="100%" stop-color="#dc2626"/>
                    </radialGradient>
                </defs>
                <!-- Outer Fire Ring -->
                <circle cx="40" cy="40" r="38" fill="url(#chakriSparks)"/>
                <!-- Festive Coiled Spiral Ribbons -->
                <path d="M40 8 A32 32 0 0 1 72 40 A32 32 0 0 1 40 72 A32 32 0 0 1 8 40 Z" stroke="#b91c1c" stroke-width="3" fill="none"/>
                <!-- Saffron & Emerald Swirls -->
                <circle cx="40" cy="40" r="24" fill="#047857"/>
                <circle cx="40" cy="40" r="16" fill="#f59e0b"/>
                <circle cx="40" cy="40" r="8" fill="#ffffff"/>
                <!-- Center Pivot Pin -->
                <circle cx="40" cy="40" r="3" fill="#1e1b4b"/>
            </svg>
        </div>
    </div>

    <!-- ── Floating Interactive Diwali Controller & Landing Page Toggle ── -->
    <div id="bharat-diwali-floating-widget" class="bharat-diwali-floating-widget">
        <span class="bharat-diwali-widget-icon">🪔</span>
        <span class="bharat-diwali-widget-title"><?php esc_html_e( 'Diwali Festival Mode', 'bharat-ai-marketing' ); ?></span>

        <!-- Interactive Switch -->
        <label class="bharat-diwali-switch" for="bharat-floating-diwali-toggle" title="<?php esc_attr_e( 'Toggle Diwali Celebrations', 'bharat-ai-marketing' ); ?>">
            <input type="checkbox" id="bharat-floating-diwali-toggle" <?php checked( $diwali_enabled, true ); ?>>
            <span class="bharat-diwali-switch__slider"></span>
        </label>

        <!-- Quick Rocket Launch Trigger -->
        <button type="button" id="bharat-diwali-launch-trigger" class="bharat-diwali-btn-rocket" title="<?php esc_attr_e( 'Launch firework rocket!', 'bharat-ai-marketing' ); ?>">
            <span>🚀</span> <span><?php esc_html_e( 'Launch Rocket', 'bharat-ai-marketing' ); ?></span>
        </button>

        <!-- Sound Synthesizer Toggle -->
        <button type="button" id="bharat-diwali-sound-toggle" class="bharat-diwali-btn-sound" title="<?php esc_attr_e( 'Toggle firecracker sounds', 'bharat-ai-marketing' ); ?>" aria-pressed="false">
            <span class="sound-icon">🔇</span>
            <span class="sound-label"><?php esc_html_e( 'Sound', 'bharat-ai-marketing' ); ?></span>
        </button>
    </div>
    <?php
}
add_action( 'wp_footer', 'bharat_ai_diwali_festival_frontend' );

/**
 * Performance: Add loading="lazy" to all <img> tags rendered inside
 * block HTML that do not already have a loading attribute.
 *
 * @param string $block_content The rendered block HTML.
 * @param array  $block         The block data.
 * @return string Modified block HTML.
 */
function bharat_ai_lazy_load_images( $block_content, $block ) {
    // Skip blocks that manage their own lazy loading (core/image does it natively).
    if ( in_array( $block['blockName'], array( 'core/image', 'core/cover', 'core/media-text' ), true ) ) {
        return $block_content;
    }
    // Add loading="lazy" to any <img> tag that doesn't already have a loading attribute.
    $block_content = preg_replace(
        '/<img((?![^>]*\bloading=)[^>]*)>/i',
        '<img$1 loading="lazy">',
        $block_content
    );
    return $block_content;
}
add_filter( 'render_block', 'bharat_ai_lazy_load_images', 20, 2 );

/**
 * Performance: Add a DNS prefetch hint for the Freemius checkout domain
 * so the admin checkout overlay loads faster.
 */
function bharat_ai_resource_hints( $hints, $relation_type ) {
    if ( 'dns-prefetch' === $relation_type ) {
        $hints[] = '//checkout.freemius.com';
    }
    return $hints;
}
add_filter( 'wp_resource_hints', 'bharat_ai_resource_hints', 10, 2 );

/**
 * Automatically update onboarding checklist progress when visiting Site Editor or post editor pages.
 */
function bharat_ai_onboarding_check_action() {
	if ( ! is_user_logged_in() ) {
		return;
	}
	global $pagenow;
	$user_id = get_current_user_id();
	$state   = get_user_meta( $user_id, 'bharat_ai_onboarding', true );
	if ( ! is_array( $state ) ) {
		$state = array();
	}
	$updated = false;

	// Check if user is in Site Editor
	if ( 'site-editor.php' === $pagenow && ! isset( $state['site_editor'] ) ) {
		$state['site_editor'] = true;
		$updated = true;
	}

	// Check if user is creating a page or post
	if ( ( 'post-new.php' === $pagenow || 'post.php' === $pagenow ) && ! isset( $state['pattern'] ) ) {
		$state['pattern'] = true;
		$updated = true;
	}

	if ( $updated ) {
		update_user_meta( $user_id, 'bharat_ai_onboarding', $state );
	}
}
add_action( 'admin_init', 'bharat_ai_onboarding_check_action' );

/**
 * Fallback placeholder image for posts without featured images.
 * Returns a styled gradient card mockup matching the theme aesthetics.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block data.
 * @return string Modified block HTML.
 */
function bharat_ai_post_featured_image_fallback( $block_content, $block ) {
	if ( 'core/post-featured-image' !== $block['blockName'] ) {
		return $block_content;
	}

	// Render placeholder if there is no image inside the block content
	if ( empty( $block_content ) || ! strpos( $block_content, '<img' ) ) {
		$post_id    = get_the_ID();
		$permalink  = esc_url( get_permalink( $post_id ) );
		$post_title = esc_attr( get_the_title( $post_id ) );

		// Stylized SVG placeholder card matching the active Pro Add-on style skin
		$block_content = sprintf(
			'<figure class="wp-block-post-featured-image bharat-post-image-placeholder" style="aspect-ratio: 16/9; width: 100%%; position: relative; margin: 0 !important; overflow: hidden; border-radius: 0;">
				<a href="%1$s" aria-label="%2$s" style="display:block; width:100%%; height:100%%; position: absolute; inset: 0; text-decoration:none;">
					<div class="bharat-placeholder-bg" style="width:100%%; height:100%%; background: linear-gradient(135deg, color-mix(in srgb, var(--wp--preset--color--surface, #0B1524) 80%%, #000) 0%%, var(--wp--preset--color--base, #050B14) 100%%); display:flex; flex-direction:column; align-items:center; justify-content:center; border-bottom:1px solid rgba(255,255,255,0.06); overflow:hidden;">
						<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--wp--preset--color--secondary, #8b5cf6)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:0.65; margin-bottom:8px;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
						<span style="font-size:0.75rem; color:var(--wp--preset--color--text-muted, #9ca3af); font-weight:700; text-transform:uppercase; letter-spacing:1.5px; opacity:0.75;">No Image Available</span>
						<div style="position: absolute; width: 100px; height: 100px; background: var(--wp--preset--color--primary, #00f2ff); opacity:0.12; filter: blur(25px); border-radius: 50%%; top: 10%%; left: 20%%;"></div>
					</div>
				</a>
			</figure>',
			$permalink,
			$post_title
		);
	}

	return $block_content;
}
add_filter( 'render_block', 'bharat_ai_post_featured_image_fallback', 20, 2 );
