/**
 * Scopes the shared bpl-tools editor rules in the block's editor stylesheet to this plugin, and drops
 * rules for bpl-tools parts this plugin never renders (pattern from click-to-copy / chart-block).
 *
 * build/index.css is the block's editorStyle, so it loads on every block editor screen. bpl-tools'
 * Components/style.scss brings rules with generic or global selectors. bpl-tools itself is not
 * changed (other products use it); the emitted index.css is rewritten instead:
 *
 * - `svg.bPlBlockIcon` (block icon colour) is dropped: this block's icon has its own class (src/utils/icons.js, src/editor.scss).
 * - `.edit-post-visual-editor .editor-styles-wrapper { max-width }` is dropped (it changed every post's canvas).
 * - `[data-align=full]` max-width only for this block's wrapper (`.wp-block-wrp-recent-products`).
 * - The `.gap*` / `.mt*` / `.mb*` / `.ml*` / `.mr*` utilities and `.components-button.has-icon .dashicon`
 *   only inside the block's inspector tabs and bpl-tools popovers. `:where()` keeps their specificity.
 *
 * Unused rules: a rule whose selector names one of the CANDIDATE classes is dropped **only when that
 * class name appears nowhere in the JavaScript of the same build** (build/index.js for index.css,
 * build/admin-dashboard.js for admin-dashboard.css). So a class this plugin or a bpl-tools component it uses
 * renders is always kept, also when a later change starts using it.
 *
 * Dashboard rules for parts that need data this plugin does not have are dropped although the script mentions
 * them (NO_DATA): the video links need a `video` in src/admin/utils/data.js, the billing switch a plan with more
 * than one billing cycle. The build fails if that data is ever added, so the rules cannot go missing.
 *
 * Rules for WordPress components the block settings never show (CORE_UNUSED: date and time pickers, the toggle
 * group, checkboxes, radio buttons, notices, token fields) and unused button looks (BUTTON_UNUSED) are dropped, and selectors with a generated class such as `.css-5p7d2w-ThumbWrapper` too: that name
 * belongs to one WordPress version, and the `.components-*` selector next to it does the work. The build fails
 * if the script ever uses one of these components.
 *
 * Keyframes that no rule and no script names are dropped too. `.added_to_cart` is dropped from index.css only:
 * WooCommerce adds that link after a click in the shop, never in the editor preview. view.css keeps it.
 *
 * Runs after minification.
 */
const fs = require('fs');
const path = require('path');
const postcss = require('postcss');

const BLOCK_WRAPPER = '.wp-block-wrp-recent-products';
const INSIDE = ':where(.bPlTabPanel,.bPlDropdownPopover)';
const UTILITY = /^\.(gap|mt|mb|ml|mr)\d+$/;

// Classes that may be unused; each is kept if the bundle mentions it (see above).
const CANDIDATE = /\.(CalendarDay\w*|DayPickerNavigation\w*|helpItem|helpTooltip|rateUs|bPlAutoTab|bPlToolbar|bPlColorPopover|bPlCustomPopover\w*|flex[1-6]|onSale|bPlNowEditing|gap\d+|m[tblr]\d+|dangerBadge|bPlVideoModal\w*|closeModal|settingsStatus\w*|dangerZone|isArmed|settingsCardBody|cleanup\w*|settingsWarn|settingsConfirmModal|confirm\w*|pricingLicense\w*|pricingMultiPlanFeatures|pricingFeatureCheck|pricingLoadingSpinner|bPlDashboardPricingLoading|bPlDashboardFeatureCompareLoading|fcSpinner|bPlDashboardButtons|bPlDashboardContainer|bPlDashboardDemosGallery|bPlInspectorInfo|bPlMediaArea\w*|bPlMediaPlaceholder\w*|bPlUrlInput\w*|badge|bplItemTitle|addItem|itemAction|removeItem|duplicateItem|mini)(?![\w-])/g;

const NO_DATA = /\.(playBtn|bannerCaption|videoBtn|pricingCycle(Wrap)?|fcCycle(Wrap)?)(?![\w-])/;

const CORE_UNUSED = /\.components-(datetime|toggle-group-control|checkbox-control|radio-control|notice|form-token-field)|\.css-[a-z0-9]+-[A-Z]/;
const CORE_COMPONENT = /ToggleGroupControl|Date(Time)?Picker|TimePicker|CheckboxControl|RadioControl|FormTokenField|\bNotice\b/;

// Looks of the bpl-tools Button that the dashboard never asks for: it uses the default, primary.
const BUTTON_UNUSED = /\.bPlButton\.(variant-(secondary|danger)|outline|white|size-\w+)|\.linkButton/;
const BUTTON_LOOK = /\b(variant:"(secondary|danger)"|className:"[^"]*\b(outline|white|linkButton)\b|size:"(small|large|sm|lg)")/;

const checkNoData = () => {
	const data = fs.readFileSync(path.resolve(__dirname, '../src/admin/utils/data.js'), 'utf8');
	const cycles = new Set([...data.matchAll(/\b(monthly|annual|lifetime)["']?\s*:/g)].map((m) => m[1]));

	if (!cycles.size) {
		throw new Error('ScopeEditorCssPlugin: no price found in src/admin/utils/data.js.');
	}

	if (/\bvideo\b/.test(data) || cycles.size > 1) {
		throw new Error('ScopeEditorCssPlugin: the dashboard data has a video or a second billing cycle now. Remove its classes from NO_DATA.');
	}
};

const FILES = { 'index.css': 'index.js', 'index-rtl.css': 'index.js', 'admin-dashboard.css': 'admin-dashboard.js', 'dashboard-rtl.css': 'admin-dashboard.js' };

const isUnused = (sel, js) => {
	const names = [...sel.matchAll(CANDIDATE)].map((m) => m[1]);
	return names.some((name) => !new RegExp(`(^|[^\\w-])${name}($|[^\\w-])`).test(js));
};

const editorSelector = (js) => (sel) => {
	const s = sel.trim();
	if (isUnused(s, js) || CORE_UNUSED.test(s)) return null;
	if (/svg\.bPlBlockIcon$/.test(s)) return null;
	if (/\.added_to_cart$/.test(s)) return null;
	if (s === '.edit-post-visual-editor .editor-styles-wrapper') return null;
	if (s === '.block-editor-block-list__block[data-align=full]' || s === '.wp-block[data-align=full]') return `${BLOCK_WRAPPER}[data-align=full]`;
	if (UTILITY.test(s) || s === '.components-button.has-icon .dashicon') return `${INSIDE} ${s}`;
	return s;
};

const dashboardSelector = (js) => (sel) => (NO_DATA.test(sel) || BUTTON_UNUSED.test(sel) || isUnused(sel, js) ? null : sel.trim());

const rewriteCss = (css, map, js) => {
	const root = postcss.parse(css);
	root.walkRules((rule) => {
		if (rule.parent?.type === 'atrule' && /keyframes/i.test(rule.parent.name)) return;
		const next = [...new Set(rule.selectors.map(map).filter(Boolean))];
		if (!next.length) rule.remove();
		else rule.selectors = next;
	});
	const used = new Set();
	root.walkDecls(/animation/i, (decl) => decl.value.split(/[\s,]+/).forEach((word) => used.add(word)));
	root.walkAtRules(/keyframes$/i, (rule) => {
		if (!used.has(rule.params) && !js.includes(rule.params)) rule.remove();
	});
	return root.toString();
};

class ScopeEditorCssPlugin {
	apply(compiler) {
		checkNoData();
		const { Compilation, sources, WebpackError } = compiler.webpack;
		compiler.hooks.thisCompilation.tap('ScopeEditorCssPlugin', (compilation) => {
			compilation.hooks.processAssets.tap(
				{ name: 'ScopeEditorCssPlugin', stage: Compilation.PROCESS_ASSETS_STAGE_OPTIMIZE_INLINE },
				(assets) => {
					Object.entries(FILES).filter(([name, jsName]) => assets[name] && assets[jsName]).forEach(([name, jsName]) => {
						const js = assets[jsName].source().toString();
						if (name.startsWith('index') && CORE_COMPONENT.test(js)) {
							compilation.errors.push(new WebpackError(`ScopeEditorCssPlugin: ${jsName} uses ${js.match(CORE_COMPONENT)[0]} now. Remove its classes from CORE_UNUSED.`));
							return;
						}
						if (!name.startsWith('index') && BUTTON_LOOK.test(js)) {
							compilation.errors.push(new WebpackError(`ScopeEditorCssPlugin: ${jsName} uses ${js.match(BUTTON_LOOK)[0]} now. Remove it from BUTTON_UNUSED.`));
							return;
						}
						const map = name.startsWith('index') ? editorSelector(js) : dashboardSelector(js);
						const css = assets[name].source().toString();
						const next = rewriteCss(css, map, js);
						if (next !== css) compilation.updateAsset(name, new sources.RawSource(next));
					});
				}
			);
		});
	}
}

module.exports = ScopeEditorCssPlugin;
