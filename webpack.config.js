const path = require('path');
const webpack = require('webpack');
const defaultConfig = require('@wordpress/scripts/config/webpack.config');
const ESLintPlugin = require('eslint-webpack-plugin');
const AssetPhpGuardPlugin = require('./tools/asset-php-guard-plugin');
const PrefixClassesPlugin = require('./tools/prefix-classes-plugin');
const ScopeEditorCssPlugin = require('./tools/scope-editor-css-plugin');
const StyleOnlyEntryPlugin = require('./tools/style-only-entry-plugin');

const bplTools = path.resolve(__dirname, '../bpl-tools');
const tool = name => path.resolve(__dirname, 'tools', name);

const plugins = defaultConfig.plugins.filter(p => {
	if (Object.values(p).length === 2 && Object.values(p)?.[1]['filename'] && Object.values(p)?.[1]['filename'] === '[name]-rtl.css') {
		return false;
	}
	return true;
});

/**
 * Custom webpack plugin to remove @import url() rules that load remote Google Fonts.
 * Required for WordPress.org compliance — plugins must not load remote CSS/JS assets.
 * This strips the import from the final built CSS without modifying the shared bpl-tools library.
 */
class RemoveGoogleFontsPlugin {
	apply(compiler) {
		compiler.hooks.compilation.tap('RemoveGoogleFontsPlugin', (compilation) => {
			compilation.hooks.processAssets.tap(
				{
					name: 'RemoveGoogleFontsPlugin',
					stage: webpack.Compilation.PROCESS_ASSETS_STAGE_OPTIMIZE_SIZE,
				},
				(assets) => {
					Object.keys(assets).forEach((filename) => {
						if (filename.endsWith('.css')) {
							const source = assets[filename].source();
							const updated = source.replace(
								/@import\s+url\([^)]*fonts\.googleapis\.com[^)]*\);?/gi,
								'/* Google Fonts import removed for WordPress.org compliance */'
							);
							if (source !== updated) {
								assets[filename] = new webpack.sources.RawSource(updated);
							}
						}
					});
				}
			);
		});
	}
}

module.exports = {
	...defaultConfig,
	entry: {
		...defaultConfig.entry(),
		front: './src/front.scss',
		view: './src/style.scss',
		'admin-dashboard': './src/admin/dashboard.js',
		'admin-post': './src/admin/post.js'
	},
	resolve: {
		...defaultConfig.resolve,
		// bpl-tools (../bpl-tools, outside this folder) finds its packages in this plugin's node_modules first,
		// so package-lock.json fixes their versions and every build is the same.
		modules: [path.resolve(__dirname, 'node_modules'), 'node_modules'],
		alias: {
			...defaultConfig.resolve?.alias,
			immer: path.resolve(__dirname, 'node_modules/immer')
		}
	},
	module: {
		...defaultConfig.module,
		rules: [
			...defaultConfig.module.rules,
			// bpl-tools strings have no text domain: add 'recent-products-block' to each call that lacks one.
			{
				test: /\.js$/,
				include: bplTools,
				exclude: /node_modules/,
				enforce: 'pre',
				use: [tool('add-text-domain-loader.js')]
			},
			// Side and device names of three bpl-tools controls, translated.
			{
				test: /[\\/](BoxControl[\\/]BoxControl|Device[\\/]Device|BDevice[\\/]BDevice)\.js$/,
				include: bplTools,
				enforce: 'pre',
				use: [tool('translate-labels-loader.js')]
			},
			// The padlock, key and crown icons stay out of the bundle: nothing in this plugin is locked.
			{
				test: /[\\/]utils[\\/]icons\.js$/,
				include: bplTools,
				enforce: 'pre',
				use: [tool('drop-lock-icons-loader.js')]
			},
			// A method that fetches a URL and that nothing calls.
			{
				test: /[\\/]utils[\\/]common\.js$/,
				include: bplTools,
				enforce: 'pre',
				use: [tool('drop-unused-code-loader.js')]
			},
			// Saved colors are checked before the ColorsControl swatches show them.
			{
				test: /[\\/]Components[\\/]ColorsControl[\\/]ColorsControl\.js$/,
				include: bplTools,
				enforce: 'pre',
				use: [tool('safe-color-indicator-loader.js')]
			}
		]
	},
	plugins: [
		...plugins,
		new ESLintPlugin(),
		new RemoveGoogleFontsPlugin(),
		// ABSPATH guard in every generated *.asset.php.
		new AssetPhpGuardPlugin(),
		// The global editor rules of bpl-tools scoped to this block; unused rules dropped.
		new ScopeEditorCssPlugin(),
		// bpl-tools class names get this plugin's prefix, in the scripts and the styles together.
		new PrefixClassesPlugin(),
		// build/front.css and build/view.css are the front-end stylesheets; there is no front-end script.
		new StyleOnlyEntryPlugin('front'),
		new StyleOnlyEntryPlugin('view')
	],
	optimization: {}
};
