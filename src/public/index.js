/*CSS*/
import './index.scss';

/* WordPress */
import { render } from '@wordpress/element';

/* Atrc */
import { AtrcApis, AtrcRegisterStore } from 'atrc/packages/data';

/* Internal */
import Pattern from './pages/pattern';
import Patterns from './pages/patterns';

let requiredData = {
	thumbnailVersion: 1,
	PATTERNS_STORE_URL:
		'http://localhost/patternswp/wp-content/plugins/patterns-store/',
	site_url: 'http://localhost/patternswp',
	currentPattternId: null,
	rest_url: 'http://localhost/patternswp/wp-json/',
	pricingData: {
		template: 0,
		title: 'Plans & pricing',
		subtitle: 'Launch your website today. Choose a plan and get started!',
		planView: {
			column: 'variation',
			view: '',
		},
		planContent: {
			title: true,
			subTitle: true,
			price: true,
			purchaseButton: true,
			planDesc: true,
			activationInfo: true,
			licenseDesc: true,
			recurringInfo: false,
			recurringDesc: false,
			productTypeInfo: false,
			sort: [
				'price',
				'title',
				'subTitle',
				'activationInfo',
				'purchaseButton',
				'planDesc',
				'licenseDesc',
				'recurringInfo',
				'recurringDesc',
				'productTypeInfo',
			],
			sepEl: 'planDesc',
		},
		patternPlan: {
			filterLabel: 'Pattern',
			filterDesc: '',
			title: 'Pattern plan',
			subtitle: 'Get started!',
			desc: [
				'Individual design sections or layouts.',
				'Standalone design components.',
				'Provides specific styling and structure.',
				'Offers flexibility to mix and match with other patterns.',
				'Ideal for users who need specific design elements for their website.',
			],
		},
		patternKitPlan: {
			filterLabel: 'Pattern kit',
			filterDesc: '',
			title: 'Pattern kit plan',
			subtitle: 'Save up to 40%',
			desc: [
				'Collection of related patterns bundled together.',
				'Offers a cohesive set of design elements for a specific purpose or theme.',
				'Simplifies the design process by providing a unified look and feel.',
				'Saves time by avoiding the need to select and style individual patterns.',
				'Great for users who want a consistent and professionally designed website.',
			],
		},
		allAccessPlan: {
			filterLabel: 'All access',
			filterDesc: '',
			title: 'All access plan',
			subtitle: 'Save up to 90%',
			desc: [
				'Get access to all available patterns and kits.',
				'Unlocks a wide variety of design options.',
				'Cost-effective for those who need a diverse range of design elements.',
				"Simplifies decision-making as you don't have to choose individual items.",
				'Ideal for users who want flexibility and access to the entire library of design resources.',
			],
		},
		onLicense: true,
		licView: 'select',
		license: [
			{
				filterLabel: '1 site license',
				filterDesc: '',
				limit: 1,
				desc: ['1 site license'],
			},
			{
				filterLabel: '5 sites license',
				filterDesc: '',
				limit: 5,
				desc: ['5 sites license'],
			},
			{
				filterLabel: '25 sites license',
				filterDesc: '',
				limit: 25,
				desc: ['25 sites license'],
			},
			{
				filterLabel: 'Unlimited site license',
				filterDesc: '',
				limit: 0,
				desc: ['Unlimited site license'],
			},
		],
		recView: 'button',
		recurring: {
			tabs: ['year', 'lifetime'],
			details: [
				{
					filterLabel: 'Annually',
					filterDesc: '',
					id: 'year',
					desc: [
						'Recurring billing on a yearly basis.',
						'Priority support for a year.',
						'Access to 1 year updates.',
					],
				},
				{
					filterLabel: 'Lifetime',
					filterDesc: '',
					id: 'lifetime',
					desc: [
						'One-time payment for lifetime access.',
						'Priority support for a lifetime.',
						'Access to lifetime updates.',
					],
				},
			],
		},
	},
	hasEddRecurring: true,
};

if (pwpPatternsData) {
	requiredData = pwpPatternsData;
}
window.patternsStoreData = requiredData;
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
