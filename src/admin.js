/* *********===================== Setup store ======================********* */
import { AtrcApis, AtrcStore, AtrcRegisterStore } from 'atrc/packages/data';

AtrcApis.baseUrl({
	key: 'atrc-prefix-atrc-global',
	// eslint-disable-next-line no-undef
	url: PatternsStoreLocalize.rest_url,
});

/* Settings */
AtrcApis.register({
	key: 'settings',
	path: 'wp/v2/settings',
	type: 'settings',
	optionName: 'patterns_store_options',
});
/* Settings Local for user preferance */
AtrcStore.register({
	key: 'patternsStoreLocal',
	type: 'localStorage',
});

/* Custom sites */
AtrcApis.register({
	key: 'sites',
	path: 'patterns-store/v1/sites',
	filterData: ({ data, api }) => {
		if ('updateItem' === api.type || 'insertItem' === api.type) {
			const siteData = {
				version: '',
				title: '',
				url: '',
				author: 0,
				created: null,
			};
			if (data.version) {
				siteData.version = data.version;
			}
			if (data.author) {
				if (data.author.id) {
					siteData.author = data.author.id;
				} else {
					siteData.author = data.author;
				}
			}
			if (data.created) {
				if (data.created.date) {
					siteData.created = data.created.date;
				} else {
					siteData.created = data.created;
				}
			}
			if (data.url) {
				siteData.url = data.url;
			}
			if (data.title) {
				siteData.title = data.title;
			}
			return siteData;
		}
		return data;
	},
});

// eslint-disable-next-line no-undef
AtrcApis.xWpNonce(PatternsStoreLocalize.nonce);
window.atrcStore = AtrcRegisterStore(PatternsStoreLocalize.store);

import './admin/routes';
