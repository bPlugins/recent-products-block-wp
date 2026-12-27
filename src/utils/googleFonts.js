/**
 * Google Fonts follow the "Load Google Fonts" setting (Recent Products > Dashboard > Settings), which is off
 * until an administrator turns it on. inc/class-wrp-settings.php prints window.wrpbGoogleFonts before the
 * editor script; where it is missing, Google Fonts stay off. On the front end PHP loads the fonts.
 */
import { setGoogleFonts } from '../../../bpl-tools/utils/googleFonts';
import { getTypoCSS } from '../../../bpl-tools/utils/getCSS';

const { enabled = false, settingsUrl = '' } = window.wrpbGoogleFonts || {};

setGoogleFonts({ enabled: true === enabled, settingsUrl });

/**
 * @import rules for the fonts a block uses in the editor preview; '' while Google Fonts are off.
 */
export const getFontImports = ({ isTitle, isPrice, isAddToCartBtn, titleTypo, priceTypo, addToCartTypo }) => [...new Set(
	[isTitle && titleTypo, isPrice && priceTypo, isAddToCartBtn && addToCartTypo]
		.filter(Boolean)
		.map(typo => getTypoCSS('', typo).googleFontLink)
)].join('');
