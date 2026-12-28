#!/usr/bin/env node
/**
 * Release integrity checks (no build required):
 *  - src/block.json and build/block.json are semantically identical
 *  - every build file that block.json / index.php load exists
 *  - plugin header Version == RECENT_PRODUCTS_BLOCK_VERSION == readme.txt Stable tag
 *  - readme.txt has a changelog entry for the Stable tag
 */
const fs = require('fs');
const path = require('path');
const { isDeepStrictEqual } = require('util');

const root = path.resolve(__dirname, '..', '..');
const read = (p) => fs.readFileSync(path.join(root, p), 'utf8');
const exists = (p) => fs.existsSync(path.join(root, p));
const errors = [];

// block.json sync
if (!isDeepStrictEqual(JSON.parse(read('src/block.json')), JSON.parse(read('build/block.json')))) {
	errors.push('src/block.json and build/block.json differ: rebuild, or src was changed without building');
}

// build files that PHP / block.json load
const required = [
	'build/index.js', 'build/index.css', 'build/index.asset.php',
	'build/view.css', 'build/front.css',
	'build/admin-dashboard.js', 'build/admin-dashboard.css', 'build/admin-dashboard.asset.php',
	'build/admin-post.js', 'build/admin-post.css', 'build/admin-post.asset.php',
	'build/block.json', 'uninstall.php',
	...[...read('index.php').matchAll(/RECENT_PRODUCTS_BLOCK_DIR_PATH \. '([^']+)'/g)].map((m) => m[1]),
];
required.filter((f) => !exists(f)).forEach((f) => errors.push(`missing ${f}`));

// version consistency
const main = read('index.php');
const readme = read('readme.txt');
const header = main.match(/^\s*\*\s*Version:\s*([^\s]+)/m)?.[1];
const constant = main.match(/define\(\s*'RECENT_PRODUCTS_BLOCK_VERSION'\s*,\s*'([^']+)'\s*\)/)?.[1];
const stable = readme.match(/^Stable tag:\s*([^\s]+)/m)?.[1];

if (!header || !constant || !stable) {
	errors.push(`could not read versions (header=${header}, RECENT_PRODUCTS_BLOCK_VERSION=${constant}, Stable tag=${stable})`);
} else if (header !== constant || header !== stable) {
	errors.push(`version mismatch: header=${header}, RECENT_PRODUCTS_BLOCK_VERSION=${constant}, readme Stable tag=${stable}`);
} else if (!new RegExp(`^=\\s*${stable.replace(/\./g, '\\.')}\\b`, 'm').test(readme)) {
	errors.push(`readme.txt has no changelog entry "= ${stable} ..."`);
}

if (errors.length) {
	console.error('Integrity check FAILED:\n');
	errors.forEach((e) => console.error(`  ✖ ${e}`));
	process.exit(1);
}
console.log(`Integrity OK (version ${header}; block.json in sync; build files present).`);
