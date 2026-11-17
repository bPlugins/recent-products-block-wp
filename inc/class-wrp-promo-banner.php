<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'wrp_PromoBanner' ) ) {

    class wrp_PromoBanner {

        const DISMISSED_KEY   = 'wrp_promo_banner_dismissed_bfcm2026';
        const EXPIRATION_DATE = '2026-12-05 23:59:59';

        /**
         * Track whether banner has been rendered on this request.
         *
         * @var bool
         */
        private static $rendered = false;

        /**
         * Recent Products Block pricing URL.
         */
        const COUPON_URL = 'https://bplugins.com/products/recent-products-block/pricing/?utm_source=admin&utm_medium=dashboard&utm_campaign=bfcm2026';

        public function __construct() {

            add_action( 'admin_notices', [ $this, 'render' ] );
            add_action( 'all_admin_notices', [ $this, 'render' ] );
            add_action( 'admin_head', [ $this, 'enqueue_styles' ] );
            add_action( 'admin_footer', [ $this, 'enqueue_scripts' ] );
        }

        /* ---------------------------------------------------------
         * Screen, Expiration, Dismissal & Pro Helpers
         * --------------------------------------------------------- */

        /**
         * Check whether the current screen belongs to Recent Products Block.
         */
        private function is_plugin_screen(): bool {

            $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

            if ( $screen ) {

                $id        = $screen->id ?? '';
                $base      = $screen->base ?? '';
                $post_type = $screen->post_type ?? '';

                if (
                    strpos( $id, 'recent-products' ) !== false ||
                    strpos( $id, 'recent_products' ) !== false ||
                    strpos( $id, 'wrpb' ) !== false ||
                    strpos( $base, 'recent-products' ) !== false ||
                    strpos( $base, 'recent_products' ) !== false ||
                    strpos( $base, 'wrpb' ) !== false ||
                    $post_type === 'wrpb'
                ) {
                    return true;
                }
            }

            if ( isset( $_GET['page'] ) ) {

                $page = sanitize_key( wp_unslash( $_GET['page'] ) );

                if (
                    strpos( $page, 'recent-products' ) !== false ||
                    strpos( $page, 'recent_products' ) !== false ||
                    strpos( $page, 'wrpb' ) !== false
                ) {
                    return true;
                }
            }

            if ( isset( $_GET['post_type'] ) && 'wrpb' === sanitize_key( wp_unslash( $_GET['post_type'] ) ) ) {
                return true;
            }

            return false;
        }

        /**
         * Check whether the promotional campaign has expired.
         */
        private function is_expired(): bool {

            if ( current_time( 'Y-m-d' ) > '2026-12-05' ) {
                return true;
            }

            $expiry_timestamp = strtotime( self::EXPIRATION_DATE );
            $current_time     = current_time( 'timestamp' );

            return $current_time > $expiry_timestamp;
        }

        /**
         * Determine whether the banner should be skipped.
         */
        private function should_skip(): bool {

            // Only show inside Recent Products Block admin screens.
            if ( ! $this->is_plugin_screen() ) {
                return true;
            }

            // Hide after December 5, 2026.
            if ( $this->is_expired() ) {
                return true;
            }

            // Hardcoded Free version check.
            $is_premium = false;

            if ( $is_premium ) {
                return true;
            }

            return false;
        }

        /* ---------------------------------------------------------
         * CSS Styles
         * --------------------------------------------------------- */

        public function enqueue_styles(): void {

            if ( $this->should_skip() ) {
                return;
            }
            ?>

            <style id="wrp-promo-banner-css">

            #wrp-promo-banner {
                --bpl-primary: #146ef5;
                --bpl-primary-hover: #0d5ecc;
                --bpl-secondary: #ff7a00;
                --bpl-dark: #070127;
                --bpl-text: #1b2e4b;
                --bpl-muted: #475569;

                background: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
                border-radius: 8px !important;
                box-shadow: 0 3px 12px rgba(7, 1, 39, 0.05) !important;
                display: flex !important;
                align-items: stretch !important;
                min-height: 84px !important;
                height: auto !important;
                width: auto !important;
                overflow: hidden !important;
                position: relative !important;
                left: auto !important;
                top: auto !important;
                opacity: 1 !important;
                visibility: visible !important;
                margin: 16px 20px 16px 0 !important;
                padding: 0 !important;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif !important;
                box-sizing: border-box !important;
                z-index: 99 !important;
                animation: wrpBannerSlide .3s ease both;
            }

            @keyframes wrpBannerSlide {
                from {
                    opacity: 0;
                    transform: translateY(-6px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Left Brand Ribbon */

            #wrp-promo-banner .wrp-brand-ribbon {
                width: 140px;
                min-width: 140px;
                background: #393CA3;
                color: #ffffff;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 12px 10px;
                gap: 6px;
                flex-shrink: 0;
            }

            #wrp-promo-banner .wrp-brand-ribbon img {
                width: 70px;
                height: 70px;
                object-fit: contain;
                filter: drop-shadow(0 2px 5px rgba(0, 0, 0, 0.35));
            }

            #wrp-promo-banner .wrp-brand-ribbon .wrp-ribbon-title {
                font-size: 10.5px;
                font-weight: 800;
                letter-spacing: .7px;
                text-transform: uppercase;
                color: #ffffff;
                text-align: center;
                line-height: 1.2;
            }

            /* Main Content */

            #wrp-promo-banner .wrp-content-zone {
                flex: 1;
                padding: 14px 22px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                flex-wrap: wrap;
                padding-right: 38px;
            }

            /* Text Stack */

            #wrp-promo-banner .wrp-text-stack {
                display: flex;
                flex-direction: column;
                gap: 6px;
            }

            #wrp-promo-banner .wrp-headline {
                font-size: 14px;
                font-weight: 700;
                color: var(--bpl-dark);
                display: flex;
                align-items: center;
                gap: 8px;
                margin: 0;
                line-height: 1.3;
            }

            /* Feature Checklist */

            #wrp-promo-banner .wrp-feature-chips {
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 12px;
                color: var(--bpl-muted);
                flex-wrap: wrap;
                margin-top: 10px;
            }

            #wrp-promo-banner .wrp-feature-chips span {
                display: inline-flex;
                align-items: center;
                gap: 4px;
            }

            #wrp-promo-banner .wrp-feature-chips .check-icon {
                color: #10b981;
                font-weight: 800;
            }

            /* CTA Button */

            #wrp-promo-banner .wrp-btn-cta {
                background: var(--bpl-primary);
                color: #ffffff !important;
                padding: 9px 20px;
                border-radius: 5px;
                font-size: 12.5px;
                font-weight: 600;
                text-decoration: none !important;
                box-shadow: 0 2px 8px rgba(20, 110, 245, 0.32);
                transition: background-color .15s ease, transform .15s ease, box-shadow .15s ease;
                white-space: nowrap;
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }

            #wrp-promo-banner .wrp-btn-cta:hover {
                background: var(--bpl-primary-hover);
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(20, 110, 245, 0.45);
            }

            /* Dismiss Button */

            #wrp-promo-banner .wrp-banner-dismiss-btn {
                position: absolute;
                top: 8px;
                right: 8px;
                background: none;
                border: none;
                cursor: pointer;
                color: #94a3b8;
                font-size: 20px;
                line-height: 1;
                padding: 6px;
                transition: color .15s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10;
            }

            #wrp-promo-banner .wrp-banner-dismiss-btn:hover {
                color: var(--bpl-dark);
            }

            /* Responsive */

            @media (max-width: 960px) {
                #wrp-promo-banner .wrp-brand-ribbon {
                    width: 110px;
                    min-width: 110px;
                }
            }

            @media (max-width: 782px) {

                #wrp-promo-banner {
                    flex-direction: column;
                    align-items: stretch;
                }

                #wrp-promo-banner .wrp-brand-ribbon {
                    width: 100%;
                    flex-direction: row;
                    justify-content: flex-start;
                    padding: 8px 16px;
                }

                #wrp-promo-banner .wrp-content-zone {
                    flex-direction: column;
                    align-items: flex-start;
                    padding: 14px 16px;
                }
            }

            </style>

            <?php
        }

        /* ---------------------------------------------------------
         * Dismiss Script
         * --------------------------------------------------------- */

        public function enqueue_scripts(): void {

            if ( $this->should_skip() ) {
                return;
            }
            ?>

            <script id="wrp-promo-banner-js">

            (function () {

                var storageKey = <?php echo wp_json_encode( self::DISMISSED_KEY ); ?>;

                var banner = document.getElementById('wrp-promo-banner');
                var btn = document.getElementById('wrp-banner-close');

                if (!banner) return;

                // Remove stale permanent dismissal from earlier tests if present.
                try {
                    window.localStorage.removeItem('wrp_promo_banner_dismissed_permanent');
                } catch (e) {}

                // Hide banner if already dismissed for this campaign.
                try {
                    if (window.localStorage.getItem(storageKey) === '1') {
                        banner.remove();
                        return;
                    }
                } catch (error) {
                    // Continue if localStorage is unavailable.
                }

                // If on recent-products-dashboard and the dashboard element exists,
                // ensure the banner stays cleanly right above it.
                try {
                    var dashboard = document.getElementById('recent-products-dashboard');
                    if (dashboard && banner.parentNode && banner.nextSibling !== dashboard) {
                        dashboard.parentNode.insertBefore(banner, dashboard);
                    }
                } catch (domErr) {}

                if (!btn) return;

                btn.addEventListener('click', function(e) {

                    e.preventDefault();

                    // Save dismissal in this browser.
                    try {
                        window.localStorage.setItem(storageKey, '1');
                    } catch (error) {
                        // Still close the banner for current page.
                    }

                    banner.style.transition = 'opacity .25s ease, transform .25s ease';
                    banner.style.opacity = '0';
                    banner.style.transform = 'translateY(-6px)';

                    setTimeout(function() {
                        banner.remove();
                    }, 260);

                });

            })();

            </script>

            <?php
        }

        /* ---------------------------------------------------------
         * Render Banner
         * --------------------------------------------------------- */

        public function render(): void {

            if ( self::$rendered ) {
                return;
            }

            if ( $this->should_skip() ) {
                return;
            }

            self::$rendered = true;

            $coupon_url = esc_url( self::COUPON_URL );

            // Icon URL: Use local asset if available, fallback to wp.org icon.
            $icon_url = ( defined( 'RECENT_PRODUCTS_BLOCK_DIR_URL' ) && defined( 'RECENT_PRODUCTS_BLOCK_DIR_PATH' ) && file_exists( RECENT_PRODUCTS_BLOCK_DIR_PATH . 'build/images/logo.947c3dbb.png' ) )
                ? 'https://ps.w.org/recent-products-block/assets/icon.svg?rev=3623330'
                : 'https://ps.w.org/recent-products-block/assets/icon.svg?rev=3623330';

            ?>

            <div id="wrp-promo-banner">

                <!-- Left Brand Ribbon -->

                <div class="wrp-brand-ribbon">

                    <img
                        src="<?php echo esc_url( $icon_url ); ?>"
                        alt="<?php esc_attr_e( 'Recent Products Block', 'recent-products-block' ); ?>"
                    />

                    <span class="wrp-ribbon-title">
                        <?php esc_html_e( 'Recent Products Block', 'recent-products-block' ); ?>
                    </span>

                </div>

                <!-- Main Content Zone -->

                <div class="wrp-content-zone">

                    <div class="wrp-text-stack">

                        <div class="wrp-headline">

                            <span>
                                <?php
                                esc_html_e(
                                    'Recent Products Block Biggest Black Friday Sale Is Live – Save Up to 45%!',
                                    'recent-products-block'
                                );
                                ?>
                            </span>

                        </div>

                        <div>
                            <span>
                                <?php
                                esc_html_e(
                                    'Display WooCommerce recent products beautifully with advanced layouts, custom styling, and powerful product display features.',
                                    'recent-products-block'
                                );
                                ?>
                            </span>
                        </div>

                        <div class="wrp-feature-chips">

                            <span>
                                <strong class="check-icon">✓</strong>
                                <?php esc_html_e( 'Advanced Product Layouts', 'recent-products-block' ); ?>
                            </span>

                            <span>
                                <strong class="check-icon">✓</strong>
                                <?php esc_html_e( 'Custom Styling Options', 'recent-products-block' ); ?>
                            </span>

                            <span>
                                <strong class="check-icon">✓</strong>
                                <?php esc_html_e( 'Product Filtering', 'recent-products-block' ); ?>
                            </span>

                            <span>
                                <strong class="check-icon">✓</strong>
                                <?php esc_html_e( 'Priority Support', 'recent-products-block' ); ?>
                            </span>

                        </div>

                    </div>

                    <!-- CTA Button -->

                    <a
                        href="<?php echo $coupon_url; ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="wrp-btn-cta"
                    >
                        <?php esc_html_e( 'Unlock PRO Features →', 'recent-products-block' ); ?>
                    </a>

                </div>

                <!-- Dismiss Button -->

                <button
                    id="wrp-banner-close"
                    class="wrp-banner-dismiss-btn"
                    title="<?php esc_attr_e( 'Dismiss', 'recent-products-block' ); ?>"
                    aria-label="<?php esc_attr_e( 'Dismiss banner', 'recent-products-block' ); ?>"
                    type="button"
                >
                    &times;
                </button>

            </div>

            <?php
        }
    }

    new wrp_PromoBanner();
}
