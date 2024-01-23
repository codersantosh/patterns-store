/* WordPress */
import { useState, useEffect, useMemo } from '@wordpress/element';

/* Library */
import classNames from 'classnames';

/* Atrc */
import { AtrcLi, AtrcModal, AtrcSpinner, AtrcWord, AtrcWrap } from 'atrc';
import { AtrcUl } from 'atrc';

/* Local */
const PricingContent = ({ pricingData }) => {
	const { title, 'sub-title': subTitle, pricing } = pricingData;

	return (
		<AtrcWrap>
			<AtrcWord>{title}</AtrcWord>
			<AtrcWord tag='h3'>{subTitle}</AtrcWord>
			{console.log(pricing)}
			<AtrcWrap className={classNames('at-row')}>
				{pricing.map((item, iDx) => (
					<AtrcWrap
						className='at-col'
						key={iDx}>
						<AtrcWord tag='h4'>{item['sub-title']}</AtrcWord>
						<AtrcWord tag='h3'>{item['title']}</AtrcWord>
						<AtrcWord tag='p'>{item['plan-title']}</AtrcWord>
						<AtrcWrap
							className='popup'
							dangerouslySetInnerHTML={{
								__html: item['pricing-html'],
							}}
						/>
						<AtrcUl>
							{item['pricing-main-desc'].map((descItem, newIdx) => (
								<AtrcLi>{descItem}</AtrcLi>
							))}
						</AtrcUl>
						<AtrcUl>
							{item['pricing-sub-desc'].map((descItem, newIdx) => (
								<AtrcLi>{descItem}</AtrcLi>
							))}
						</AtrcUl>
					</AtrcWrap>
				))}
			</AtrcWrap>
		</AtrcWrap>
	);
};

/* Global state of pricing data */
const GlobalPricingData = {};

const ModalPricing = ({ id, setShowModal }) => {
	const [pricingData, setPricingData] = useState(null);
	const [loading, setLoading] = useState(true);

	const fetchPricing = async (productId) => {
		try {
			const response = await fetch(
				`${pwpPatternsData.rest_url}patterns-store/v1/pricing/${productId}`
			);
			const responseJson = await response.json();
			GlobalPricingData[id] = responseJson;
			setPricingData(responseJson);
		} catch (error) {
			console.error('Error fetching pricing:', error);
			setPricingData(
				__('Error fetching pricing. Please try again later.', 'patterns-store')
			);
		} finally {
			setLoading(false);
		}
	};

	useEffect(() => {
		if (GlobalPricingData[id]) {
			setPricingData(GlobalPricingData[id]);
			setLoading(false);
		} else {
			fetchPricing(id);
		}
	}, [id]);

	const memoizedPricingContent = useMemo(
		() => <PricingContent pricingData={pricingData} />,
		[pricingData]
	);

	return (
		<AtrcModal
			title={pricingData && pricingData.title}
			shouldCloseOnClickOutside={false}
			onRequestClose={() => setShowModal(false)}>
			{loading ? <AtrcSpinner /> : memoizedPricingContent}
		</AtrcModal>
	);
};

export default ModalPricing;
