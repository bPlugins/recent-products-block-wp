/**
 * Gives the class names of the shared bpl-tools components this plugin's own prefix in the built files:
 * `bPlPanelBody` -> `wrpbPanelBody`, `bplHamburger` -> `wrpbHamburger`, `mb5` -> `wrpb-mb5`.
 *
 * bpl-tools is shared by several bPlugins products. Its styles load on every block editor screen, so with two
 * products active each one also styled the other's panels. bpl-tools itself is not changed.
 *
 * The script and the stylesheet of an entry are rewritten together, so markup, styles and lookups such as
 * querySelectorAll('.bPlPanelBody') always agree. Only names starting with bPl/bpl and a capital letter are
 * touched: "bPlugins" and `bpl-*` ids stay.
 *
 * The dashboard's CSS variables are renamed the same way: `--bpl-dashboard-*` -> `--wrpb-dashboard-*`,
 * `--accent` -> `--wrpb-accent` (the script sets that one on the demo cards).
 *
 * Runs after minification and after ScopeEditorCssPlugin, which works with the bpl-tools names.
 */
const ENTRIES = [['index.js', 'index.css'], ['admin-dashboard.js', 'admin-dashboard.css']];

const NAME = /\b(?:bPl|bpl)(?=[A-Z])/g;
const SPACING_CSS = /\.(m[tblr]\d+)(?![\w-])/g;
// In the script: only inside a className string, for example className:"mt20 mb5".
const CLASS_STRING = /(className(?::|:\w+=|=))"([^"]*)"/g;
const SPACING = /(^|\s)(m[tblr]\d+)(?=\s|$)/g;

const VARIABLE = /--(?:bpl-(?=dashboard-)|(?=accent(?![\w-])))/g;

const prefixJs = (js) => js.replace(VARIABLE, '--wrpb-').replace(CLASS_STRING, (all, start, names) => `${start}"${names.replace(SPACING, '$1wrpb-$2')}"`).replace(NAME, 'wrpb');

const prefixCss = (css) => css.replace(VARIABLE, '--wrpb-').replace(SPACING_CSS, '.wrpb-$1').replace(NAME, 'wrpb');

class PrefixClassesPlugin {
	apply(compiler) {
		const { Compilation, sources, WebpackError } = compiler.webpack;

		compiler.hooks.thisCompilation.tap('PrefixClassesPlugin', (compilation) => {
			compilation.hooks.processAssets.tap(
				{ name: 'PrefixClassesPlugin', stage: Compilation.PROCESS_ASSETS_STAGE_OPTIMIZE_INLINE + 1 },
				(assets) => {
					ENTRIES.filter(([js, css]) => assets[js] && assets[css]).forEach(([jsName, cssName]) => {
						const oldJs = assets[jsName].source().toString();
						const oldCss = assets[cssName].source().toString();

						// Two names that become one would mix their styles.
						const names = new Set((oldJs + oldCss).match(/\b(?:bPl|bpl)[A-Z]\w*/g));
						const next = new Set([...names].map((name) => name.replace(NAME, 'wrpb')));
						const taken = [...next].filter((name) => new RegExp(`\\b${name}\\b`).test(oldJs + oldCss));

						if (next.size !== names.size || taken.length) {
							compilation.errors.push(new WebpackError(`PrefixClassesPlugin: class names clash in ${jsName} ${taken.join(', ')}`));
							return;
						}

						compilation.updateAsset(jsName, new sources.RawSource(prefixJs(oldJs)));
						compilation.updateAsset(cssName, new sources.RawSource(prefixCss(oldCss)));
					});
				}
			);
		});
	}
}

module.exports = PrefixClassesPlugin;
