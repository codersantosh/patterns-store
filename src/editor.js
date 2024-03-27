/* *********===================== Setup store ======================********* */
import { AtrcApis, AtrcRegisterStore } from 'atrc/packages/data';

AtrcApis.baseUrl({
	key: 'atrc-global-api-base-url',
	// eslint-disable-next-line no-undef
	url: PatternsStoreLocalize.rest_url,
});

/* Custom pattern-meta */
AtrcApis.register({
	key: 'patternMeta',
	path: 'patterns-store/v1/pattern-meta',
});

// eslint-disable-next-line no-undef
AtrcApis.xWpNonce(PatternsStoreLocalize.nonce);
window.atrcStore = AtrcRegisterStore(PatternsStoreLocalize.store);

import './editor/index.js';
