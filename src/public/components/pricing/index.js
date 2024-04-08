/* WordPress */
import { __ } from '@wordpress/i18n';
import { useState } from '@wordpress/element';

/* Atrc */
import { AtrcButton } from 'atrc';

/* Inbuilt */
import ModalPricing from './modal-pricing';

/* Local */
const Pricing = ({ pattern }) => {
	const [showModal, setShowModal] = useState(false);
	if (pattern.price) {
		return (
			<>
				<AtrcButton onClick={() => setShowModal(true)}>
					{__('Pricing', 'patterns-store')}
				</AtrcButton>
				{showModal && (
					<ModalPricing
						id={pattern.id}
						setShowModal={setShowModal}
					/>
				)}
			</>
		);
	}
	return (
		<>
			<AtrcButton
				isLink
				href='#'>
				{__('Get Free', 'patterns-store')}
			</AtrcButton>
		</>
	);
};

export default Pricing;
