/* WordPres */
import { __ } from '@wordpress/i18n';
import { speak } from '@wordpress/a11y';
import { render } from '@wordpress/element';

/* Atrc */
import { AtrcCopyToClipboard } from 'atrc';

/* Internal */
import PatternsStoreDynamicElement from '../../utils/dynamic-div';
import { BlocksPatternCopyOrMessage } from '../../admin/pages/patterns/components/pattern-copy-or-message';

/* Local */
/* Caching in global Variables*/
if (!window.PatternsStoreGlobalPatternsKitPatterns) {
	window.PatternsStoreGlobalPatternsKitPatterns = {};
}

async function PatternsStorePatternsKitPatterns({ id }) {
	try {
		if (!PatternsStoreGlobalPatternsKitPatterns.hasOwnProperty(id)) {
			const urlObject = new URL(`${PatternsStoreLocalize.post_type_rest_url}`);
			const searchParams = urlObject.searchParams;
			searchParams.set('parent', id);

			const response = await fetch(urlObject.toString());
			if (!response.ok) {
				throw new Error(`Error fetching posts: ${response.statusText}`);
			}
			const data = await response.json();

			/* Caching */
			window.PatternsStoreGlobalPatternsKitPatterns[id] = data;
		}

		return window.PatternsStoreGlobalPatternsKitPatterns[id];
	} catch (error) {
		console.error(__('Error fetching posts:', 'patterns-store'), error);
	}
	return null;
}

const PatternsStorePatternCopyInit = () => {
	const containers = document.querySelectorAll(
		'.wp-block-patterns-store-pattern-copy'
	);
	if (containers) {
		containers.forEach((element) => {
			const button = element.querySelector('button');

			button.disabled = false;
			button.onclick = async ({ target }) => {
				const patternInfo = { id: button.getAttribute('data-id') };
				let messageType = '';
				let popupType = '';
				if (button.classList.contains('pattern-store-button-pattern')) {
					const input = element.querySelector(
						'.wp-block-patterns-store-copy-button__content'
					);
					const content = JSON.parse(decodeURIComponent(input.value));

					const success = AtrcCopyToClipboard(content);

					// Make sure we reset focus in case it was lost in the 'copy' command.
					button.focus();

					if (success) {
						speak(__('Copied pattern to clipboard.', 'patterns-store'));
						button.innerText = button.dataset.labelSuccess;
						messageType = 'copy';
						setTimeout(() => {
							button.innerText = button.dataset.label;
						}, 5000);
					}
				} else if (
					button.classList.contains('pattern-store-button-pattern-kit')
				) {
					popupType = 'patterns';
					const getPatternKit = await PatternsStorePatternsKitPatterns({
						id: patternInfo.id,
					});
					if (getPatternKit) {
						patternInfo.patterns = getPatternKit;
					}
				} else if (
					button.classList.contains('pattern-store-button-no-access')
				) {
					messageType = 'access-denied';
				}

				if (!messageType && !popupType) {
					return null;
				}

				// Add element to dom/body
				const patternStoreDynamicDiv = PatternsStoreDynamicElement();
				document.body.appendChild(patternStoreDynamicDiv);

				// Render the component into the dynamic element
				render(
					<BlocksPatternCopyOrMessage
						messageType={messageType}
						popupType={popupType}
						pattern={patternInfo}
					/>,
					patternStoreDynamicDiv
				);
			};
		});
	}
};

window.addEventListener('load', PatternsStorePatternCopyInit);
