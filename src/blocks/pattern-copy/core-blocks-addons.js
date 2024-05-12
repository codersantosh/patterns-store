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

/* Add variation for pattern type link */
registerBlockVariation('core/button', {
	name: 'patterns-store/all-pattern-link',
	title: __('All pattern link', 'patterns-store'),
	description: __(
		'Displays a button with the all pattern link.',
		'patterns-store'
	),
	category: 'widgets',
	keywords: ['pattern', 'type', 'all'],
	scope: ['inserter'],
	attributes: {
		text: __('All', 'patterns-store'),
		metadata: {
			bindings: {
				url: {
					source: 'patterns-store/pattern-type-link',
					args: {
						key: 'all',
					},
				},
			},
		},
	},
	example: {},
	isActive: (blockAttributes) =>
		'all' === blockAttributes?.metadata?.bindings?.url?.args?.key,
});

registerBlockVariation('core/button', {
	name: 'patterns-store/all-access-pattern-link',
	title: __('All access pattern link', 'patterns-store'),
	description: __(
		'Displays a button with the all access pattern link.',
		'patterns-store'
	),
	category: 'widgets',
	keywords: ['pattern', 'all access'],
	scope: ['inserter'],
	attributes: {
		text: __('All access', 'patterns-store'),
		metadata: {
			bindings: {
				url: {
					source: 'patterns-store/pattern-type-link',
					args: {
						key: 'all-access',
					},
				},
			},
		},
	},
	example: {},
	isActive: (blockAttributes) =>
		'all-access' === blockAttributes?.metadata?.bindings?.url?.args?.key,
});

registerBlockVariation('core/button', {
	name: 'patterns-store/pattern-kits-link',
	title: __('Pattern kits link', 'patterns-store'),
	description: __(
		'Displays a button with the pattern kits link.',
		'patterns-store'
	),
	category: 'widgets',
	keywords: ['pattern', 'pattern kits'],
	scope: ['inserter'],
	attributes: {
		text: __('Pattern kits', 'patterns-store'),
		metadata: {
			bindings: {
				url: {
					source: 'patterns-store/pattern-type-link',
					args: {
						key: 'pattern-kits',
					},
				},
			},
		},
	},
	example: {},
	isActive: (blockAttributes) =>
		'pattern-kits' === blockAttributes?.metadata?.bindings?.url?.args?.key,
});

registerBlockVariation('core/button', {
	name: 'patterns-store/patterns-link',
	title: __('Patterns link', 'patterns-store'),
	description: __('Displays a button with the pattern link.', 'patterns-store'),
	category: 'widgets',
	keywords: ['patterns'],
	scope: ['inserter'],
	attributes: {
		text: __('Patterns', 'patterns-store'),
		metadata: {
			bindings: {
				url: {
					source: 'patterns-store/pattern-type-link',
					args: {
						key: 'patterns',
					},
				},
			},
		},
	},
	example: {},
	isActive: (blockAttributes) =>
		'patterns' === blockAttributes?.metadata?.bindings?.url?.args?.key,
});
