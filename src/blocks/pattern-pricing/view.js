/* WordPres */
import { render, useState } from '@wordpress/element';

/* Internal */
import PatternsStoreDynamicElement from '../../utils/dynamic-div';
import ModalPricing from '../../public/components/pricing/modal-pricing';

/* Local */
function PatternPricing({ patternId }) {
	const [guideType, setGuideType] = useState(true);
	if (!guideType) {
		return null;
	}

	return (
		<ModalPricing
			id={patternId}
			setShowModal={() => setGuideType(false)}
		/>
	);
}

const PatternsStorePatternPricingInit = () => {
	const containers = document.querySelectorAll('.pattern-store-button-pricing');
	if (containers) {
		containers.forEach((element) => {
			element.disabled = false;
			element.onclick = async () => {
				const patternId = element.getAttribute('data-id');
				console.log(patternId);

				// Add element to dom/body
				const patternStoreDynamicDiv = PatternsStoreDynamicElement();
				document.body.appendChild(patternStoreDynamicDiv);

				// Render the component into the dynamic element
				render(
					<PatternPricing patternId={patternId} />,
					patternStoreDynamicDiv
				);
			};
		});
	}
};
window.addEventListener('load', PatternsStorePatternPricingInit);
