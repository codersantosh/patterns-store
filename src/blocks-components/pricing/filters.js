/* Local */
const Filters = ({ options, viewType, onChange }) => {
	if ('button' === viewType) {
		//TO DO
		const value = '';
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
				onChange(item.value);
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
	selectElement.addEventListener('change', function (event) {
		const selectedValue = event.target.value;
		onChange(selectedValue);
	});
	return selectElement;
};

export default Filters;
