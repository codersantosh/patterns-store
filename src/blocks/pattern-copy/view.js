/* WordPres */
import { __ } from '@wordpress/i18n';
import { speak } from '@wordpress/a11y';

/* Internal */
import copyToClipboard from '../../utils/copy-to-clipboard';
import { PatternsStoreCloseButton } from '../../blocks-components/close-button';
import { PatternsStorePricing } from '../../blocks-components/pricing';
import { PatternsStorePatternsKitPatterns } from '../../blocks-components/patterns-kit-patterns';
import { PatternsStorePatternModalCopyGuide } from '../../blocks-components/modal-copy-guide';

/* Local */
function PatternsStorePatternCopyMsg({ type, id }) {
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
		existingAtrcBottomFloat.parentNode.removeChild(existingAtrcBottomFloat);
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
		switch (type) {
			case 'copy':
				PatternsStorePatternModalCopyGuide();
				break;

			case 'patterns':
				PatternsStorePatternsKitPatterns({
					id,
				});
				break;

			case 'access-denied':
				PatternsStorePricing({
					id,
				});
				break;

			default:
				break;
		}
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
						PatternsStorePatternCopyMsg({
							type: 'copy',
							id: button.getAttribute('data-id'),
						});
						setTimeout(() => {
							button.innerText = button.dataset.label;
						}, 5000);
					}
				} else if (
					button.classList.contains('pattern-store-button-pattern-kit')
				) {
					PatternsStorePatternCopyMsg({
						type: 'patterns',
						id: button.getAttribute('data-id'),
					});
				} else if (
					button.classList.contains('pattern-store-button-no-access')
				) {
					PatternsStorePatternCopyMsg({
						type: 'access-denied',
						id: button.getAttribute('data-id'),
					});
				}
			};
		});
	}
};

window.addEventListener('load', init);
