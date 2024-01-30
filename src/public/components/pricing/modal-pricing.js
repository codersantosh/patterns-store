/* WordPress */
import { useState, useEffect, useMemo } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

/* Atrc */
import {
	AtrcLi,
	AtrcModal,
	AtrcSpinner,
	AtrcUl,
	AtrcWord,
	AtrcWrap,
} from 'atrc';

/* Inbuilt */
import FilterProductTypes, { getCurrentPlanInfo } from './filter-product-types';
import FilterLicense from './filter-license';
import FilterRecurring from './filter-recurring';

/* Local */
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

	const { pricingData } = pwpPatternsData;

	console.log(pricingData);
	console.log(checkoutData);

	return (
		<AtrcWrap>
			<AtrcWord tag='h1'>{pricingData.title}</AtrcWord>
			<AtrcWord tag='h2'>{pricingData.subtitle}</AtrcWord>
			{filter_product_types && filter_product_types.length ? (
				<FilterProductTypes
					availableValues={filter_product_types}
					value={filterProductType}
					setFilteValue={(newVal) => {
						setFilterProductType(newVal);
					}}
				/>
			) : null}
			{filter_licenses && filter_licenses.length ? (
				<FilterLicense
					availableValues={filter_licenses}
					value={filterLicense}
					setFilteValue={(newVal) => {
						setFilterLicense(newVal);
					}}
				/>
			) : null}

			{filter_recurring && filter_recurring.length ? (
				<FilterRecurring
					availableValues={filter_recurring}
					value={filterRecurring}
					setFilteValue={(newVal) => {
						setFilterRecurring(newVal);
					}}
				/>
			) : null}

			{/* <ViewLicense
				filterProductTypes={checkoutData.product_types}
				setFilterProductType={() => {}}
			/> */}
			{/* <ViewLicense />
			<ViewRecurring /> */}
			<AtrcWrap className={classNames('at-row')}>
				{checkoutData.filter.map((item, iDx) => {
					const currentPlan = getCurrentPlanInfo(item['product-type']);
					return (
						<AtrcWrap
							className='at-col'
							key={iDx}>
							{currentPlan && currentPlan.title ? (
								<AtrcWord tag='h3'>{currentPlan.title}</AtrcWord>
							) : null}
							{currentPlan && currentPlan.subtitle ? (
								<AtrcWord tag='h4'>{currentPlan.subtitle}</AtrcWord>
							) : null}

							<AtrcWrap
								className='popup'
								dangerouslySetInnerHTML={{
									__html: item['pricing-html'],
								}}
							/>
							{currentPlan && currentPlan.desc ? (
								<AtrcUl>
									{currentPlan.desc.map((item) => (
										<AtrcLi>{item}</AtrcLi>
									))}
								</AtrcUl>
							) : null}
						</AtrcWrap>
					);
				})}
			</AtrcWrap>
		</AtrcWrap>
	);
};

/* Global state of pricing data */
const GlobalPricingData = {};

const ModalPricing = ({ id, setShowModal }) => {
	const { pricingData } = pwpPatternsData;

	const [checkoutData, setCheckoutData] = useState(null);
	const [loading, setLoading] = useState(true);

	const fetchPricing = async (productId) => {
		try {
			const response = await fetch(
				`${pwpPatternsData.rest_url}patterns-store/v1/pricing/${productId}`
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
