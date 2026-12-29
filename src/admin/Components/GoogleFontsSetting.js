import { useState, useEffect } from 'react';
import { __ } from '@wordpress/i18n';

import useWPAjax from '../../../../bpl-tools/hooks/useWPAjax';

/**
 * "Load Google Fonts" card of the Settings page. Off until an administrator turns it on.
 * Saved by the AJAX action wrpb_save_google_fonts (inc/class-wrp-settings.php).
 */
const GoogleFontsSetting = ({ googleFonts = false, googleFontsNonce = '' }) => {
	const [enabled, setEnabled] = useState(true === googleFonts);
	const [notice, setNotice] = useState('');

	const { data, saveData, isLoading, error } = useWPAjax('wrpb_save_google_fonts', { nonce: googleFontsNonce }, false) || {};

	useEffect(() => {
		if (data) {
			setEnabled(true === data.enabled);
			setNotice(data.message || '');
		}
	}, [data]);

	useEffect(() => {
		if (error) {
			setNotice(__('Failed to save setting.', 'recent-products-block'));
		}
	}, [error]);

	const toggle = () => {
		if (isLoading || !saveData) {
			return;
		}
		setNotice('');
		saveData({ enabled: String(!enabled) });
	};

	return <section className='wrpbSettingsCard wrpbGoogleFonts'>
		<header className='wrpbSettingsCardHead'>
			<div>
				<h2>{__('Load Google Fonts', 'recent-products-block')}</h2>
				<p>{__('When this is on, a Google font chosen in a block\'s Typography is loaded from Google (fonts.googleapis.com and fonts.gstatic.com) on the pages that show the block and in the editor. Each visitor\'s browser then sends its IP address and the requested font to Google. When it is off, nothing is loaded from Google and the text uses the font only if the theme or the visitor\'s device has it.', 'recent-products-block')}</p>
			</div>
		</header>

		<footer className='wrpbSettingsCardFoot'>
			<div className='wrpbToggleRow'>
				<label className='wrpbSettingsToggle'>
					<input type='checkbox' checked={enabled} onChange={toggle} disabled={isLoading} aria-label={__('Load Google Fonts', 'recent-products-block')} />
					<span className='wrpbToggleSlider' />
				</label>

				<div className='wrpbToggleLabel'>
					<strong>{enabled ? __('Google Fonts are ON', 'recent-products-block') : __('Google Fonts are OFF', 'recent-products-block')}</strong>
					<span role='status'>{notice || (enabled ? __('Chosen fonts load from Google', 'recent-products-block') : __('Nothing is loaded from Google', 'recent-products-block'))}</span>
				</div>
			</div>

			{isLoading && <span className='wrpbSettingsSaving'>{__('Saving…', 'recent-products-block')}</span>}
		</footer>
	</section>;
};
export default GoogleFontsSetting;
