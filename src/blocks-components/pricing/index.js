/* Internal */
import { PatternsStoreCloseButton } from './../close-button';
import { PatternsStoreModal, PatternsStoreModalContent } from './../modal';
import Filters from './filters';
import PatternsStoreGetColClasses, {
	PatternsStoreFilterPricingIsShow,
} from './../../public/utils';

/* Local */
const PatternsStoreGlobalPricing = {};
const PatternsStoreGlobalPricingHTML = {};
const getCurrentPlanInfo = (type) => {
	const { pricingData } = patternsStoreData;
	if ('pattern' === type) {
		return pricingData.patternPlan;
	}
	if ('pattern-kit' === type) {
		return pricingData.patternKitPlan;
	}
	if ('all-access' === type) {
		return pricingData.allAccessPlan;
	}
	return null;
};

export const getCurrentRecurringInfo = (id) => {
	const recurring = patternsStoreData.pricingData.recurring.details;

	// Find the recurring object with the specified id
	const foundItem = recurring.find((item) => item.id === id);

	// If a recurring with the given id is found, return it; otherwise, return null
	return foundItem || null;
};

export const getCurrentLicenseInfo = (limit) => {
	const { pricingData } = patternsStoreData;
	const { license } = pricingData;

	// Find the license object with the specified limit
	const foundLicense = license.find((item) => item.limit === limit);

	// If a license with the given limit is found, return it; otherwise, return null
	return foundLicense || null;
};

/* return boolean */
function PatternsStoreFilterPricingDescList({ descList }) {
	const atrcList = document.createElement('ul');
	atrcList.classList.add(
		'ps-plan__desc',
		'at-m',
		'at-bdr',
		'at-p',
		'at-gap',
		'at-flx',
		'at-flx-col'
	);
	descList.forEach((itm) => {
		const atrcLi = document.createElement('li');
		atrcList.classList.add(
			'at-flx',
			'at-gap',
			'at-al-itm-st',
			'at-txt',
			'at-bdr',
			'at-p'
		);

		const atrcIcon = document.createElement('span');
		atrcIcon.innerHTML =
			'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="at-svg" viewBox="0 0 16 16">  <path d="M3 14.5A1.5 1.5 0 0 1 1.5 13V3A1.5 1.5 0 0 1 3 1.5h8a.5.5 0 0 1 0 1H3a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8a.5.5 0 0 1 1 0v5a1.5 1.5 0 0 1-1.5 1.5z"/><path d="m8.354 10.354 7-7a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0"/></svg>';

		const atrcText = document.createTextNode(itm);

		atrcLi.appendChild(atrcIcon);
		atrcLi.appendChild(atrcText);

		atrcList.appendChild(atrcLi);
	});
	return atrcList;
}

function PatternsStoreFilterPricing({ filterData, filterWrap, checkoutData }) {
	const existingEl = document.querySelector('.patterns-store-filter-pricing');
	if (existingEl) {
		existingEl.parentNode.removeChild(existingEl);
	}

	/* Data */
	const { pricingData } = patternsStoreData;
	const { filter } = checkoutData;
	const { filterProductType, filterLicense, filterRecurring } = filterData;

	const filteredItems = (() => {
		return filter.filter((item) => {
			return PatternsStoreFilterPricingIsShow({
				item,
				filterProductType,
				filterLicense,
				filterRecurring,
			});
		});
	})();

	const atColClasses = (() => {
		return PatternsStoreGetColClasses(filteredItems.length);
	})();

	const filterPricingElement = document.createElement('div');
	filterPricingElement.classList.add(
		'patterns-store-filter-pricing',
		'at-row',
		'at-gap'
	);

	if (filteredItems) {
		filteredItems.forEach((item, iDx) => {
			const currentProductInfo = getCurrentPlanInfo(item['product-type']);

			let currentLicenseInfo;
			if ('license' in item) {
				currentLicenseInfo = getCurrentLicenseInfo(item['license']);
			}

			let currentRecurringInfo;
			if ('recurring' in item) {
				currentRecurringInfo = getCurrentRecurringInfo(item['recurring']);
			}
			/* Item container */
			const itemContainer = document.createElement('div');
			itemContainer.classList.add(
				'patterns-store-ls-pricing-itm',
				atColClasses
			);

			/* Item container */
			const itemCard = document.createElement('div');
			itemCard.classList.add('patterns-store-pricing-card', 'at-bdr', 'at-p');

			pricingData.planContent.sort.forEach((sortItem) => {
				const showItem = pricingData.planContent[sortItem];
				if (showItem) {
					switch (sortItem) {
						case 'title':
							if (currentProductInfo && currentProductInfo.title) {
								const titleElement = document.createElement('h5');
								titleElement.classList.add('at-m', 'ps-plan__ttl');
								titleElement.textContent = currentProductInfo.title;
								itemCard.appendChild(titleElement);
							}
							break;

						case 'subTitle':
							if (currentProductInfo && currentProductInfo.subtitle) {
								const subTitleElement = document.createElement('p');
								subTitleElement.textContent = currentProductInfo.subtitle;
								itemCard.appendChild(subTitleElement);
							}
							break;

						case 'price':
							if (item.price) {
								const priceElement = document.createElement('h3');
								priceElement.classList.add('ps-plan__price');
								priceElement.textContent = item.price;
								itemCard.appendChild(priceElement);
							}
							break;

						case 'purchaseButton':
							if (item['pricing-html']) {
								const priceHtml = document.createElement('div');
								priceHtml.classList.add('ps-plan__btn--purchase');
								priceHtml.innerHTML = item['pricing-html'];
								itemCard.appendChild(priceHtml);
							}
							break;

						case 'planDesc':
							if (currentProductInfo && currentProductInfo.desc) {
								const atrcList = PatternsStoreFilterPricingDescList({
									descList: currentProductInfo.desc,
								});
								itemCard.appendChild(atrcList);
							}
							break;

						case 'licenseDesc':
							if (currentLicenseInfo && currentLicenseInfo.desc) {
								const atrcList = PatternsStoreFilterPricingDescList({
									descList: currentLicenseInfo.desc,
								});
								itemCard.appendChild(atrcList);
							}
							break;

						case 'recurringDesc':
							if (currentRecurringInfo && currentRecurringInfo.desc) {
								const atrcList = PatternsStoreFilterPricingDescList({
									descList: currentRecurringInfo.desc,
								});
								itemCard.appendChild(atrcList);
							}
							break;

						case 'activationInfo':
							if (currentLicenseInfo && currentLicenseInfo.filterLabel) {
								const activeElement = document.createElement('p');
								activeElement.textContent = currentLicenseInfo.filterLabel;
								itemCard.appendChild(activeElement);
							}

							break;

						case 'recurringInfo':
							if (currentRecurringInfo && currentRecurringInfo.filterLabel) {
								const recurringElement = document.createElement('p');
								recurringElement.textContent = currentRecurringInfo.filterLabel;
								itemCard.appendChild(recurringElement);
							}
							break;

						case 'productTypeInfo':
							if (currentProductInfo && currentProductInfo.filterLabel) {
								const productType = document.createElement('p');
								productType.textContent = currentProductInfo.filterLabel;
								itemCard.appendChild(productType);
							}
							break;

						default:
							break;
					}
				}
			});

			itemContainer.appendChild(itemCard);
			filterPricingElement.appendChild(itemContainer);
		});
	}

	filterWrap.appendChild(filterPricingElement);
}

function PatternsStoreModalPricing({ checkoutData, id }) {
	/* Modal */
	if (!PatternsStoreGlobalPricingHTML.hasOwnProperty(id)) {
		const atrcModal = PatternsStoreModal();

		/* Modal Content */
		const atrcModalContent = PatternsStoreModalContent();

		/* Close button */
		const atrcCloseButton = PatternsStoreCloseButton();
		// Add click event listener to close button
		atrcCloseButton.addEventListener('click', () => {
			if (atrcModal.parentNode) {
				atrcModal.parentNode.removeChild(atrcModal);
			}
		});

		atrcModalContent.appendChild(atrcCloseButton);

		/* Data */
		const {
			initial,
			filter,
			filter_product_types,
			filter_licenses,
			filter_recurring,
		} = checkoutData;

		const { pricingData } = patternsStoreData;

		const filterData = {
			filterProductType: initial['product-type'],
			filterLicense:
				filter_licenses && filter_licenses.length ? filter_licenses[0] : 0,
			filterRecurring:
				filter_recurring && filter_recurring.length ? filter_recurring[0] : 0,
		};

		if (pricingData.title || pricingData.subtitle) {
			/* Header */
			const headerElement = document.createElement('header');
			headerElement.classList.add(
				'patterns-store-pricing__modal--cont-hdr',
				'at-txt-al',
				'at-m'
			);

			if (pricingData.title) {
				/* Title */
				const titleElement = document.createElement('h1');
				titleElement.classList.add('at-m');
				titleElement.textContent = pricingData.title;
				headerElement.appendChild(titleElement);
			}
			if (pricingData.subtitle) {
				/* Subtitle */
				const subTitleElement = document.createElement('p');
				subTitleElement.textContent = pricingData.subtitle;
				headerElement.appendChild(subTitleElement);
			}

			atrcModalContent.appendChild(headerElement);
		}

		if (
			(filter_recurring && filter_recurring.length && pricingData.recView) ||
			(filter_licenses && filter_licenses.length && pricingData.licView) ||
			(filter_product_types &&
				filter_product_types.length &&
				pricingData.planView.view)
		) {
			/* Filter */
			const filterWrap = document.createElement('div');
			filterWrap.classList.add(
				'patterns-store-pricing__modal--cont-flt',
				'at-flx',
				'at-flx-col',
				'at-flx-md-row',
				'at-al-itm-ctr',
				'at-gap',
				'at-jfy-cont-btw',
				'at-m'
			);
			if (filter_recurring && filter_recurring.length && pricingData.recView) {
				const filterRecurringOptions = (() => {
					const newOptions = [];
					filter_recurring.forEach((item) => {
						const currentItem = getCurrentRecurringInfo(item);
						const label =
							currentItem && currentItem.filterLabel
								? currentItem.filterLabel
								: item;
						const desc =
							currentItem && currentItem.filterDesc
								? currentItem.filterDesc
								: '';

						newOptions.push({ value: item, label, desc });
					});
					return newOptions;
				})();

				const filterRecurringElement = Filters({
					options: filterRecurringOptions,
					viewType: pricingData.recView,
					onChange: (newVal) => {
						const newFilterData = { ...filterData };
						newFilterData.filterRecurring = newVal;
						PatternsStoreFilterPricing({
							filterData: newFilterData,
							filterWrap,
							checkoutData,
						});
					},
				});

				filterWrap.appendChild(filterRecurringElement);
			}
			if (filter_licenses && filter_licenses.length && pricingData.licView) {
				const filterLicenseOptions = (() => {
					const newOptions = [];
					filter_licenses.forEach((item) => {
						const currentItem = getCurrentLicenseInfo(item);
						const label =
							currentItem && currentItem.filterLabel
								? currentItem.filterLabel
								: item;
						const desc =
							currentItem && currentItem.filterDesc
								? currentItem.filterDesc
								: '';

						newOptions.push({ value: item, label, desc });
					});
					return newOptions;
				})();

				const filterLicenseElement = Filters({
					options: filterLicenseOptions,
					viewType: pricingData.licView,
					onChange: (newVal) => {
						const newFilterData = { ...filterData };
						newFilterData.filterLicense = newVal;
						PatternsStoreFilterPricing({
							filterData: newFilterData,
							filterWrap,
							checkoutData,
						});
					},
				});

				filterWrap.appendChild(filterLicenseElement);
			}
			if (
				filter_product_types &&
				filter_product_types.length &&
				pricingData.planView.view
			) {
				const filterProductOptions = (() => {
					const newOptions = [];
					filter_product_types.forEach((item) => {
						const currentItem = getCurrentPlanInfo(item);
						const label =
							currentItem && currentItem.filterLabel
								? currentItem.filterLabel
								: item;
						const desc =
							currentItem && currentItem.filterDesc
								? currentItem.filterDesc
								: '';

						newOptions.push({ value: item, label, desc });
					});
					return newOptions;
				})();

				const filterProductElement = Filters({
					options: filterProductOptions,
					viewType: pricingData.planView.view,
					onChange: (newVal) => {
						const newFilterData = { ...filterData };
						newFilterData.filterProductType = newVal;
						PatternsStoreFilterPricing({
							filterData: newFilterData,
							filterWrap,
							checkoutData,
						});
					},
				});

				filterWrap.appendChild(filterProductElement);
			}
			PatternsStoreFilterPricing({ filterData, filterWrap, checkoutData });

			atrcModalContent.appendChild(filterWrap);
		}

		/* Caching */
		// Append the atrcModalContent to modal
		atrcModal.appendChild(atrcModalContent);
		PatternsStoreGlobalPricingHTML[id] = atrcModal;
	}

	// Append the modal directly to the body
	document.body.appendChild(PatternsStoreGlobalPricingHTML[id]);
}
export async function PatternsStorePricing({ id }) {
	try {
		if (!PatternsStoreGlobalPricing.hasOwnProperty(id)) {
			const response = await fetch(
				`${patternsStoreData.rest_url}patterns-store/v1/pricing/${id}`
			);
			const data = await response.json();

			/* Caching */
			PatternsStoreGlobalPricing[id] = data;
		}

		PatternsStoreModalPricing({
			id: id,
			checkoutData: PatternsStoreGlobalPricing[id],
		});
	} catch (error) {
		console.error('Error fetching pricing:', error);
	}
}
