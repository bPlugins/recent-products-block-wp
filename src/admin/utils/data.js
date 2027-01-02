import { __, sprintf } from "@wordpress/i18n";
import { chatIcon, checkCircleIcon, moneyBackIcon, refreshIcon } from "../../../../bpl-tools/Admin/utils/icons";
import logo from "../../../assets/logo.png"
import thumbnail from "../../../assets/thumbnail.png"
import { changelogItem, plainText, toHtml } from "./text";


const slug = 'recent-products-block';

const SHORTCODE = '[wrpb id="123"]';
const PHP_EXAMPLE = `<?php echo do_shortcode('[wrpb id="YOUR_ID"]'); ?>`;

export const dashboardInfo = (info) => {
  const { version, adminUrl, deleteDataOnUninstall, uninstallNonce, googleFonts, googleFontsNonce } = info;



  return {
    name: __("Recent Products Block", "recent-products-block"),
    displayName: __("Recent Products Block for WooCommerce – Display Latest WooCommerce Products.", "recent-products-block"),
    description:
      __("Recent Products Block for WooCommerce is a block plugin by which you can showcase your WooCommerce Recently added product in block Widgets, or anywhere in the block editor area.", "recent-products-block"),
    slug,
    version,
    adminUrl,
    deleteDataOnUninstall,
    uninstallNonce,
    googleFonts,
    googleFontsNonce,
    displayOurPlugins: false,
    // Used for the checkout links of the Feature Comparison page.
    freemius: {
      product_id: 23056,
      plan_id: 38798,
      public_key: 'pk_e4706ce581c33e77292c9ac80d1fe'
    },
    media: {
      logo: `${logo}`,
      // banner: ``,
      thumbnail: `${thumbnail}`
    },
    pages: {

    },
  };
}

export const welcomeInfo = (adminUrl = "") => ({
  // Hero card keyword chips
  keywords: [__("WooCommerce", "recent-products-block"), __("Shortcode", "recent-products-block"), __("Responsive Grid", "recent-products-block")],
  keywordsLabel: __("Features", "recent-products-block"),

  // Getting Started tabbed steps
  gettingStarted: {
    tabs: [
      {
        key: "gutenberg",
        label: __("Gutenberg", "recent-products-block"),
        steps: [
          {
            num: 1,
            title: __("Add the Block", "recent-products-block"),
            body: toHtml(__("Open the block editor. Click <strong>+</strong> or type <strong>/Recent Products</strong>.", "recent-products-block")),
            link: { url: `${adminUrl}post-new.php`, label: __("Open Editor", "recent-products-block") },
          },
          {
            num: 2,
            title: __("Configure Products", "recent-products-block"),
            body: toHtml(__("Set how many recent WooCommerce products to display, and filter them by stock or category.", "recent-products-block")),
          },
          {
            num: 3,
            title: __("Style the Cards", "recent-products-block"),
            body: toHtml(__("Show or hide the image, title, rating, and price, then set the colors, typography, and spacing.", "recent-products-block")),
          },
          {
            num: 4,
            title: __("Publish", "recent-products-block"),
            body: toHtml(__("Preview your product grid and publish when ready.", "recent-products-block")),
          },
        ],
      },
      {
        key: "shortcode",
        label: __("Shortcode", "recent-products-block"),
        steps: [
          {
            num: 1,
            title: __("Create a ShortCode", "recent-products-block"),
            body: toHtml(__("Go to <strong>Recent Products -> ShortCodes</strong> in your admin menu and click <strong>Add New</strong>.", "recent-products-block")),
            link: { url: `${adminUrl}post-new.php?post_type=wrpb`, label: __("Add New", "recent-products-block") },
          },
          {
            num: 2,
            title: __("Build & Publish", "recent-products-block"),
            body: toHtml(__("Configure the product grid and <strong>Publish</strong> the post.", "recent-products-block")),
          },
          {
            num: 3,
            title: __("Copy the Shortcode", "recent-products-block"),
            body: toHtml(sprintf(
              /* translators: %s: Shortcode example. */
              __("Go to <strong>Recent Products -> ShortCodes</strong> to find and copy the shortcode (e.g. <code>%s</code>).", "recent-products-block"),
              SHORTCODE,
            )),
            link: { url: `${adminUrl}edit.php?post_type=wrpb`, label: __("All ShortCodes", "recent-products-block") },
          },
          {
            num: 4,
            title: __("Paste & Display", "recent-products-block"),
            body: toHtml(__("Paste the shortcode into any post, page, widget, or page builder layout.", "recent-products-block")),
          },
        ],
      },
      {
        key: "elementor",
        label: __("Elementor", "recent-products-block"),
        steps: [
          {
            num: 1,
            title: __("Create a ShortCode", "recent-products-block"),
            body: toHtml(__("Go to <strong>Recent Products -> ShortCodes</strong> and click <strong>Add New</strong> to build and publish a product grid, then copy its shortcode.", "recent-products-block")),
            link: { url: `${adminUrl}post-new.php?post_type=wrpb`, label: __("Add New", "recent-products-block") },
          },
          {
            num: 2,
            title: __("Edit with Elementor", "recent-products-block"),
            body: toHtml(__("Open any post or page in the <strong>Elementor</strong> editor.", "recent-products-block")),
          },
          {
            num: 3,
            title: __("Add Shortcode Widget", "recent-products-block"),
            body: toHtml(__("Search for the <strong>Shortcode</strong> widget in the Elementor elements panel and drag it into your layout.", "recent-products-block")),
          },
          {
            num: 4,
            title: __("Paste Shortcode", "recent-products-block"),
            body: toHtml(sprintf(
              /* translators: %s: Shortcode example. */
              __("Paste your shortcode (e.g., <code>%s</code>) into the widget input field and save your changes.", "recent-products-block"),
              SHORTCODE,
            )),
          },
        ],
      },
      {
        key: "php",
        label: __("PHP", "recent-products-block"),
        steps: [
          {
            num: 1,
            title: __("Get the ID", "recent-products-block"),
            body: toHtml(__("Go to <strong>Recent Products -> ShortCodes</strong> and note the <strong>ID</strong> of the grid you want to embed.", "recent-products-block")),
            link: { url: `${adminUrl}edit.php?post_type=wrpb`, label: __("All ShortCodes", "recent-products-block") },
          },
          {
            num: 2,
            title: __("Copy PHP Function", "recent-products-block"),
            body: toHtml(
              sprintf(
                /* translators: %s: PHP function name. Keep <example />, it is replaced with the code. */
                __("Copy the WordPress <code>%s</code> function: <example />", "recent-products-block"),
                "do_shortcode",
              ),
              { example: <pre><code>{PHP_EXAMPLE}</code></pre> },
            ),
          },
          {
            num: 3,
            title: __("Insert in Template", "recent-products-block"),
            body: toHtml(sprintf(
              /* translators: 1: File name, 2: File name. */
              __("Open your theme or template files (e.g., <code>%1$s</code>, <code>%2$s</code>) in an editor.", "recent-products-block"),
              "single.php",
              "page.php",
            )),
          },
          {
            num: 4,
            title: __("Replace ID & Save", "recent-products-block"),
            body: toHtml(sprintf(
              /* translators: %s: Placeholder in the code example. */
              __("Paste the code into your PHP file and replace <code>%s</code> with the actual ID of your product grid.", "recent-products-block"),
              "YOUR_ID",
            )),
          },
        ],
      },
    ],
  },

  // Changelogs: changelogItem( badge type, label, text )
  changelogs: [
    {
      version: __("2.0.7 - 27 December, 2026", "recent-products-block"),
      type: "update",
      list: [
        changelogItem("Security", __("Security", "recent-products-block"), __("Draft, private, hidden, and password-protected products no longer appear in the block, and saved style values are checked. One block shows up to 60 products.", "recent-products-block")),
        changelogItem("Fix", __("Fix", "recent-products-block"), __("Pages with the block no longer crash when WooCommerce is not active.", "recent-products-block")),
        changelogItem("Fix", __("Fix", "recent-products-block"), __("The block works in the Widgets editor and the Customizer, and this dashboard works on WordPress 6.5.", "recent-products-block")),
        changelogItem("New", __("New", "recent-products-block"), __("\"Load Google Fonts\" setting, off by default.", "recent-products-block")),
        changelogItem("Update", __("Update", "recent-products-block"), __("Other blocks can be added to a ShortCode.", "recent-products-block")),
        changelogItem("Update", __("Update", "recent-products-block"), __("\"Delete plugin data on uninstall\" now works.", "recent-products-block")),
        changelogItem("Update", __("Update", "recent-products-block"), __("Removed the Freemius opt-in, the promotional banner, the Black Friday page, and the Our Plugins page.", "recent-products-block")),
      ],
    },
    {
      version: __("2.0.6 - 02 December, 2026", "recent-products-block"),
      type: "new",
      list: [
        changelogItem("New", __("New", "recent-products-block"), __("Added a Black Friday deal page with live sale prices; the promotional banner and plugin action link now open it.", "recent-products-block")),
      ],
    },
    {
      version: "2.0.5",
      type: "update",
      list: [
        changelogItem("Update", __("Update", "recent-products-block"), __("Added Black Friday & Cyber Monday (BFCM) promotional banner.", "recent-products-block")),
      ],
    },
    {
      version: __("2.0.4 –- 08 July, 2026", "recent-products-block"),
      type: "update",
      list: [
        changelogItem("Update", __("Update", "recent-products-block"), __("Added latest admin dashboard and updated UI.", "recent-products-block")),
      ]
    },
    {
      version: __("2.0.3 –- 02 June, 2026", "recent-products-block"),
      type: "update",
      list: [
        changelogItem("Update", __("Update", "recent-products-block"), __("Updated plugin guideline compliance issues.", "recent-products-block")),
        changelogItem("Improvement", __("Improve", "recent-products-block"), __("Improved readme structure and formatting.", "recent-products-block")),
      ]
    },
    {
      version: __("2.0.2 –- 22 May, 2026", "recent-products-block"),
      type: "fix",
      list: [
        changelogItem("Fix", __("Fix", "recent-products-block"), __("Fixed plugin guideline compliance issues.", "recent-products-block")),
        changelogItem("Improvement", __("Improve", "recent-products-block"), __("Improved readme structure and formatting.", "recent-products-block")),
        changelogItem("Fix", __("Fix", "recent-products-block"), __("Minor improvements and fixes.", "recent-products-block")),
      ]
    },
    {
      version: __("2.0.0 –- 17 Feb, 2026", "recent-products-block"),
      type: "new",
      list: [
        changelogItem("New", __("New", "recent-products-block"), __("Universal Shortcodes — compatible with all page builders.", "recent-products-block")),
        changelogItem("New", __("New", "recent-products-block"), __("2+ Ready-to-Use Product Templates (Pro).", "recent-products-block")),
        changelogItem("Update", __("Update", "recent-products-block"), __("Admin Dashboard updated.", "recent-products-block")),
      ]
    }
  ],
  changelogsLimit: 7,
  changelogsReadMoreLabel: __("View More Changelogs", "recent-products-block"),
});

export const demoInfo = {

  demos: [


    {
      title: __("Default", "recent-products-block"),
      url: 'https://bblockswp.com/demo/default-recent-products/'
    },
    {
      title: __("Theme-1 (Pro)", "recent-products-block"),
      url: 'https://bblockswp.com/demo/theme-1-recent-products/'
    },
    {
      title: __("Theme-2 (Pro)", "recent-products-block"),
      url: 'https://bblockswp.com/demo/theme-2-recent-products/'
    }



  ]
}

export const pricingInfo = {
  logo: `${logo}`,
  pluginId: 23056,
  planId: 38798,
  licenses: [1, 3, null],
  button: {
    label: __("Buy Now ➜", "recent-products-block"),
  },
  featured: {
    selected: 3,
  },
  // The same texts as the bpl-tools default, without its padlock icon: nothing in this plugin is locked.
  trustBadges: [
    { title: __("14 days money back", "recent-products-block"), body: __("Risk-free purchase", "recent-products-block"), icon: moneyBackIcon },
    { title: __("Lifetime updates", "recent-products-block"), body: __("On every plan", "recent-products-block"), icon: refreshIcon },
    { title: __("Priority support", "recent-products-block"), body: __("Get help when you need it", "recent-products-block"), icon: chatIcon },
    { title: __("Secure checkout", "recent-products-block"), body: __("Powered by Freemius", "recent-products-block"), icon: checkCircleIcon },
  ],
};

// Rows of the Feature Comparison page. A row is matched by its title, so both plans use the same list.
const freeFeatures = [
  { title: plainText(__("ShortCode to display recent products anywhere", "recent-products-block")) },
  { title: plainText(__("Query Products by Stock or Category", "recent-products-block")) },
  { title: plainText(__("Responsive Columns & Gap Controls", "recent-products-block")) },
  { title: plainText(__("Show/Hide Product Elements", "recent-products-block")) },
  { title: plainText(__("Color & Typography Settings", "recent-products-block")) },
  { title: plainText(__("Product Card Styling", "recent-products-block")) },
  { title: plainText(__("Section Padding & Background", "recent-products-block")) },
  { title: plainText(__("Fully Responsive Layout", "recent-products-block")) },
];

const proFeatures = [
  { title: plainText(__("2+ Ready-Made Templates", "recent-products-block")) },
  { title: plainText(__("Image Size & Fit Control", "recent-products-block")) },
  { title: plainText(__("Review Count Display", "recent-products-block")) },
];

// The plans and prices of the Pricing and Feature Comparison pages, in the shape of api.bplugins.com/wp-json/bpl/v1/products/23056.
export const productInfo = {
  id: "23056",
  plans: [
    {
      id: "38797",
      name: "free",
      title: __("Free", "recent-products-block"),
      features: freeFeatures,
    },
    {
      id: "38798",
      name: "pro",
      title: __("Pro", "recent-products-block"),
      pricing: [
        { licenses: 1, lifetime: 29 },
        { licenses: 3, lifetime: 79 },
        { licenses: null, lifetime: 199 },
      ],
      features: [...freeFeatures, ...proFeatures],
    },
  ],
};
