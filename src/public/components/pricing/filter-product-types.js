/* WordPress */
import { useMemo } from '@wordpress/element';

/* Atrc */
import { AtrcButton, AtrcButtonGroup, AtrcControlSelect } from 'atrc';

/* Local */

export const getCurrentPlanInfo = (type) => {
	const { pricingData } = window.patternsStoreData;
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

const FilterProductTypes = ({ availableValues, setFilteValue, value }) => {
	const { pricingData } = window.patternsStoreData;

	/**
	 * Memoized options for a dropdown based on available values and their current plans.
	 * @returns {Array} An array of options with value and label properties.
	 */
	const options = useMemo(() => {
		const newOptions = [];
		availableValues.forEach((item) => {
			const currentPlan = getCurrentPlanInfo(item);
			const label =
				currentPlan && currentPlan.filterLabel ? currentPlan.filterLabel : item;

			newOptions.push({ value: item, label });
		});
		return newOptions;
	}, [availableValues]);

	const { planView } = pricingData;

	if ('button' === planView.view) {
		return (
			<AtrcButtonGroup className='ps-plan__btn-grp at-jfy-cont-ctr at-m'>
				{options.map((item) => (
					<AtrcButton
						isActive={value === item.value}
						variant='light'
						onClick={() => setFilteValue(item.value)}>
						{item.label}
					</AtrcButton>
				))}
			</AtrcButtonGroup>
		);
	}
	return (
		<AtrcControlSelect
			allowReset={false}
			options={options}
			onChange={(newVal) => {
				setFilteValue(newVal);
			}}
		/>
	);
};

export default FilterProductTypes;
