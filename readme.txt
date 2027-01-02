=== Recent Products Block ===
Contributors: bplugins, abuhayat, shihabshamim
Donate link: https://www.buymeacoffee.com/abuhayat
Tags: block, woocommerce, recent products, latest products, gutenberg block
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 2.0.7
Requires PHP: 7.4
Requires Plugins:  woocommerce
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Plugin URI: https://github.com/bPlugins/recent-products-block-wp


Showcase recently added WooCommerce products anywhere in the Gutenberg editor with flexible display settings.

== Description ==

Recent Products Block for WooCommerce is a Gutenberg block plugin that allows you to showcase recently added WooCommerce products anywhere in your website using the block editor.

The plugin integrates seamlessly with the WordPress Gutenberg editor and provides flexible customization options to create attractive product showcases for your customers.




= Key Features =

* Shortcode support.
* Product query options.
* Filter products by category and stock status.
* Responsive column settings for desktop, tablet, and mobile.
* Custom column and row gap controls.
* Show or hide product elements such as image, title, rating, price, and add to cart button.



= How to use =

1. Install and activate WooCommerce.
2. Install and activate the Recent Products Block plugin.
3. Open the Gutenberg editor.
4. Add the “WooCommerce Recent Products” block from the Widgets category.
5. Customize the block settings from the right sidebar.
6. Publish and enjoy.

= Feedback =

Did you like this plugin? Do you have a feature request?

Please share your feedback with us:
support@bplugins.com

== Installation ==

= From Gutenberg Editor =

1. Go to the WordPress Block Editor.
2. Search for “WooCommerce Recent Products”.
3. Click on the block to add it.

= Download & Upload =

1. Download the plugin ZIP file.
2. Go to Plugins > Add New in your WordPress admin dashboard.
3. Click “Upload Plugin”.
4. Upload the `recent-products-block.zip` file.
5. Click “Install Now”.
6. Activate the plugin.

= Manual Installation =

1. Download and extract the plugin files.
2. Upload the plugin folder to the `/wp-content/plugins/` directory.
3. Activate the plugin through the Plugins menu in WordPress.

== Frequently Asked Questions ==

= Is the WooCommerce Recent Products plugin free? =

Yes, the plugin is completely free to use.

= Does it work with any WordPress theme? =

Yes, it works with all standard WordPress themes.

= Can I customize the block settings? =

Yes, all block settings can be customized from the Gutenberg editor sidebar.

= Can I reuse the block multiple times? =

Yes, you can use the block unlimited times on your website.

= Where can I get support? =

You can get support here:
https://wordpress.org/support/plugin/recent-products-block/

== Screenshots ==

1. Block Settings Panel
2. Default Layout
3. Theme 1 (Pro)
4. Theme 2 (Pro)

== Changelog ==

= 2.0.7 - 27 December, 2026 =
* Security: Draft, pending, private, hidden and password-protected products no longer appear in the block. One block shows up to 60 products.
* Security: Saved style values are checked before they are printed, and unexpected block values no longer break the page.
* Fixed: Fatal error on pages with the block when WooCommerce is not active.
* Fixed: The block works in the Widgets editor and the Customizer, and the dashboard works on WordPress 6.5.
* Fixed: "Delete plugin data on uninstall" now deletes the ShortCode posts and the plugin settings. It is off by default.
* New: "Load Google Fonts" setting, off by default.
* Updated: Other blocks can be added to a ShortCode.
* Updated: The dashboard no longer loads prices or demos from other sites. Demos open in a new tab.
* Updated: Prefixed class names. Sites that update also keep the old ones, so custom CSS keeps working.
* Fixed: Contributors and Authors can choose categories in the block settings.
* Fixed: Editors and shop managers can open Recent Products > ShortCodes.
* Fixed: A stock status that you switch off stays off, and the alignment "None" stays.
* Fixed: Product shadow, corner radius and border sides, image position, rem font sizes, theme colors, emptied spacing fields and full width now show as set. Blocks you do not change keep their look: the fix starts when you change that control.
* Fixed: A list of posts around the shortcode goes on with the right content.
* Updated: Product images without an alternative text use the product name.
* Updated: Side and device names in the block settings can be translated.
* Security: Visitors can no longer read the title of a ShortCode through the REST API.
* Updated: The category selector works with the keyboard.
* Updated: Compatible with WooCommerce High-Performance Order Storage.
* Removed: Freemius opt-in, promotional banner, Black Friday deal page and Our Plugins page.

= 2.0.6 - 02 December, 2026 =
* Added a Black Friday deal page with live sale prices; the promotional banner and plugin action link now open it.

= 2.0.5 =
* Added Black Friday & Cyber Monday (BFCM) promotional banner.

= 2.0.4 - 08 July, 2026 =
* Added the latest dashboard.

= 2.0.3 - 02 June, 2026 =
* Fixed plugin guideline compliance issues.
* Improved readme structure and formatting.

= 2.0.2 - 22 May, 2026 =
* Fixed plugin guideline compliance issues.
* Improved readme structure and formatting.
* Minor improvements and fixes.

= 2.0.0 - 17 February, 2026 =
* New: Shortcode, compatible with all page builders.
* New: 2+ ready-to-use product templates (Pro).
* Updated: Admin dashboard.

= 1.0.0 =

* Initial release.

== External services ==

The plugin connects to other services only in the cases described here. Nothing is sent when you install, activate or update it.

= Google Fonts =
Used only when an administrator turns on "Load Google Fonts" (Recent Products > Dashboard > Settings). It is off by default, also after an update. While it is on, on pages that show a block with a Google font chosen in its Typography, and in the block editor, the browser of the visitor or editor requests that font from fonts.googleapis.com and fonts.gstatic.com. This sends the IP address, browser details and the font name to Google.
Terms: https://developers.google.com/terms - Privacy: https://policies.google.com/privacy

= Freemius checkout =
Only when an administrator clicks a buy button on the plugin's Pricing or Feature Comparison page, the Freemius checkout (checkout.freemius.com) opens in a new browser tab to buy the Pro version. The browser sends its IP address and details, the plugin ID and the chosen plan to Freemius. Nothing is sent before that click.
Terms: https://freemius.com/terms/ - Privacy: https://freemius.com/privacy/

= bPlugins demo and support pages =
The demo, documentation, support and community links in the dashboard, the Plugins screen and the block settings open pages on bblockswp.com, bplugins.com, wordpress.org and facebook.com in the browser when a user who can edit posts (block settings) or an administrator (dashboard, Plugins screen) clicks them. As with any link, the opened site receives the browser's IP address and details. Nothing is loaded from these sites before a click.
Terms: https://bplugins.com/terms-of-service/ - Privacy: https://bplugins.com/privacy-policy/
Facebook terms: https://www.facebook.com/terms.php - Privacy: https://www.facebook.com/privacy/policy/


== Source code and build ==

The JavaScript and CSS in the `build` folder are compiled from human-readable source code that is not in the plugin zip. It is public:

* Plugin source: https://github.com/bPlugins/recent-products-block-wp (tag 2.0.7)
* bpl-tools, the component library shared by bPlugins plugins: https://github.com/bPlugins/bpl-tools (tag v3.1.2)

To build (Node.js 20 or newer):

1. Place the two repositories side by side in the same parent folder, named `recent-products-block/` and `bpl-tools/`:
`git clone --branch 2.0.7 https://github.com/bPlugins/recent-products-block-wp recent-products-block`
`git clone --branch v3.1.2 https://github.com/bPlugins/bpl-tools bpl-tools`
2. In `bpl-tools/`: `npm install`
3. In `recent-products-block/`: `npm ci && npm run build`

The source is in `src/` and the build helpers are in `tools/`.

Earlier versions: 2.0.4, 2.0.5 and 2.0.6 have tags of the same name. Their WordPress.org copies differ from the tagged commits only in the "Tested up to" line of `index.php` and in `readme.txt`.

Bundled third-party code:

* bpl-tools v3.1.2 (bPlugins), GPL-2.0-or-later: https://github.com/bPlugins/bpl-tools
* React Router 7.18.8, MIT: https://github.com/remix-run/react-router
* Immer 11.2.26, MIT: https://github.com/immerjs/immer
