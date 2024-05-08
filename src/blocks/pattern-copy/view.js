/* WordPres */
import { __ } from '@wordpress/i18n';
import { speak } from '@wordpress/a11y';
import { render } from '@wordpress/element';

/* Internal */
import { BlocksPatternCopyOrMessage } from '../../public/components/pattern-copy-or-message';
import { AtrcCopyToClipboard } from 'atrc';

/* Local */
//PatternsStoreGlobalPatternsKitPatterns is global on pyblic js
async function PatternsStorePatternsKitPatterns({ id }) {
	try {
		if (!PatternsStoreGlobalPatternsKitPatterns.hasOwnProperty(id)) {
			const urlObject = new URL(
				`${patternsStoreData.rest_url}wp/v2/edd-downloads`
			);
			const searchParams = urlObject.searchParams;
			searchParams.set('parent', id);

			const response = await fetch(urlObject.toString());
			if (!response.ok) {
				throw new Error(`Error fetching posts: ${response.statusText}`);
			}
			const data = await response.json();

			/* Caching */
			PatternsStoreGlobalPatternsKitPatterns[id] = data;
		}

		return PatternsStoreGlobalPatternsKitPatterns[id];
	} catch (error) {
		console.error('Error fetching posts:', error);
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
					messageType = 'patterns';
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

				if (!messageType) {
					return null;
				}

				// Plain JavaScript - Create a dynamic component and append it to the body
				const dynamicDiv = document.createElement('div');
				dynamicDiv.setAttribute('id', 'dynamicDiv');
				document.body.appendChild(dynamicDiv);

				// Render the component into the root element
				render(
					<BlocksPatternCopyOrMessage
						messageType={messageType}
						pattern={patternInfo}
					/>,
					dynamicDiv
				);
			};
		});
	}
};

window.addEventListener('load', PatternsStorePatternCopyInit);
