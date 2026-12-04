<?php

declare(strict_types=1);

namespace Estimate\Admin;

defined('ABSPATH') || exit;

use Estimate\Contract\HasHooks;

/**
 * Admin settings page registered as a WooCommerce submenu.
 *
 * Stores everything in the `estimate_settings` option (array): the master
 * toggle, quote mode (all / selected), whether to hide the price, the storefront
 * button text and the merchant recipient. All output is escaped; all input is
 * sanitised on save.
 */
final class Settings implements HasHooks
{
    private const OPTION = 'estimate_settings';
    private const PAGE   = 'estimate-settings';
    private const GROUP  = 'estimate_settings_group';

    private const MODES = ['selected', 'all'];

    private ?ProUpsell $proUpsell = null;

    private function proUpsell(): ProUpsell
    {
        return $this->proUpsell ??= new ProUpsell();
    }

    public function registerHooks(): void
    {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_filter('plugin_action_links_' . plugin_basename(\Estimate\PLUGIN_FILE), [$this, 'actionLinks']);
        add_action('admin_init', [$this, 'registerSettings']);
        add_action('admin_init', [$this, 'addPrivacyPolicyContent']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
        $this->proUpsell()->registerHooks();
    }

    public function enqueueAssets(string $hook): void
    {
        if ('woocommerce_page_' . self::PAGE !== $hook) {
            return;
        }

        wp_enqueue_style(
            'estimate-admin',
            ESTIMATE_URL . 'assets/css/admin.css',
            [],
            \Estimate\VERSION,
        );
    }

    public function addMenuPage(): void
    {
        add_submenu_page(
            'woocommerce',
            __('Quotlet: request a quote', 'quotlet'),
            __('Request a Quote', 'quotlet'),
            'manage_woocommerce',
            self::PAGE,
            [$this, 'renderPage'],
        );
    }

    /**
     * Shortcuts to the plugin's screens on the Plugins list.
     *
     * @param array<int|string, string> $links
     * @return array<int|string, string>
     */
    public function actionLinks(array $links): array
    {
        array_unshift(
            $links,
            sprintf('<a href="%s">%s</a>', esc_url(admin_url('admin.php?page=' . self::PAGE)), esc_html__('Settings', 'quotlet')),
            sprintf('<a href="%s">%s</a>', esc_url(admin_url('edit.php?post_type=' . \Estimate\PostType\QuoteRequest::POST_TYPE)), esc_html__('Quote Requests', 'quotlet')),
        );

        return $links;
    }

    public function registerSettings(): void
    {
        register_setting(
            self::GROUP,
            self::OPTION,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this, 'sanitize'],
            ],
        );

        add_filter(
            'option_page_capability_' . self::GROUP,
            static fn (): string => 'manage_woocommerce',
        );
    }

    public function renderPage(): void
    {
        if (! current_user_can('manage_woocommerce')) {
            return;
        }

        $settings = $this->settings();
        $mode     = (string) ($settings['mode'] ?? 'selected');
        ?>
        <div class="wrap estimate-admin">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <?php $this->proUpsell()->banner(); ?>

            <div class="estimate-intro">
                <h2><?php esc_html_e('Let customers request a quote', 'quotlet'); ?></h2>
                <p>
                    <?php esc_html_e('Turn products into quote requests instead of direct purchases, ideal for B2B, bulk or made-to-order items. Customers build a quote list and send you their details; each request is emailed to you and saved for review.', 'quotlet'); ?>
                </p>
                <p>
                    <?php
                    printf(
                        /* translators: %s: shortcode wrapped in <code>. */
                        esc_html__('Add the %s shortcode to a page to show the quote list and request form.', 'quotlet'),
                        '<code>[estimate_quote]</code>',
                    );
                    ?>
                </p>
            </div>

            <form method="post" action="options.php">
                <?php settings_fields(self::GROUP); ?>

                <div class="estimate-card">
                    <h2><?php esc_html_e('General', 'quotlet'); ?></h2>
                    <p class="estimate-card-intro">
                        <?php esc_html_e('Control whether quote requests appear on your store and which products use them.', 'quotlet'); ?>
                    </p>
                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row">
                                    <?php esc_html_e('Enable quote requests', 'quotlet'); ?>
                                </th>
                                <td>
                                    <label for="estimate_enabled">
                                        <input type="checkbox" id="estimate_enabled"
                                            name="<?php echo esc_attr(self::OPTION); ?>[enabled]" value="1"
                                            <?php checked((bool) ($settings['enabled'] ?? false), true); ?> />
                                        <?php esc_html_e('Show quote requests on the storefront.', 'quotlet'); ?>
                                    </label>
                                    <p class="description">
                                        <?php esc_html_e('The master switch. When off, every product keeps its normal Add to cart button and the quote list is hidden, your store behaves as a standard shop.', 'quotlet'); ?>
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="estimate_mode"><?php esc_html_e('Quote mode', 'quotlet'); ?></label>
                                </th>
                                <td>
                                    <select id="estimate_mode" name="<?php echo esc_attr(self::OPTION); ?>[mode]">
                                        <option value="selected" <?php selected($mode, 'selected'); ?>>
                                            <?php esc_html_e('Selected products only', 'quotlet'); ?>
                                        </option>
                                        <option value="all" <?php selected($mode, 'all'); ?>>
                                            <?php esc_html_e('All products', 'quotlet'); ?>
                                        </option>
                                    </select>
                                    <p class="description">
                                        <?php esc_html_e('Selected products only: each product stays a normal sale until you tick "Enable quote requests" on it (Product data > General). All products: every product in the store becomes quote-only and cannot be bought directly.', 'quotlet'); ?>
                                    </p>
                                    <p class="description estimate-default-note">
                                        <?php esc_html_e('Default: Selected products only, so nothing changes on your storefront until you choose the products.', 'quotlet'); ?>
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <?php esc_html_e('Hide price', 'quotlet'); ?>
                                </th>
                                <td>
                                    <label for="estimate_hide_price">
                                        <input type="checkbox" id="estimate_hide_price"
                                            name="<?php echo esc_attr(self::OPTION); ?>[hide_price]" value="1"
                                            <?php checked((bool) ($settings['hide_price'] ?? false), true); ?> />
                                        <?php esc_html_e('Hide the price on quote-enabled products.', 'quotlet'); ?>
                                    </label>
                                    <p class="description">
                                        <?php esc_html_e('Leave on when pricing depends on quantity or specification, so customers ask rather than assume. Turn off to keep the list price visible next to the quote button.', 'quotlet'); ?>
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="estimate_button_text"><?php esc_html_e('Button text', 'quotlet'); ?></label>
                                </th>
                                <td>
                                    <input type="text" id="estimate_button_text" class="regular-text"
                                        name="<?php echo esc_attr(self::OPTION); ?>[button_text]"
                                        value="<?php echo esc_attr((string) ($settings['button_text'] ?? '')); ?>"
                                        placeholder="<?php esc_attr_e('Add to quote', 'quotlet'); ?>" />
                                    <p class="description">
                                        <?php esc_html_e('Replaces "Add to cart" on quote-enabled products. Leave blank to use the default, "Add to quote".', 'quotlet'); ?>
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="estimate-card">
                    <h2><?php esc_html_e('Notifications', 'quotlet'); ?></h2>
                    <p class="estimate-card-intro">
                        <?php esc_html_e('Decide where new quote requests land in your inbox.', 'quotlet'); ?>
                    </p>
                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row">
                                    <label for="estimate_recipient"><?php esc_html_e('Recipient email', 'quotlet'); ?></label>
                                </th>
                                <td>
                                    <input type="email" id="estimate_recipient" class="regular-text"
                                        name="<?php echo esc_attr(self::OPTION); ?>[recipient]"
                                        value="<?php echo esc_attr((string) ($settings['recipient'] ?? '')); ?>"
                                        placeholder="<?php echo esc_attr((string) get_option('admin_email')); ?>" />
                                    <p class="description">
                                        <?php
                                        printf(
                                            /* translators: %s: the site admin email address. */
                                            esc_html__('Each new request is emailed here and also saved under WooCommerce > Quote Requests. Leave blank to use the site admin email (%s).', 'quotlet'),
                                            '<code>' . esc_html((string) get_option('admin_email')) . '</code>',
                                        );
                                        ?>
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="estimate-card">
                    <h2><?php esc_html_e('Ecosystem integrations', 'quotlet'); ?></h2>
                    <p class="estimate-card-intro">
                        <?php esc_html_e('Connect companion plugins from the Plogins family.', 'quotlet'); ?>
                    </p>
                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row">
                                    <?php esc_html_e('Shortlist (Wishlist)', 'quotlet'); ?>
                                </th>
                                <td>
                                    <?php if (class_exists('\Shortlist\Plugin')) : ?>
                                        <p class="description" style="color:#007017;font-weight:600;">
                                            <?php esc_html_e('Shortlist is active. Its wishlist shows a Request a quote button that adds the saved quote products to the quote request; other saved items stay on the wishlist.', 'quotlet'); ?>
                                        </p>
                                    <?php else : ?>
                                        <p class="description">
                                            <?php
                                            printf(
                                                /* translators: %s: partner plugin name, linked to its search on the Add Plugins screen. */
                                                esc_html__('Install %s to let customers save products to a wishlist and add the quotable ones to a quote request from there.', 'quotlet'),
                                                '<a href="' . esc_url(admin_url('plugin-install.php?s=' . rawurlencode('Shortlist - Wishlist for WooCommerce') . '&tab=search&type=term')) . '">' . esc_html('Shortlist - Wishlist for WooCommerce') . '</a>'
                                            );
                                            ?>
                                        </p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <?php esc_html_e('Customs (EU Import Duty)', 'quotlet'); ?>
                                </th>
                                <td>
                                    <?php if (defined('\\Customs\\VERSION') || class_exists('\\Customs\\Plugin')) : ?>
                                        <p class="description" style="color:#007017;font-weight:600;">
                                            <?php esc_html_e('Customs is active. Seamlessly calculate EU cross-border tariffs and duties for international sales and commercial quotes.', 'quotlet'); ?>
                                        </p>
                                    <?php else : ?>
                                        <p class="description">
                                            <?php
                                            printf(
                                                /* translators: %s: partner plugin name, linked to its search on the Add Plugins screen. */
                                                esc_html__('Install %s to calculate EU cross-border import duties and tariffs for international orders and wholesale quotes.', 'quotlet'),
                                                '<a href="' . esc_url(admin_url('plugin-install.php?s=' . rawurlencode('Customs - EU Import Duty for WooCommerce') . '&tab=search&type=term')) . '">' . esc_html('Customs - EU Import Duty for WooCommerce') . '</a>'
                                            );
                                            ?>
                                        </p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <?php esc_html_e('Demando (Product Enquiry)', 'quotlet'); ?>
                                </th>
                                <td>
                                    <?php if (class_exists('\\Enquire\\Plugin')) : ?>
                                        <p class="description" style="color:#007017;font-weight:600;">
                                            <?php esc_html_e('Demando is active. Shoppers can ask quick questions directly on single product pages alongside formal quote requests.', 'quotlet'); ?>
                                        </p>
                                    <?php else : ?>
                                        <p class="description">
                                            <?php
                                            printf(
                                                /* translators: %s: partner plugin name, linked to its search on the Add Plugins screen. */
                                                esc_html__('Install %s to let customers ask questions on single product pages before requesting a formal quote.', 'quotlet'),
                                                '<a href="' . esc_url(admin_url('plugin-install.php?s=' . rawurlencode('Demando - Product Enquiry for WooCommerce') . '&tab=search&type=term')) . '">' . esc_html('Demando - Product Enquiry for WooCommerce') . '</a>'
                                            );
                                            ?>
                                        </p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php submit_button(); ?>
            </form>

            <?php $this->proUpsell()->cards(); ?>
        </div>
        <?php
    }

    /**
     * Sanitise the submitted settings before save.
     *
     * @param mixed $raw
     * @return array<string, mixed>
     */
    public function sanitize(mixed $raw): array
    {
        if (! is_array($raw)) {
            $raw = [];
        }

        $mode = isset($raw['mode']) ? sanitize_key((string) $raw['mode']) : 'selected';

        if (! in_array($mode, self::MODES, true)) {
            $mode = 'selected';
        }

        $recipient = isset($raw['recipient']) ? sanitize_email((string) $raw['recipient']) : '';

        return [
            'enabled'     => ! empty($raw['enabled']),
            'mode'        => $mode,
            'hide_price'  => ! empty($raw['hide_price']),
            'button_text' => isset($raw['button_text']) ? sanitize_text_field((string) $raw['button_text']) : '',
            'recipient'   => is_email($recipient) ? $recipient : '',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function settings(): array
    {
        $stored = get_option(self::OPTION, []);

        if (! is_array($stored)) {
            $stored = [];
        }

        /** @var array<string, mixed> $defaults */
        $defaults = require ESTIMATE_DIR . 'config/defaults.php';

        return array_merge($defaults, $stored);
    }

    /**
     * Adds a pointer to the plugin's privacy notice to the Privacy Policy guide.
     */
    public function addPrivacyPolicyContent(): void
    {
        if (! function_exists('wp_add_privacy_policy_content')) {
            return;
        }

        wp_add_privacy_policy_content(
            'Quotlet - Request a Quote for WooCommerce',
            wp_kses_post(wpautop(sprintf(
                /* translators: %s: link to the privacy notice */
                __('What this plugin stores and sends is described at %s.', 'quotlet'),
                '<a href="https://plogins.com/quotlet/privacy/">plogins.com/quotlet/privacy/</a>',
            ))),
        );
    }
}
