/* WordPress */
import { __ } from '@wordpress/i18n';
import { useState } from '@wordpress/element';

/* Atrc */
import { AtrcButton } from 'atrc';

/* Inbuilt */
import ModalPricing from './modal-pricing';

/* Local */
const Pricing = ({ id }) => {
	const [showModal, setShowModal] = useState(false);

	return (
		<>
			<AtrcButton
				className='patterns-store-pricing'
				onClick={() => setShowModal(true)}>
				{__('Pricing', 'patterns-store')}
			</AtrcButton>
			{showModal && (
				<ModalPricing
					id={id}
					setShowModal={setShowModal}
				/>
			)}
		</>
	);
};

export default Pricing;
