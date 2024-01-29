/* WordPress */
import { useState, useEffect, useMemo } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

/* Atrc */
import {
	AtrcButton,
	AtrcButtonGroup,
	AtrcLi,
	AtrcModal,
	AtrcSelect,
	AtrcSpinner,
	AtrcUl,
	AtrcWord,
	AtrcWrap,
} from 'atrc';

/* Local */
const getCurrentPlanInfo = (type) => {
	const { pricingData } = pwpPatternsData;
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

const ViewPlan = ({ availablePlans, setPlan }) => {
	const { pricingData } = pwpPatternsData;
	const { planView } = pricingData;
	if ('individual' !== planView.recurring || !availablePlans) {
		return null;
	}
	if ('button' !== planView.individual) {
		return (
			<AtrcButtonGroup>
				{availablePlans.map((item) => {
					<AtrcButton onClick={() => setPlan(item.id)}>
						{item.label}
					</AtrcButton>;
				})}
			</AtrcButtonGroup>
		);
	}
	return (
		<AtrcSelect>
			{availablePlans.map((item) => {
				<AtrcButton onClick={() => setPlan(item.id)}>{item.label}</AtrcButton>;
			})}
		</AtrcSelect>
	);
};
const PricingContent = ({ checkoutData }) => {
	const { initial, filter } = checkoutData;
	const { pricingData } = pwpPatternsData;
	console.log(checkoutData);
	console.log(pricingData);

	return (
		<AtrcWrap>
			<AtrcWord tag='h1'>{pricingData.title}</AtrcWord>
			<AtrcWord tag='h2'>{pricingData.subtitle}</AtrcWord>
			<ViewPlan
				availablePlans={checkoutData.plan}
				setPlan={() => {}}
			/>
			{/* <ViewLicense />
			<ViewRecurring /> */}
			<AtrcWrap className={classNames('at-row')}>
				{checkoutData.filter.map((item, iDx) => {
					const currentPlan = getCurrentPlanInfo(item['product-type']);
					console.log(currentPlan);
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
