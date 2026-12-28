/**
 * Webpack loader (see webpack.config.js) for the two bpl-tools icon files, Admin/utils/icons.js and utils/icons.js.
 *
 * The padlock, key and crown icons mark locked or Pro features in other bPlugins products. This free plugin
 * locks nothing and shows none of them, but webpack keeps them in the bundle because the icons share one file.
 * Each becomes null, so a bpl-tools file that still imports one keeps working.
 * Fails the build when an icon is no longer found, so the removal can never stop working silently.
 */
module.exports = function dropLockIconsLoader(source) {
	const icons = /[\\/]Admin[\\/]utils[\\/]/.test(this.resourcePath) ? ['crownIcon', 'upgradeProIcon', 'lockIcon', 'keyIcon'] : ['crownIcon'];

	return icons.reduce((code, name) => {
		const icon = new RegExp(`export const ${name} = <svg[\\s\\S]*?</svg>;?`);

		if (!icon.test(code)) {
			throw new Error(`drop-lock-icons-loader: "${name}" not found in ${this.resourcePath}. Check the bpl-tools icons.`);
		}

		return code.replace(icon, `export const ${name} = null;`);
	}, source);
};
