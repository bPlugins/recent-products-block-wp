/**
 * Webpack loader (see webpack.config.js) for bpl-tools utils/common.js.
 *
 * Its SVG sanitizer has a sanitizeFile() method that fetches a URL. Nothing in this plugin calls it, but a class
 * method is never removed by the bundler. Fails the build when the method is no longer found.
 */
module.exports = function dropUnusedCodeLoader(source) {
	const method = /\n[ \t]*\/\/ Sanitize from a File object \/ URL\r?\n([ \t]*)async sanitizeFile\(file\) \{[\s\S]*?\n\1\}\r?\n/;

	if (!method.test(source)) {
		throw new Error(`drop-unused-code-loader: sanitizeFile() not found in ${this.resourcePath}. Check bpl-tools.`);
	}

	return source.replace(method, '\n');
};
