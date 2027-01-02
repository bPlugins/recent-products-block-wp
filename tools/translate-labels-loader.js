/**
 * Webpack loader (see webpack.config.js) for three bpl-tools controls that show English names without gettext:
 * the sides of BoxControl (Radius, Padding, Margin) and the device buttons of Device and BDevice.
 *
 * Only the shown text changes: the saved keys (top, desktop) and the device name WordPress gets stay as they are.
 * Fails the build when a text is no longer found.
 */
const NAMES = ['Top', 'Right', 'Bottom', 'Left', 'Desktop', 'Tablet', 'Mobile'];

const REPLACE = {
	BoxControl: [["<div className='sideLabel'>{val}</div>", "<div className='sideLabel'>{wrpbLabel(val)}</div>"]],
	Device: [['aria-label={label}', 'aria-label={wrpbLabel(name)}'], ['title={label}', 'title={wrpbLabel(name)}']],
	BDevice: [
		['title={device[0].toUpperCase() + device.slice(1)}', 'title={wrpbLabel(device)}'],
		['title={value[0].toUpperCase() + value.slice(1)}', 'title={wrpbLabel(value)}'],
	],
};

module.exports = function translateLabelsLoader(source) {
	const file = this.resourcePath.match(/(\w+)\.js$/)[1];
	const code = REPLACE[file].reduce((text, [from, to]) => {
		if (text.split(from).length !== 2) {
			throw new Error(`translate-labels-loader: "${from}" not found once in ${this.resourcePath}. Check bpl-tools.`);
		}
		return text.replace(from, to);
	}, source);
	const labels = NAMES.map((name) => `${name.toLowerCase()}: wrpbI18n('${name}', 'recent-products-block')`).join(', ');

	return `import { __ as wrpbI18n } from '@wordpress/i18n';\n${code}\nfunction wrpbLabel(key) { return ({ ${labels} })[key] || key; }\n`;
};
