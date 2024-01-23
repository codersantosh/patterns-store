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

// eslint-disable-next-line no-undef
AtrcApis.xWpNonce(PatternsStoreLocalize.nonce);
window.atrcStore = AtrcRegisterStore('patterns-store');

import './admin/routes';
