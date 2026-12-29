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
 * bpl-tools classes with a general name that this plugin's own components use too (RENAME) become `wrpb…` as well:
 * `settingsCard` -> `wrpbSettingsCard`, `navLink` -> `wrpbNavLink`. src/ already writes the new names; here the
 * stylesheet and the markup of the bpl-tools components follow. The build fails when a name is no longer found.
 *
 * Runs after minification and after ScopeEditorCssPlugin, which works with the bpl-tools names.
 */
const ENTRIES = [['index.js', 'index.css'], ['admin-dashboard.js', 'admin-dashboard.css']];

const NAME = /\b(?:bPl|bpl)(?=[A-Z])/g;
const SPACING_CSS = /\.(m[tblr]\d+)(?![\w-])/g;
// In the script: only inside a className string, for example className:"mt20 mb5".
const CLASS_STRING = /(className(?::|:\w+=|=))"([^"]*)"/g;
const SPACING = /(^|\s)(m[tblr]\d+)(?=\s|$)/g;

// Names without the prefix, per script. `.active` and `.upgrade` of the dashboard belong to the header only.
const RENAME = {
	'index.js': ['activeTab'],
	'admin-dashboard.js': ['upgrade', 'navLink', 'active', 'heroRow', 'contentRow', 'planBadge', 'isFree', 'ghostBtn', 'settingsCard', 'settingsCardHead', 'settingsCardBody', 'settingsCardFoot', 'settingsToggle', 'settingsSaving', 'toggleRow', 'toggleLabel', 'toggleSlider', 'changelogBadge']
};

const ucFirst = (name) => name[0].toUpperCase() + name.slice(1);

const renameJs = (js, names) => js.replace(CLASS_STRING, (all, start, list) => `${start}"${list.split(' ').map((name) => names.includes(name) ? `wrpb${ucFirst(name)}` : name).join(' ')}"`);

const renameCss = (css, names) => names.reduce(
	(out, name) => out.replace(new RegExp(`\\.${name}(?![\\w-])`, 'g'), `.wrpb${ucFirst(name)}`),
	// The colours of the changelog labels: .changelogBadge.new -> .changelogBadge.wrpbBadgeNew (src/admin/utils/text.js).
	css.replace(/(\.changelogBadge\.)([a-z]+)/g, (all, start, type) => `${start}wrpbBadge${ucFirst(type)}`)
);

/** What is wrong with the names of RENAME in this build, or ''. */
const renameError = (js, css, names) => {
	const missing = names.filter((name) => !new RegExp(`\\.${name}(?![\\w-])`).test(css) || !js.includes(`wrpb${ucFirst(name)}`));
	const taken = names.filter((name) => css.includes(`.wrpb${ucFirst(name)}`));

	return missing.length || taken.length ? `not in the styles or the script: [${missing}], already in the styles: [${taken}]` : '';
};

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

						// `npm start` keeps class names in another form, so the check is for the production build.
						const error = 'production' === compiler.options.mode ? renameError(renameJs(prefixJs(oldJs), RENAME[jsName]), oldCss, RENAME[jsName]) : '';

						if (error) {
							compilation.errors.push(new WebpackError(`PrefixClassesPlugin: RENAME in ${jsName}: ${error}`));
							return;
						}

						compilation.updateAsset(jsName, new sources.RawSource(renameJs(prefixJs(oldJs), RENAME[jsName])));
						compilation.updateAsset(cssName, new sources.RawSource(renameCss(prefixCss(oldCss), RENAME[jsName])));
					});
				}
			);
		});
	}
}

module.exports = PrefixClassesPlugin;
