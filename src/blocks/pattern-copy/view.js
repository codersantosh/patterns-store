/* WordPres */
import { __ } from '@wordpress/i18n';
import { speak } from '@wordpress/a11y';

/* Internal */
import copyToClipboard from '../../utils/copy-to-clipboard';

/* Local */
/* Close button */
function PatternsStoreCloseButton() {
	const atrcCloseButton = document.createElement('button');
	atrcCloseButton.type = 'button';

	const atrcCloseIcon = document.createElementNS(
		'http://www.w3.org/2000/svg',
		'svg'
	);
	atrcCloseIcon.setAttribute('viewBox', '0 0 24 24');
	atrcCloseIcon.setAttribute('width', '24');
	atrcCloseIcon.setAttribute('height', '24');
	atrcCloseIcon.setAttribute('aria-hidden', 'true');
	atrcCloseIcon.setAttribute('focusable', 'false');

	const atrcClosePath = document.createElementNS(
		'http://www.w3.org/2000/svg',
		'path'
	);
	atrcClosePath.setAttribute(
		'd',
		'M13 11.8l6.1-6.3-1-1-6.1 6.2-6.1-6.2-1 1 6.1 6.3-6.5 6.7 1 1 6.5-6.6 6.5 6.6 1-1z'
	);

	atrcCloseIcon.appendChild(atrcClosePath);
	atrcCloseButton.appendChild(atrcCloseIcon);

	return atrcCloseButton;
}

function PatternsStorePatternModalCopyGuide() {
	const title = __(
		'How to use patterns on your WordPress site.',
		'patterns-store'
	);

	// Check for existing notice element and remove it if present
	const existingAtrcBottomFloat = document.querySelector(
		'.patterns-store-modal'
	);
	if (existingAtrcBottomFloat) {
		return;
	}

	/* Modal */
	const atrcModal = document.createElement('div');
	atrcModal.classList.add('patterns-store-modal', 'at-pos');

	/* Modal Content */
	const atrcModalContent = document.createElement('div');
	atrcModalContent.classList.add('patterns-store-modal-content');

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

function PatternsStorePatternCopyMsg({ type }) {
	const messageContent = {
		title: '',
		subTitle: '',
		btnText: '',
	};

	switch (type) {
		case 'copy':
			messageContent.title = __('Pattern copied!', 'patterns-store');
			messageContent.subTitle = __(
				'You can now paste it into any WordPress post or page.',
				'patterns-store'
			);
			messageContent.btnText = __('Learn more', 'patterns-store');
			break;

		case 'patterns':
			messageContent.title = __('Pattern Kits', 'patterns-store');
			messageContent.subTitle = __(
				'Explore all patterns within this Pattern Kit and easily copy them.',
				'patterns-store'
			);
			messageContent.btnText = __('View patterns', 'patterns-store');
			break;

		case 'access-denied':
			messageContent.title = __('Access denied!', 'patterns-store');
			messageContent.subTitle = __(
				'You need to purchase the item to gain access.',
				'patterns-store'
			);
			messageContent.btnText = __('View pricing plan', 'patterns-store');
			break;

		default:
			break;
	}

	if (!messageContent.title) {
		return;
	}

	// Check for existing notice element and remove it if present
	const existingAtrcBottomFloat = document.querySelector(
		'.patterns-store-bottom-msg'
	);
	if (existingAtrcBottomFloat) {
		return;
	}

	/* Bottom floating */
	const atrcBottomFloat = document.createElement('div');
	atrcBottomFloat.classList.add('patterns-store-bottom-msg');

	/* Notice */
	const atrcNotice = document.createElement('div');
	atrcNotice.classList.add('patterns-store-notice');

	/* Notice Wrap */
	const atrcNoticeWrap = document.createElement('div');
	atrcNoticeWrap.classList.add('patterns-store-notice-wrap');

	/* Close button */
	const atrcCloseButton = PatternsStoreCloseButton();
	// Add click event listener to close button
	atrcCloseButton.addEventListener('click', () => {
		atrcBottomFloat.parentNode.removeChild(atrcBottomFloat);
	});

	atrcNoticeWrap.appendChild(atrcCloseButton);

	/* Title */
	const titleElement = document.createElement('strong');
	titleElement.textContent = messageContent.title;
	atrcNoticeWrap.appendChild(titleElement);

	/* Subtitle */
	const subTitleElement = document.createElement('p');
	subTitleElement.textContent = messageContent.subTitle;
	atrcNoticeWrap.appendChild(subTitleElement);

	/* Button */
	const buttonElement = document.createElement('button');
	buttonElement.classList.add('patterns-store-notice-button');
	buttonElement.textContent = messageContent.btnText;
	buttonElement.addEventListener('click', () => {
		PatternsStorePatternModalCopyGuide();
	});
	atrcNoticeWrap.appendChild(buttonElement);

	atrcNotice.appendChild(atrcNoticeWrap);
	atrcBottomFloat.appendChild(atrcNotice);

	// Append the notice directly to the body
	document.body.appendChild(atrcBottomFloat);

	// For auto-dismissal (optional)
	// setTimeout(() => {
	// 	if (atrcBottomFloat.parentNode) {
	// 		atrcBottomFloat.parentNode.removeChild(atrcBottomFloat);
	// 	}
	// }, 5000);
}

const init = () => {
	const containers = document.querySelectorAll(
		'.wp-block-patterns-store-pattern-copy'
	);
	if (containers) {
		containers.forEach((element) => {
			const button = element.querySelector('button');
			const input = element.querySelector(
				'.wp-block-patterns-store-copy-button__content'
			);

			button.disabled = false;
			button.onclick = async ({ target }) => {
				if (button.classList.contains('pattern-store-button-pattern')) {
					const content = JSON.parse(decodeURIComponent(input.value));

					const success = copyToClipboard(content);

					// Make sure we reset focus in case it was lost in the 'copy' command.
					target.focus();

					if (success) {
						speak(__('Copied pattern to clipboard.', 'patterns-store'));
						button.innerText = button.dataset.labelSuccess;
						PatternsStorePatternCopyMsg({ type: 'copy' });
						setTimeout(() => {
							button.innerText = button.dataset.label;
						}, 5000);
					}
				} else if (
					button.classList.contains('pattern-store-button-pattern-kit')
				) {
					PatternsStorePatternCopyMsg({ type: 'patterns' });
				} else if (
					button.classList.contains('pattern-store-button-no-access')
				) {
					PatternsStorePatternCopyMsg({ type: 'access-denied' });
				}
			};
		});
	}
};

window.addEventListener('load', init);
