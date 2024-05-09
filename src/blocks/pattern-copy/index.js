/* WordPress */
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';
const { addFilter } = wp.hooks;

/* Internal */
function patternsStoreAddCoreButtonParents(settings, name) {
	if (name === 'core/button') {
		const clonedParent = settings.parent ? [...settings.parent] : [];
		clonedParent.push('patterns-store/pattern-copy');
		clonedParent.push('patterns-store/pattern-preview');
		return {
			...settings,
			parent: clonedParent,
		};
	}
	return settings;
}

addFilter(
	'blocks.registerBlockType',
	'patterns-store/add-core-button-parents',
	patternsStoreAddCoreButtonParents
);

/* Block */
import Edit from './edit';
import metadata from './block.json';
import './style.scss';

registerBlockType(metadata.name, {
	edit: Edit,
	save: () => <InnerBlocks.Content />,
});
