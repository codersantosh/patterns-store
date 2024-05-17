/*CSS*/
import './index.scss';

/* WordPress */

/* Atrc */
import { AtrcApis, AtrcRegisterStore } from 'atrc/packages/data';

/* Internal */

/* Local */
const AtrcRemoveDoubleSlashesFromUrl = (url) => {
	// Replace double slashes after the protocol part
	return url.replace(/([^:]\/)\/+/g, '$1');
};

const patternCatsRestUrl = AtrcRemoveDoubleSlashesFromUrl(
	PatternsStoreLocalize.rest_url + PatternsStoreLocalize.category_rest_url
);

const patternRestUrl = AtrcRemoveDoubleSlashesFromUrl(
	PatternsStoreLocalize.rest_url + PatternsStoreLocalize.post_type_rest_url
);

/* Store Setup */
/* Patterns categories*/
AtrcApis.register({
	key: 'categories',
	path: patternCatsRestUrl,
	allowedParams: [],
});

/* Patterns */
AtrcApis.register({
	key: 'pwpGbp',
	path: patternRestUrl,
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
		// if (
		// 	window.patternsStoreData.patterns_store_archive &&
		// 	window.patternsStoreData.patterns_store_archive.archive_type
		// ) {
		// 	const { archive_type, id, name, slug, rest_base } =
		// 		window.patternsStoreData.patterns_store_archive;

		// 	data[rest_base] = id;
		// 	return data;
		// }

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

AtrcApis.xWpNonce(PatternsStoreLocalize.nonce);

AtrcRegisterStore('patterns-store-patterns');
