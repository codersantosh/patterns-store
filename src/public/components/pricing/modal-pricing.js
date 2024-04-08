/* WordPress */
import { useState, useEffect, useMemo } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

/* Atrc */
import {
	AtrcLi,
	AtrcModal,
	AtrcSpinner,
	AtrcList,
	AtrcText,
	AtrcWrap,
} from 'atrc';

/* Inbuilt */
import FilterProductTypes, { getCurrentPlanInfo } from './filter-product-types';
import FilterLicense, { getCurrentLicenseInfo } from './filter-license';
import FilterRecurring, { getCurrentRecurringInfo } from './filter-recurring';

/* Local */

/* return boolean */
const isShow = ({
	item,
	filterProductType,
	filterLicense,
	filterRecurring,
}) => {
	const { pricingData } = window.patternsStoreData;

	if (!item) {
		return false;
	}

	/* if product type wise pricing show all columns because each column show product type pricing */
	if ('variation' !== pricingData.planView.column) {
		return true;
	}

	if (
		pricingData.planView.view &&
		'product-type' in item &&
		item['product-type'] !== filterProductType
	) {
		return false;
	}

	if (
		pricingData.licView &&
		'license' in item &&
		parseInt(item['license']) !== parseInt(filterLicense)
	) {
		return false;
	}

	if (
		pricingData.recView &&
		'recurring' in item &&
		item['recurring'] !== filterRecurring
	) {
		return false;
	}

	return true;
};

const PricingContent = ({ checkoutData }) => {
	const {
		initial,
		filter,
		filter_product_types,
		filter_licenses,
		filter_recurring,
	} = checkoutData;

	const [filterProductType, setFilterProductType] = useState(
		initial['product-type']
	);

	const [filterLicense, setFilterLicense] = useState(
		filter_licenses && filter_licenses.length ? filter_licenses[0] : 0
	);

	const [filterRecurring, setFilterRecurring] = useState(
		filter_recurring && filter_recurring.length ? filter_recurring[0] : 0
	);

	const { pricingData } = window.patternsStoreData;

	return (
		<AtrcWrap>
			<AtrcText tag='h1'>{pricingData.title}</AtrcText>
			<AtrcText tag='h2'>{pricingData.subtitle}</AtrcText>
			{filter_product_types &&
			filter_product_types.length &&
			pricingData.planView.view &&
			'variation' === pricingData.planView.column ? (
				<FilterProductTypes
					availableValues={filter_product_types}
					value={filterProductType}
					setFilteValue={(newVal) => {
						setFilterProductType(newVal);
					}}
				/>
			) : null}
			{filter_licenses && filter_licenses.length && pricingData.licView ? (
				<FilterLicense
					availableValues={filter_licenses}
					value={filterLicense}
					setFilteValue={(newVal) => {
						setFilterLicense(newVal);
					}}
				/>
			) : null}

			{filter_recurring && filter_recurring.length && pricingData.recView ? (
				<FilterRecurring
					availableValues={filter_recurring}
					value={filterRecurring}
					setFilteValue={(newVal) => {
						setFilterRecurring(newVal);
					}}
				/>
			) : null}

			<AtrcWrap className={classNames('at-row')}>
				{checkoutData.filter.map((item, iDx) => {
					if (
						isShow({
							item,
							filterProductType,
							filterLicense,
							filterRecurring,
						})
					) {
						const currentProductInfo = getCurrentPlanInfo(item['product-type']);

						let currentLicenseInfo;
						if ('license' in item) {
							currentLicenseInfo = getCurrentLicenseInfo(item['license']);
						}

						let currentRecurringInfo;
						if ('recurring' in item) {
							currentRecurringInfo = getCurrentRecurringInfo(item['recurring']);
						}

						return (
							<AtrcWrap
								className='at-col'
								key={iDx}>
								{pricingData.planContent.sort.map((sortItem) => {
									const showItem = pricingData.planContent[sortItem];
									switch (sortItem) {
										case 'title':
											return showItem &&
												currentProductInfo &&
												currentProductInfo.title ? (
												<AtrcText tag='h3'>{currentProductInfo.title}</AtrcText>
											) : null;
											break;
										case 'subTitle':
											return showItem &&
												currentProductInfo &&
												currentProductInfo.subtitle ? (
												<AtrcText tag='h4'>
													{currentProductInfo.subtitle}
												</AtrcText>
											) : null;
											break;
										case 'price':
											return showItem && item.price ? (
												<AtrcText tag='h4'>{item.price}</AtrcText>
											) : null;
											break;

										case 'purchaseButton':
											return showItem && item['pricing-html'] ? (
												<AtrcWrap
													className='popup'
													dangerouslySetInnerHTML={{
														__html: item['pricing-html'],
													}}
												/>
											) : null;
											break;

										case 'planDesc':
											return showItem &&
												currentProductInfo &&
												currentProductInfo.desc ? (
												<AtrcList>
													{currentProductInfo.desc.map((itm) => (
														<AtrcLi>{itm}</AtrcLi>
													))}
												</AtrcList>
											) : null;
											break;

										case 'activationInfo':
											return showItem &&
												currentLicenseInfo &&
												currentLicenseInfo.filterLabel ? (
												<AtrcText>{currentLicenseInfo.filterLabe}</AtrcText>
											) : null;
											break;

										case 'licenseDesc':
											return showItem &&
												currentLicenseInfo &&
												currentLicenseInfo.desc ? (
												<AtrcList>
													{currentLicenseInfo.desc.map((itm) => (
														<AtrcLi>{itm}</AtrcLi>
													))}
												</AtrcList>
											) : null;
											break;

										case 'recurringInfo':
											return showItem &&
												currentRecurringInfo &&
												currentRecurringInfo.filterLabel ? (
												<AtrcText>{currentRecurringInfo.filterLabe}</AtrcText>
											) : null;
											break;

										case 'recurringDesc':
											return showItem &&
												currentRecurringInfo &&
												currentRecurringInfo.desc ? (
												<AtrcList>
													{currentRecurringInfo.desc.map((itm) => (
														<AtrcLi>{itm}</AtrcLi>
													))}
												</AtrcList>
											) : null;
											break;

										case 'productTypeInfo':
											return showItem &&
												currentProductInfo &&
												currentProductInfo.filterLabel ? (
												<AtrcText>{currentProductInfo.filterLabe}</AtrcText>
											) : null;
											break;

										default:
											break;
									}
								})}
							</AtrcWrap>
						);
					}
					return null;
				})}
			</AtrcWrap>
		</AtrcWrap>
	);
};

/* Global state of pricing data */
const GlobalPricingData = {};

const ModalPricing = ({ id, setShowModal }) => {
	const { pricingData } = window.patternsStoreData;

	const [checkoutData, setCheckoutData] = useState(null);
	const [loading, setLoading] = useState(true);

	const fetchPricing = async (productId) => {
		try {
			const response = await fetch(
				`${window.patternsStoreData.rest_url}patterns-store/v1/pricing/${productId}`
			);
			const responseJson = await response.json();
			GlobalPricingData[id] = responseJson;
			setCheckoutData(responseJson);
		} catch (error) {
			console.error('Error fetching pricing:', error);
			setCheckoutData(
				__('Error fetching pricing. Please try again later.', 'patterns-store')
			);
		} finally {
			setLoading(false);
		}
	};

	useEffect(() => {
		if (GlobalPricingData[id]) {
			setCheckoutData(GlobalPricingData[id]);
			setLoading(false);
		} else {
			fetchPricing(id);
		}
	}, [id]);

	const memoizedPricingContent = useMemo(
		() => <PricingContent checkoutData={checkoutData} />,
		[checkoutData]
	);

	return (
		<AtrcModal
			title={checkoutData && pricingData.title}
			shouldCloseOnClickOutside={false}
			onRequestClose={() => setShowModal(false)}>
			{loading ? <AtrcSpinner /> : memoizedPricingContent}
		</AtrcModal>
	);
};

export default ModalPricing;
