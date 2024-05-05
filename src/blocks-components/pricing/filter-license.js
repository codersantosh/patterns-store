/* Local */
export const getCurrentLicenseInfo = (limit) => {
	const { pricingData } = patternsStoreData;
	const { license } = pricingData;

	// Find the license object with the specified limit
	const foundLicense = license.find((item) => item.limit === limit);

	// If a license with the given limit is found, return it; otherwise, return null
	return foundLicense || null;
};

const FilterLicense = ({ availableValues, value }) => {
	const { pricingData } = patternsStoreData;

	const options = (() => {
		const newOptions = [];
		availableValues.forEach((item) => {
			const currentItem = getCurrentLicenseInfo(item);
			const label =
				currentItem && currentItem.filterLabel ? currentItem.filterLabel : item;
			const desc =
				currentItem && currentItem.filterDesc ? currentItem.filterDesc : '';

			newOptions.push({ value: item, label, desc });
		});
		return newOptions;
	})();

	if (!options) {
		return null;
	}

	const { licView } = pricingData;

	if ('button' === licView) {
		const buttonGroupElement = document.createElement('div');
		buttonGroupElement.classList.add(
			'patterns-store-plan__btn-grp',
			'at-jfy-cont-ctr'
		);

		options.forEach((item) => {
			const buttonElement = document.createElement('button');
			buttonElement.classList.add('patterns-store-plan__btn');
			if (value === item.value) {
				buttonElement.classList.add('patterns-store-__btn-active');
			}
			buttonElement.textContent = item.label;

			if (item.desc) {
				const tooltipText = document.createElement('span');
				tooltipText.textContent = item.desc;

				buttonElement.appendChild(tooltipText);
			}

			buttonElement.addEventListener('click', () => {
				const siblings = buttonElement.parentElement.children;
				for (let i = 0; i < siblings.length; i++) {
					siblings[i].classList.remove('patterns-store-__btn-active');
				}
				buttonElement.classList.add('patterns-store-__btn-active');
			});
			buttonGroupElement.appendChild(buttonElement);
		});

		return buttonGroupElement;
	}
	const selectElement = document.createElement('select');
	selectElement.classList.add('patterns-store-plan__select');

	options.forEach((item) => {
		const optionElement = document.createElement('option');
		optionElement.value = item.value;
		optionElement.textContent = item.label;
		selectElement.appendChild(optionElement);
	});
	return selectElement;
};

export default FilterLicense;
