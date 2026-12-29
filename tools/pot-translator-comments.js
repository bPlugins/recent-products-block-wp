/**
 * Puts the "translators:" comments of src/ into languages/recent-products-block.pot.
 *
 * The .pot is made from the built scripts, and the minifier drops comments, so a translator would not see
 * what a %s stands for. `npm run i18n-pot` runs this after WP-CLI. Fails when a commented string is not in the .pot.
 */
const fs = require('fs');
const path = require('path');

const POT = path.resolve(__dirname, '../languages/recent-products-block.pot');
const CALL = /\/\*\s*(translators:[^*]*?)\s*\*\/\s*__\(\s*("(?:[^"\\]|\\.)*")/g;

const walk = (dir) => fs.readdirSync(dir, { withFileTypes: true }).flatMap((e) => (e.isDirectory() ? walk(path.join(dir, e.name)) : [path.join(dir, e.name)]));

let pot = fs.readFileSync(POT, 'utf8').replace(/\r\n/g, '\n');

walk(path.resolve(__dirname, '../src')).filter((file) => file.endsWith('.js')).forEach((file) => {
	for (const [, comment, text] of fs.readFileSync(file, 'utf8').matchAll(CALL)) {
		const line = `msgid ${text}\n`;
		const at = pot.indexOf(line);

		if (at < 0) {
			throw new Error(`pot-translator-comments: ${text} is not in the .pot. Run "npm run build" first.`);
		}

		const start = pot.lastIndexOf('\n\n', at) + 2;

		if (!pot.slice(start, at).includes(`#. ${comment}\n`)) {
			pot = `${pot.slice(0, start)}#. ${comment}\n${pot.slice(start)}`;
		}
	}
});

fs.writeFileSync(POT, pot);
