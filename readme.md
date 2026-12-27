<p align="center">
  <a href="https://wordpress.org/plugins/recent-products-block/">
    <img src="https://ps.w.org/recent-products-block/assets/banner-1544x500.png" alt="Recent Products Block: latest WooCommerce products, shown automatically" width="100%">
  </a>
</p>

<h1 align="center">Recent Products Block for WooCommerce</h1>

<p align="center">
  Show your newest WooCommerce products anywhere in the WordPress block editor, or in any page builder with a shortcode.
</p>

<p align="center">
  <a href="https://wordpress.org/plugins/recent-products-block/"><img src="https://img.shields.io/wordpress/plugin/v/recent-products-block?label=WordPress.org&logo=wordpress&color=146ef5" alt="Version on WordPress.org"></a>
  <a href="https://wordpress.org/plugins/recent-products-block/advanced/"><img src="https://img.shields.io/wordpress/plugin/installs/recent-products-block?label=active%20installs&color=4527a4" alt="Active installs"></a>
  <a href="https://github.com/bPlugins/recent-products-block-wp/actions/workflows/ci.yml"><img src="https://github.com/bPlugins/recent-products-block-wp/actions/workflows/ci.yml/badge.svg?branch=main" alt="CI status"></a>
  <a href="https://www.gnu.org/licenses/gpl-3.0.html"><img src="https://img.shields.io/badge/license-GPLv3%2B-blue" alt="License: GPLv3 or later"></a>
</p>

<p align="center">
  <a href="https://wordpress.org/plugins/recent-products-block/"><strong>Download</strong></a> ·
  <a href="#getting-started">Getting started</a> ·
  <a href="#development">Development</a> ·
  <a href="https://wordpress.org/support/plugin/recent-products-block/">Support</a>
</p>

## Features

- **Product query:** set how many products to show (up to 60 per block) and filter them by category and stock status.
- **Responsive layout:** choose the number of columns for desktop, tablet and mobile, and set the column and row gaps.
- **Show or hide elements:** image, title, rating, price and add to cart button.
- **Styling:** typography, colors, background, border, shadow and spacing, all from the block sidebar.
- **Shortcode:** save a block as a ShortCode and use it in the classic editor or any page builder.
- **Works where blocks work:** posts, pages, the Widgets editor and the Customizer.
- **Privacy:** Google Fonts load only if an administrator turns them on. They are off by default.

Two more product card designs, Theme 1 and Theme 2, are available in the Pro version.

## Screenshots

| Block settings | Default layout |
| :---: | :---: |
| <img src="https://ps.w.org/recent-products-block/assets/screenshot-1.png" alt="Block settings panels in the editor sidebar" width="420"> | <img src="https://ps.w.org/recent-products-block/assets/screenshot-2.png" alt="Three products in the default layout" width="420"> |
| **Theme 1 (Pro)** | **Theme 2 (Pro)** |
| <img src="https://ps.w.org/recent-products-block/assets/screenshot-3.png" alt="Three products in the Theme 1 card design" width="420"> | <img src="https://ps.w.org/recent-products-block/assets/screenshot-4.png" alt="Three products in the Theme 2 card design" width="420"> |

## Requirements

| | Version |
| --- | --- |
| WordPress | 6.5 or newer (tested up to 7.2) |
| PHP | 7.4 or newer |
| WooCommerce | Must be installed and active |

## Getting started

1. In your WordPress admin, go to **Plugins > Add New** and search for **Recent Products Block**.
2. Install and activate it. WooCommerce must be active too.
3. Open a post or page in the block editor and add the **WooCommerce Recent Products** block.
4. Adjust the query, layout and style in the block sidebar, then publish.

### Using the shortcode

Create a ShortCode from the plugin's menu in the WordPress admin, copy its shortcode from the list, and paste it where you want the products:

```text
[wrpb id="123"]
```

Replace `123` with the ID of your own ShortCode.

## Development

The files in `build/` are compiled from `src/`. The build also needs [bpl-tools](https://github.com/bPlugins/bpl-tools), the component library shared by bPlugins plugins, in the same parent folder. You need Node.js 20 or newer.

```bash
git clone https://github.com/bPlugins/recent-products-block-wp recent-products-block
git clone --branch v3.1.2 https://github.com/bPlugins/bpl-tools bpl-tools

cd bpl-tools && npm install
cd ../recent-products-block && npm ci && npm run build
```

| Command | What it does |
| --- | --- |
| `npm run start` | Rebuilds while you work |
| `npm run build` | Creates the production build |
| `npm run lint` | Checks the JavaScript with ESLint |
| `npm run i18n` | Updates the translation template (needs WP-CLI) |

### Project structure

```text
index.php       Plugin entry: block, shortcode and post type
uninstall.php   Deletes plugin data, only if the user chose that
inc/            PHP classes: query, rendering, styles, settings
src/            Source of the block and the admin dashboard
build/          Compiled files that ship with the plugin
languages/      Translation template
tools/          Webpack build helpers
.github/        CI workflows and checks
```

### Branches

Changes move from `development` to `test` to `main` through pull requests. CI runs PHPCS and the WordPress Plugin Check on every push. Please open pull requests against `development`.

## Support

- **Questions and bugs:** [WordPress.org support forum](https://wordpress.org/support/plugin/recent-products-block/)
- **Feedback and feature requests:** [support@bplugins.com](mailto:support@bplugins.com)
- **Like the plugin?** [Leave a review](https://wordpress.org/support/plugin/recent-products-block/reviews/)

The full changelog and the list of external services are in [readme.txt](readme.txt).

## License

[GPLv3 or later](https://www.gnu.org/licenses/gpl-3.0.html). Made by [bPlugins](https://bplugins.com).
