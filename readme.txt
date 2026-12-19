=== Quotlet - Request a Quote for WooCommerce ===
Contributors: motylanogha
Tags: request a quote, request a quote button, woocommerce request for quote, quote request, hide price
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Requires Plugins: woocommerce
Stable tag: 1.3.16
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let customers request a quote instead of buying directly, ideal for B2B and made-to-order.

== Description ==

Quotlet turns WooCommerce products into quote requests. On quote-enabled
products it swaps the add-to-cart button for an **Add to quote** button, and can
hide the price as well. Customers collect the products they want into a quote
list and send their details through a short request form. Each submission is
emailed to you and saved as a private record you can open in wp-admin.

It suits B2B stores, wholesale, bulk orders and made-to-order products where
prices are negotiated rather than fixed.

The code, releases and issue tracker live on GitHub: [github.com/wppoland/quotlet](https://github.com/wppoland/quotlet); bug reports and pull
requests are welcome there.

= Documentation and links =

* **Documentation**: [plogins.com/quotlet/docs/](https://plogins.com/quotlet/docs/)
* **Plugin page**: [plogins.com/quotlet/](https://plogins.com/quotlet/)
* **Source code**: [github.com/wppoland/quotlet](https://github.com/wppoland/quotlet)
* **Bug reports and feature requests**: [github.com/wppoland/quotlet/issues](https://github.com/wppoland/quotlet/issues)
* **Quotlet Pro**: [plogins.com/quotlet-pro/](https://plogins.com/quotlet-pro/)


= Features =

* Two quote modes: enable quotes for **selected products** or for **all products**.
* Per-product toggle in the product editor (selected mode).
* Replaces the add-to-cart button with an **Add to quote** button on product pages and listings.
* Variable products: on the product page the shopper picks the options (colour, size and so on) and the chosen variation goes on the quote list, the request email and the stored request.
* Optionally hides the price on quote-enabled products.
* Per-visitor quote list stored in a cookie, so logged-out shoppers can use it without an account.
* A `[estimate_quote]` shortcode that shows the quote list and a request form (name, email, company, message).
* Quantity editing and per-item removal on the quote page.
* On submit, emails the recipient you set and saves the request as a private custom post type.
* Sends the customer a confirmation email listing the requested products.
* Links your privacy policy page under the request form, and adds stored quote requests to the WordPress personal data export and erase tools.
* Configurable recipient email and storefront button text.
* The add-to-quote flow works without JavaScript; the markup uses labels and ARIA attributes and reflows on small screens.
* Ships with a POT file for translation; translations come from translate.wordpress.org language packs.
* Declares HPOS and cart/checkout blocks compatibility.
* On delete, removes its own options and all saved quote requests. The per-product quote switch and your quote page stay.

= The [estimate_quote] shortcode =

Create a page (e.g. "Request a Quote") and add the shortcode:

`[estimate_quote]`

The page shows the current quote list and the request form. When the list is
empty it shows a short message with a link back to the shop instead.

= Works with other Plogins plugins =

* [Shortlist - Wishlist for WooCommerce](https://plogins.com/plogins-shortlist/) - the wishlist gets a "Request a quote for these items" button that adds the saved quote products to the quote, each once, and opens the quote page. Saved items that are not quote products are left out, and a note says how many.
* [Shelfora - Catalog Mode for WooCommerce](https://plogins.com/shelfora/) - when catalog mode hides add to cart, quote products show one Add to quote button in its place, on product pages and in shop loops. Needs Shelfora 1.1.7 or later.

Reporting a security issue: email security@wppoland.com, and under our [coordinated disclosure policy](https://plogins.com/security/) we acknowledge reports within 72 hours, assess within 5 working days, and aim to patch or withdraw a confirmed critical issue within 7 days. Security updates are provided for 5 years from the release of each major version.

== Quotlet Pro ==

Quotlet Pro is a separate paid plugin that extends Quotlet.

Included in Quotlet:

* Two quote modes
* Per-product toggle
* Add to quote button
* Price hiding
* Guest quote list

Quotlet Pro adds:

* Ask about this product
* File attachments on enquiries
* Counter-offers with Accept and pay
* Quote on out of stock
* Quote mode by role and category
* CSV export
* PDF quotes
* Quote-to-order
* Quote requests in My Account
* CRM webhooks
* Qualification questions

The free edition is not a trial and its features stay available without a time limit.

* **Quotlet Pro** - [plogins.com/quotlet-pro/](https://plogins.com/quotlet-pro/)
* **Compare editions and pricing** - [plogins.com/quotlet-pro/pricing/](https://plogins.com/quotlet-pro/pricing/)
* **PRO documentation** - [plogins.com/quotlet-pro/docs/](https://plogins.com/quotlet-pro/docs/)

== Installation ==

1. Upload the plugin to `/wp-content/plugins/quotlet`, or install via Plugins > Add New.
2. Activate it. WooCommerce must be active.
3. Go to **WooCommerce > Request a Quote** and choose your quote mode and options.
4. Create a page with the `[estimate_quote]` shortcode to host the quote list and request form.
5. In "selected" mode, edit a product and tick **Enable quote requests** in the Product data box.

== Frequently Asked Questions ==

= Does it require WooCommerce? =

Yes. WooCommerce must be installed and active.

= Where do quote requests go? =

Each submission is emailed to the recipient you set (or the site admin email by
default) and saved as a private "Quote Request" record under the WooCommerce
menu in wp-admin.

= Can I enable quotes for only some products? =

Yes. Set the quote mode to "Selected products only" and tick **Enable quote
requests** on each product you want. Choose "All products" to apply it store-wide.

= Does the quote list work for logged-out visitors? =

Yes. The list is stored in a cookie per visitor, so no account is required.

= Can I hide prices on quote-enabled products? =

Yes. Quotlet can hide product prices while shoppers build a quote list and submit a request.


= Can customers request a quote for a specific variation? =

Yes. On a variable product page the Add to quote button comes with a choice for each option. The chosen variation and its options are saved on the request. Only enabled, in-stock variations of a quote-enabled product can be added. From a shop listing, Add to quote adds the product without a variation.

= Does the customer get an email? =

Yes. After sending the form the customer gets a confirmation listing the requested products. Replies to it go to the recipient you set.

= How does it handle personal data requests? =

Quote requests are included in **Tools > Export Personal Data** and **Tools > Erase Personal Data**, matched by the request email or the account that sent it. Erasing anonymises the name, email, company, message and extra answers; the request and its product lines stay for your records. The request form shows a link to your privacy policy page when you have set one under **Settings > Privacy**.

= Does it work with Shortlist and Shelfora? =

Yes, with no setting. With Shortlist active and quote requests on, the wishlist shows a "Request a quote for these items" button whenever it holds at least one quote product. With Shelfora catalog mode on, quote products show Add to quote where add to cart was, as one button.

= Does this plugin work on WordPress Multisite? =

Yes. This plugin is compatible with WordPress Multisite. Network activate it or activate it on individual sites; each site keeps its own settings and data.

== Screenshots ==

1. The Add to quote button replacing add-to-cart on a product.
2. The quote page: list, quantities and the request form.
3. The Quotlet settings screen under WooCommerce.
4. Stored quote requests in wp-admin.

== External Services ==

This plugin does not connect to, send data to, or load anything from any external service. Everything runs on your own site. Quote requests are saved locally as private `estimate_quote` posts with the customer's details (name, email, company and chosen items) kept in `_estimate_*` post meta, the per-product opt-in lives in the `_estimate_quote_enabled` meta key, and settings are stored in the `estimate_settings` option. Shoppers' in-progress quote lists are held in a first-party cookie on your domain, not on any third-party server. When a quote is submitted, the notification email is sent through WordPress's own `wp_mail()` to the recipient you configure (the site admin email by default), and a confirmation goes to the email address the customer entered; no other delivery service is involved. The bundled CSS and JavaScript are served from the plugin folder, with no remote CDN, fonts, maps or analytics.

== Translations ==

Quotlet is fully translatable and ships the `quotlet.pot` template. Translations are delivered by WordPress.org language packs from translate.wordpress.org, which is where Polish, German and Spanish are being contributed; the package itself carries no compiled translation files.

== Privacy ==

Quotlet stores each quote request (name, email, company, message, chosen products, the account ID if logged in) as a private post in your WordPress database, keeps the visitor's quote list in a first-party cookie, emails the request to the shop and a confirmation to the visitor, and sends no data to external services. Deleting the plugin removes its options and every saved quote request. The per-product quote switch (`_estimate_quote_enabled`, no personal data) and your quote page stay.

Full details: [plogins.com/quotlet/privacy/](https://plogins.com/quotlet/privacy/)

== Changelog ==

= 1.3.16 =
* Fixed: deleting the plugin now also deletes saved quote requests (name, email, company, message). The per-product quote switch and the page that carries the quote shortcode stay, because the shop owner set them up.

= 1.3.15 =
* PRO notice (Polish): quotes the PRO buttons the way Quotlet Pro's Polish translation shows them ("Zadaj pytanie o ten produkt", "Zapisz i wyślij ofertę", "Zaakceptuj i zapłać").

= 1.3.14 =
* PRO notice card "Customer quote accounts" renamed to "Quote requests in My Account", which is what the PRO adds (a list in My Account). Removed an unused field from the PRO notice config that still carried old release wording.

= 1.3.13 =
* PRO notice on the settings screen: plainer wording and plain quotes in the feature cards.

= 1.3.12 =
* Plugins list shows shortcuts to the settings screens.

= 1.3.11 =
* Changed: dark styling follows the theme's color scheme instead of the visitor's operating system, so widgets stay light on light themes; older browsers keep the previous behaviour.

= 1.3.10 =
* Performance: the stylesheet and script now load only where quote buttons or the quote form render. Plain pages and posts load nothing from the plugin.

= 1.3.9 =
* Fixed: deleting the plugin on a multisite network now removes its settings from every site, not only the main one.

= 1.3.8 =
* Added: with Shelfora catalog mode hiding add to cart, quote products show the Add to quote button in its place, on product pages and in shop lists. Before, the two plugins could show two buttons or none, depending on which loaded first.
* Fixed: a wishlist holding exactly one quote product now shows the Request a quote button. A saved variation of a quote product now counts as a quote item and is added to the quote, once, instead of being counted as sold the usual way. A variation with an "any" attribute still needs its choice on the product page.

= 1.3.7 =
* Added: with Shortlist - Wishlist for WooCommerce active, the wishlist shows a Request a quote button that adds the saved quote products to the quote request and lands on the quote page. A note counts the saved items that are sold the usual way and are left out. The Shortlist line under Ecosystem integrations links to the plugin search on the Add Plugins screen when Shortlist is not installed.

= 1.3.6 =
* Security (medium): customer quote lists (shown by Quotlet PRO in My Account) match quote requests by the customer's user account only, not by email. WooCommerce does not verify an email change, so setting a guest's address on another account showed that guest's quotes. Quotes sent as a guest are no longer listed under an account created later with the same email; the estimate/customer_quotes filter can add them back.
* Security (low): the quote request form had no limit on how often it could be sent, so a script could use it to send the store's confirmation email to any address over and over. One visitor can now send one request every 30 seconds.
* Settings: a new Ecosystem integrations card shows whether Shortlist is active, and two new hooks (estimate_quote_thank_you, estimate_quote_list_actions) let companion plugins add to the quote page.

= 1.3.5 =
* Links point at the new plogins.com address and the renamed GitHub repository.

= 1.3.4 =
* The Upgrade to PRO links open the pricing page in the admin's language where plogins.com has one, and tell plogins.com which plugin the visit came from (utm_source, utm_medium and utm_campaign in the link). Nothing is sent from your site.
* Readme: the PRO section lists what the free plugin includes and what the paid edition adds as two lists, which WordPress.org can display (it does not display tables).

= 1.3.3 =
* Readme only: a PRO section with links to the paid edition.

= 1.3.2 =
* The Quotlet Pro card on the settings screen lists the current Pro features.

= 1.3.1 =
* Developer: new filter `estimate/is_quote_product` (bool, WC_Product) decides whether a product can be added to the quote list. Nothing changes unless code uses it.
* Developer: new filter `estimate/variation_requires_stock` (bool, WC_Product_Variation) lets other code accept an out-of-stock variation on the quote list. Default unchanged: out-of-stock variations are refused.

= 1.3.0 =
* Variable products can be quoted. The product page shows a choice for each option next to Add to quote; the variation and its options are stored on the list line, shown on the quote page, in the merchant email and on the request in wp-admin. A variation must be enabled, in stock and belong to the product, and an "any" option must be one the product offers.
* The customer gets a confirmation email listing the requested products. It carries only the store name and the product names, not text typed into the form, and replies go to the quote recipient.
* The request form links the site privacy policy page when one is set.
* Quote requests are part of the WordPress personal data export and erase tools. Erasing anonymises the contact details, message and extra answers and keeps the product lines.
* Development: the coding standards and static analysis configs pointed at the old main file name and text domain, so neither check ran.

= 1.2.1 =
* The Elementor widget has its own translatable title. It reused the settings menu label, so in Polish the widget was called "Ustawienia zapytań ofertowych" (quote request settings).

= 1.2.0 =
* Elementor widget "Request a Quote": place the quote list and request form with the Elementor editor. It renders the same [estimate_quote] output and only loads when Elementor is active.
* Add to quote also finds a quote page built with that widget. Elementor keeps the widget out of the page content, so such a page was never found and the button landed on the shop page.

= 1.1.9 =
* Add to quote now lands on the page that holds the [estimate_quote] shortcode. The page was never recorded, so every click ended on the shop page with no sign the product had been added.
* Block themes: the add-to-cart form block on a quote product is replaced by the Add to quote button. The native Add to cart button used to stay, with the quote link printed as plain text next to the price.
* Quote products can no longer be bought directly. A link such as ?add-to-cart= or a leftover cart item put them in the cart with their hidden price; WooCommerce now refuses them and drops them from an existing cart.
* Readme: removed the false claims of a bundled Polish translation and that the plugin is not on WordPress.org. The PRO card no longer lists custom quote fields, which are not built.

= 1.1.8 =
* Security (low): quote requests are now shop manager data only. Any Editor could list, open, edit and delete every customer's quote request, with their name, email and company, by opening the quote screens directly; every quote request permission now requires the manage_woocommerce capability.

= 1.1.7 =
* Screenshots retaken under the Quotlet name; the fourth shows the list of stored quote requests.

= 1.1.6 =
* The quote list only keeps published, non password protected, quote-enabled products. A hand-edited list cookie could show the names of draft, private or password protected products on the quote page and in the request email.
* The quote list refuses variation ids: the add link only sends products, and a variation id could reveal the name of a hidden parent product.

= 1.1.5 =
* The upgrade notice's "Coming soon" and "Get notified" labels are English source strings for every language; Polish sites used to get their own Polish source text, which translators in other languages then saw untranslated.

= 1.1.4 =
* The quote form's extra fields are now read from the request in the same step that checks the form's security token, and the quantity inputs are sanitised as they are read. A quote list update with an expired token now shows an error instead of doing nothing.

= 1.1.3 =
* Renamed to Quotlet, a plain English name in place of the Esperanto one. The text domain and the plugin folder follow the name; the stored settings, options and every hook are unchanged.

= 1.1.2 =
* The readme still called the plugin Estimate in two places, including a screenshot caption, after the rename to Quotlet. The screenshot of the settings screen was recaptured so its heading matches the plugin name.

= 1.1.1 =
* Belt-and-braces capability check on the product-level quote setting. WooCommerce already checks it before firing the save, but the guard now sits in the file that does the writing.

= 1.1.0 =
* Renamed to Takso. The WordPress.org review team asks a plugin name to lead with a distinctive, coined identifier rather than a generic descriptive word. Takso is Esperanto for an assessment. The text domain follows the name; the stored data, the settings and every hook are unchanged.

= 1.0.14 =
* Fixed: the PRO upgrade promo kept selling to people who had already bought the paid edition. Only the banner could be dismissed, so the sidebar promo and the locked feature cards followed a paying customer around for good. The promo now checks whether the paid edition is active and steps aside when it is.
* Fixed: arrow glyphs in the admin menu paths, and in the strings handed to translators. An arrow inside a translatable string makes the glyph every translator's problem and changes the layout in any locale that drops it.

= 1.0.13 =
* Fixed: deleting the plugin left the per-user "dismiss" flag from the PRO notice in the database. Uninstall now removes it for every user, not just the one who dismissed it.

= 1.0.12 =
* The translation template was regenerated. It still named an older version of the plugin and pointed at source lines that had since moved, which is what translation tools read to show a string in context.

= 1.0.11 =
* Renamed to Plogins Estimate - Request a Quote for WooCommerce so the name leads with the brand rather than a generic word, which is what the WordPress.org plugin review team asks for. The plugin slug is unchanged.

= 1.0.10 =
* Added: the `estimate/quote_form_fields` filter, so an add-on can append its own qualification questions (text, textarea, select, checkbox) to the quote request form. Answers are validated server-side, saved with the request, shown in the merchant notification email and in the quote's wp-admin detail screen, and readable by key through `QuoteRequest::answers()` for anything downstream that needs them, such as a CRM webhook payload.
* Note: this closes a gap where a paid add-on (Plogins Estimate Pro) shipped and sold this exact feature against a version of this filter that only ever existed on an unreleased development branch. Every install that updates to 1.0.10 or later now has the real thing.

= 1.0.9 =
* Tested against WordPress 7.1. Verified by activating this build on a clean 7.1 install with WooCommerce 11.1, not by editing the header.

= 1.0.8 =
* Fixed the PRO promo on the settings screen quoting a price in PLN. PRO is priced and charged in EUR, so an admin on a Polish site was shown a zloty amount and then billed in euro, and the zloty figure was a fixed conversion that drifted from the real charge as the rate moved. The promo now shows the euro price that is actually taken.

= 1.0.7 =
* Translations: restored the Estimate brand name in the German catalogue and reworded the sentences it had broken.
* Translations: made the Spanish catalogue consistently informal (tú) and switched "cotización" to "presupuesto" to match the rest of the family.

= 1.0.4 =
* Translations: completed Polish, German and Spanish for the PRO upgrade panel.

= 1.0.3 =
* Accessibility improvements to the admin and storefront markup.
* Fixed low-contrast admin headings under an OS dark-mode preference.

= 1.0.2 =
* Added bundled Polish, German and Spanish translations for the plugin interface.

= 1.0.1 =
* First stable release.
= 0.1.2 =
* Renamed to Plogins Estimate for WooCommerce for a more distinctive plugin name.

= 0.1.1 =
* Store the submitting user ID on quote requests when the shopper is logged in.
* Add `estimate/customer_quotes` filter and `estimate/quote_created` action for PRO customer accounts.

= 0.1.0 =
* Initial release: quote modes (selected/all), Add to quote button, price hiding, per-visitor quote list, `[estimate_quote]` page with request form, merchant email and a private quote-request record.

== Upgrade Notice ==

= 1.3.6 =
Security release. Another account could read a guest's quotes by using the guest's email, and the quote request form could be used to send repeated emails to any address. Update, nothing else to do.

= 1.1.8 =
Security release. Users with the Editor role could open customers' quote requests, including their contact details, by direct link. Only shop managers and administrators can now. Update, nothing else to do.
