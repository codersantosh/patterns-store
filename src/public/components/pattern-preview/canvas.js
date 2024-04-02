/* WordPress */
import { __ } from '@wordpress/i18n';

/* Atrc */
import { AtrcIframe } from 'atrc';

/* Local */
function Canvas({ url }) {
	const style = {
		width: '100%',
		height: '50vh',
		minHeight: '600px',
		overflowY: 'auto',
	};

	return (
		<AtrcIframe
			className='patterns-store-iframe'
			title={__('Pattern Preview', 'patterns-store')}
			tabIndex='-1'
			style={style}
			src={url}
		/>
	);
}

export default Canvas;
