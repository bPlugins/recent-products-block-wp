import { __ } from '@wordpress/i18n';
import './post.scss';

window.wrpbCopyShortcode = id => {
	var input = document.querySelector('#wrpbAdminShortcode-' + id + ' input');
	var tooltip = document.querySelector('#wrpbAdminShortcode-' + id + ' .wrpbTooltip');
	input.select();
	input.setSelectionRange(0, 30);
	document.execCommand('copy');
	tooltip.textContent = __('Copied Successfully!', 'recent-products-block');
	setTimeout(() => {
		tooltip.textContent = __('Copy To Clipboard', 'recent-products-block');
	}, 1500);
}
