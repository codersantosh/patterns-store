/*CSS*/
import './index.scss';

/* WordPress */
import { render } from '@wordpress/element';

/* Atrc */
import { AtrcApis, AtrcRegisterStore } from 'atrc/build/data';

/* Internal */
import Pattern from './pages/pattern';
import Patterns from './pages/patterns';

window.patternsStoreData = patternsStoreData;

console.log(patternsStoreData);
/* Local */
/* Store Setup */
/* Base url */
AtrcApis.baseUrl({
	key: 'atrc-global-api-base-url',
	// eslint-disable-next-line no-undef
	url: window.patternsStoreData.rest_url,
});

/* Patterns categories*/
AtrcApis.register({
	key: 'pwpGbpCategory',
	path: window.patternsStoreData.category_rest_url,
	allowedParams: [],
});

/* Patterns */
AtrcApis.register({
	key: 'pwpGbp',
	path: window.patternsStoreData.post_type_rest_url,
	allowedParams: ['categories', 'search', 'product-type', 'type', 'page'],
	queryParams: {
		page: {
			type: 'url' /* url or arg */,
		},
	},
	queryArgs: {
		'product-type': 'pattern-kits',
		page: 1,
		'pattern-store': true,
	},
	filterQueryArgs: ({ data, api, hiddenQueryArgsData }) => {
		/* Handling archive, there will be no taaxonomies terms filter */
		if (
			window.patternsStoreData.patterns_store_archive &&
			window.patternsStoreData.patterns_store_archive.archive_type
		) {
			const { archive_type, id, name, slug, rest_base } =
				window.patternsStoreData.patterns_store_archive;

			data[rest_base] = id;
			return data;
		}

		/* Mapping slugs too real query */
		if (
			data &&
			data.categories &&
			hiddenQueryArgsData &&
			hiddenQueryArgsData.categories
		) {
			let catArray = data.categories.split(',');

			data['edd-categories'] = [];
			catArray.forEach((cat) => {
				const index = hiddenQueryArgsData.categories.findIndex(
					(obj) => obj.slug === cat
				);
				if (index !== -1) {
					const foundCat = hiddenQueryArgsData.categories[index];
					data['edd-categories'].push(foundCat.id);
				}
			});
		}

		return data;
	},
});
AtrcApis.xWpNonce(patternsStoreData.nonce);

AtrcRegisterStore('patterns-store');

// Load the grid into the awaiting preview container.
document.addEventListener('DOMContentLoaded', () => {
	const gridContainer = document.getElementById(
		'patterns-store-patterns-container'
	);
	if (gridContainer) {
		render(<Patterns />, gridContainer);
	}

	// Load the preview into any awaiting preview container.
	const singleContainer = document.getElementById(
		'patterns-store-pattern-container'
	);

	if (singleContainer) {
		render(<Pattern />, singleContainer);
	}
});
