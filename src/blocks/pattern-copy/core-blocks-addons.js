/* WordPress */
import { registerBlockVariation } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { addFilter } from '@wordpress/hooks';

/* Add parent to core button */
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

/* Add variation of price and number of patter or template kit  */
registerBlockVariation('core/paragraph', {
	name: 'patterns-store/pattern-price',
	title: __('Pattern price', 'patterns-store'),
	description: __('Displays the pattern price.', 'patterns-store'),
	category: 'text',
	keywords: ['pattern', 'price'],
	scope: ['inserter'],
	attributes: {
		metadata: {
			bindings: {
				content: {
					source: 'patterns-store/pattern-data',
					args: {
						key: 'edd_price',
					},
				},
			},
		},
		placeholder: __('Price', 'patterns-store'),
	},
	example: {},
	isActive: (blockAttributes) =>
		'edd_price' === blockAttributes?.metadata?.bindings?.content?.args?.key,
});

registerBlockVariation('core/paragraph', {
	name: 'patterns-store/pattern-relation',
	title: __('Pattern Relation', 'patterns-store'),
	description: __('Displays the pattern relation.', 'patterns-store'),
	category: 'text',
	keywords: ['pattern', 'relation', 'parent', 'child'],
	scope: ['inserter'],
	attributes: {
		metadata: {
			bindings: {
				content: {
					source: 'patterns-store/pattern-data',
					args: {
						key: 'patterns_store_pattern_relation',
					},
				},
			},
		},
		placeholder: __('Relation', 'patterns-store'),
	},
	example: {},
	isActive: (blockAttributes) =>
		'patterns_store_pattern_relation' ===
		blockAttributes?.metadata?.bindings?.content?.args?.key,
});
