/*CSS*/
import './index.scss';

/* WordPress */
import { render } from '@wordpress/element';

/* Atrc */
import { AtrcApis, AtrcRegisterStore } from 'atrc/packages/data';

/* Internal */
import Pattern from './pages/pattern';
import Patterns from './pages/patterns';

/* Local */
/* Store Setup */
console.log(pwpPatternsData);
/* Base url */
AtrcApis.baseUrl({
	key: 'atrc-global-api-base-url',
	// eslint-disable-next-line no-undef
	url: pwpPatternsData.rest_url,
});

/* Patterns categories*/
AtrcApis.register({
	key: 'pwpGbpCategory',
	path: '/wp/v2/edd-categories',
	allowedParams: [],
});

/* Patterns */
AtrcApis.register({
	key: 'pwpGbp',
	path: '/wp/v2/edd-downloads',
	allowedParams: ['categories', 'search', 'product-type', 'type', 'page'],
	queryParams: {
		page: {
			type: 'url' /* url or arg */,
		},
	},
	queryArgs: {
		'product-type': 'pattern-kits',
	},
	filterQueryArgs: ({ data, api, hiddenQueryArgsData }) => {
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
	const patternPreview = document.getElementById(
		'patterns-store-pattern-container'
	);

	if (patternPreview) {
		render(<Pattern patterns={[]} />, patternPreview);
	}
});
