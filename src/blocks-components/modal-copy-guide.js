/* WordPres */
import { __ } from '@wordpress/i18n';

/* Internal */
import { PatternsStoreModal, PatternsStoreModalContent } from './modal';
import { PatternsStoreCloseButton } from './close-button';

/* Modal Copy Guide */
export function PatternsStorePatternModalCopyGuide() {
	const title = __(
		'How to use patterns on your WordPress site.',
		'patterns-store'
	);

	/* Modal */
	const atrcModal = PatternsStoreModal();

	/* Modal Content */
	const atrcModalContent = PatternsStoreModalContent();

	/* Close button */
	const atrcCloseButton = PatternsStoreCloseButton();
	// Add click event listener to close button
	atrcCloseButton.addEventListener('click', () => {
		atrcModal.parentNode.removeChild(atrcModal);
	});

	atrcModalContent.appendChild(atrcCloseButton);

	/* Title */
	const titleElement = document.createElement('h4');
	titleElement.textContent = title;
	atrcModalContent.appendChild(titleElement);

	/* Image */
	const copyPasteImage = document.createElement('img');
	copyPasteImage.classList.add('at-img', 'at-m');
	copyPasteImage.src = `${patternsStoreData.PATTERNS_STORE_URL}assets/img/copy-paste-demo.gif`;
	copyPasteImage.alt = __('GIF of copy and pasting.', 'patterns-store');
	atrcModalContent.appendChild(copyPasteImage);

	/* Description */
	const descriptionElement = document.createElement('p');
	descriptionElement.textContent = __(
		'Patterns are really just text. And, just like you can copy and paste text, you can copy and paste patterns. It’s really easy!',
		'patterns-store'
	);
	atrcModalContent.appendChild(descriptionElement);

	/* List */
	const atrcList = document.createElement('ol');
	atrcList.classList.add('at-ls', 'at-m', 'at-flx', 'at-flx-col', 'at-gap');

	const instruction1 = document.createElement('li');
	const instruction1Text = document.createElement('p');
	instruction1Text.textContent = __(
		'Open any post or page in the WordPress block editor.',
		'patterns-store'
	);
	instruction1.appendChild(instruction1Text);
	atrcList.appendChild(instruction1);

	const instruction2 = document.createElement('li');
	const instruction2Text = document.createElement('p');
	instruction2Text.textContent = __(
		'Place your cursor where you want to add the pattern.',
		'patterns-store'
	);
	instruction2.appendChild(instruction2Text);
	atrcList.appendChild(instruction2);

	/* Instruction 3 */
	const instruction3 = document.createElement('p');
	instruction3.classList.add('at-txt', 'at-txt-p');

	const instruction3Text = document.createTextNode(
		'Paste the contents of your clipboard by holding down '
	);

	const ctrlKey = document.createElement('kbd');
	ctrlKey.classList.add(
		'patterns-store-guide__shortcut',
		'at-bg-cl',
		'at-bdr',
		'at-p'
	);
	ctrlKey.textContent = 'ctrl'; // Assuming 'ctrl' is the text for Windows control key

	const controlText = document.createTextNode(' control (Windows) or ');

	const commandKey = document.createElement('kbd');
	commandKey.classList.add('ps-guide__shortcut', 'at-bg-cl', 'at-bdr', 'at-p');
	commandKey.textContent = '⌘'; // Assuming '⌘' is the text for Mac command key

	const macText = document.createTextNode(' command (Mac) and pressing the ');

	const vKey = document.createElement('kbd');
	vKey.classList.add('ps-guide__shortcut', 'at-bg-cl', 'at-bdr', 'at-p');
	vKey.textContent = 'v';

	const keyText = document.createTextNode(
		' key, or right-clicking and choose “Paste” from the menu.'
	);

	instruction3.appendChild(instruction3Text);
	instruction3.appendChild(ctrlKey);
	instruction3.appendChild(controlText);
	instruction3.appendChild(commandKey);
	instruction3.appendChild(macText);
	instruction3.appendChild(vKey);
	instruction3.appendChild(keyText);

	atrcList.appendChild(instruction3);

	atrcModalContent.appendChild(atrcList);

	// Append the atrcModalContent to modal
	atrcModal.appendChild(atrcModalContent);

	// Append the modal directly to the body
	document.body.appendChild(atrcModal);
}
