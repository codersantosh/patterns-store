/* WordPress */
import { __ } from '@wordpress/i18n';
import { createInterpolateElement } from '@wordpress/element';

/* Atrc */
import { AtrcImg, AtrcLi, AtrcList, AtrcText, AtrcModal } from 'atrc';

/* Local */
const CopyPasteImage = () => (
	<AtrcImg
		src={`${window.patternsStoreData.PATTERNS_STORE_URL}assets/img/copy-paste-demo.gif`}
		alt={__('GIF of copy and pasting.', 'patterns-store')}
	/>
);

const ModalGuideCopy = ({ setGuideType }) => {
	return (
		<AtrcModal
			onRequestClose={() => setGuideType('')}
			title={__(
				'How to use patterns on your WordPress site.',
				'patterns-store'
			)}>
			<>
				<CopyPasteImage />
				<AtrcText tag='h3'>
					{__('How to use patterns on your WordPress site.', 'patterns-store')}
				</AtrcText>
				<AtrcText tag='p'>
					{__(
						'Patterns are really just text. And, just like you can copy and paste text, you can copy and paste patterns. It’s really easy!',
						'patterns-store'
					)}
				</AtrcText>
				<AtrcList type='ol'>
					<AtrcLi>
						<AtrcText tag='p'>
							{__(
								'Open any post or page in the WordPress block editor.',
								'patterns-store'
							)}
						</AtrcText>
					</AtrcLi>
					<AtrcLi>
						<AtrcText tag='p'>
							{__(
								'Place your cursor where you want to add the pattern.',
								'patterns-store'
							)}
						</AtrcText>
					</AtrcLi>
					<AtrcLi>
						<AtrcText tag='p'>
							{createInterpolateElement(
								__(
									'Paste the contents of your clipboard by holding down <kbd>ctrl</kbd> control (Windows) or <kbd>⌘</kbd> command (Mac) and pressing the <kbd>v</kbd> key, or right-clicking and choose “Paste” from the menu.',
									'patterns-store'
								),
								{
									kbd: <kbd className='patterns-store-guide-shortcut' />,
								}
							)}
						</AtrcText>
					</AtrcLi>
				</AtrcList>
			</>
		</AtrcModal>
	);
};

export default ModalGuideCopy;
