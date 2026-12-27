/**
 * Drops the empty script webpack writes for an entry that is only a stylesheet.
 *
 * The block has no front-end script: the `view` entry builds build/view.css, and build/view.js with its
 * view.asset.php would be unused files in the package. The build fails if the entry ever holds real
 * JavaScript, so a script can never be dropped silently.
 */
class StyleOnlyEntryPlugin {
	constructor(entry) {
		this.entry = entry;
	}

	apply(compiler) {
		const { Compilation, WebpackError } = compiler.webpack;

		compiler.hooks.thisCompilation.tap('StyleOnlyEntryPlugin', (compilation) => {
			compilation.hooks.processAssets.tap(
				{ name: 'StyleOnlyEntryPlugin', stage: Compilation.PROCESS_ASSETS_STAGE_REPORT + 1 },
				() => {
					const chunk = compilation.entrypoints.get(this.entry).getEntrypointChunk();
					const modules = [...compilation.chunkGraph.getChunkEntryModulesIterable(chunk)];

					if (modules.some((module) => !/\.(sc|sa|c)ss$/.test(module.nameForCondition() || ''))) {
						compilation.errors.push(new WebpackError(`StyleOnlyEntryPlugin: "${this.entry}" is not only a stylesheet.`));
						return;
					}

					[`${this.entry}.js`, `${this.entry}.asset.php`].forEach((file) => compilation.getAsset(file) && compilation.deleteAsset(file));
				}
			);
		});
	}
}

module.exports = StyleOnlyEntryPlugin;
