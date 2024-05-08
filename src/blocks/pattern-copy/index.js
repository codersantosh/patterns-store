/* WordPress */
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';
const { addFilter } = wp.hooks;

/* Internal */

function setBlockParent(settings, name) {
	// Modify this condition to include your desired parent blocks
	if (name === 'core/button') {
		const clonedParent = settings.parent ? [...settings.parent] : [];
		clonedParent.push('patterns-store/pattern-copy');
		return {
			...settings,
			parent: clonedParent,
		};
	}
	return settings;
}

addFilter('blocks.registerBlockType', 'your/set-block-parent', setBlockParent);

import Edit from './edit';
import metadata from './block.json';
import './style.scss';

registerBlockType(metadata.name, {
	edit: Edit,
	save: () => <InnerBlocks.Content />,
});
