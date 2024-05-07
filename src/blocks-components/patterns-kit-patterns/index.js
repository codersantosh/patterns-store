/* WordPress */
import { __ } from '@wordpress/i18n';
import { speak } from '@wordpress/a11y';

/* Internal */
import { PatternsStoreCloseButton } from './../close-button';
import { PatternsStoreModal, PatternsStoreModalContent } from './../modal';
import copyToClipboard from '../../utils/copy-to-clipboard';

/* Local */
/* List patterns of pattern kits on modal */
/* For caching 
PatternsStoreGlobalPatternsKitPatterns is global on pyblic js
*/
const PatternsStoreGlobalPatternsKitPatternsHTML = {};
function PatternsStorePatternModalPatternsKitPatterns({ patterns, id }) {
	/* Modal */
	if (!PatternsStoreGlobalPatternsKitPatternsHTML.hasOwnProperty(id)) {
		const atrcModal = PatternsStoreModal();

		/* Modal Content */
		const atrcModalContent = PatternsStoreModalContent();

		/* Close button */
		const atrcCloseButton = PatternsStoreCloseButton();
		// Add click event listener to close button
		atrcCloseButton.addEventListener('click', () => {
			if (atrcModal.parentNode) {
				atrcModal.parentNode.removeChild(atrcModal);
			}
		});

		atrcModalContent.appendChild(atrcCloseButton);

		/* Title */
		const titleElement = document.createElement('h4');
		titleElement.textContent = __(
			'Explore all patterns within this pattern kit.',
			'patterns-store'
		);
		atrcModalContent.appendChild(titleElement);

		/* Loop patterns */
		if (patterns) {
			patterns.forEach((item) => {
				/* Item container */
				const itemContainer = document.createElement('div');
				itemContainer.classList.add(
					'patterns-store-ls-itm',
					'at-bg-cl',
					'at-bg-white',
					'at-bdr'
				);

				/* Item link */
				const itemLink = document.createElement('a');
				itemLink.classList.add('at-lnk', 'at-txt');
				itemLink.href = item.link;

				/* Featured Image */
				const itemFigure = document.createElement('figure');
				itemFigure.classList.add('at-fig', 'at-fig-img');

				const itemFi = document.createElement('img');
				itemFi.classList.add('at-img');
				itemFi.src = item.featured_images.full.url;
				itemFi.alt = item.title.rendered;

				/* Item ctions */
				const itemActions = document.createElement('div');
				itemActions.classList.add(
					'patterns-store-ls-itm-actions',
					'at-pos',
					'at-z-idx',
					'at-vis',
					'at-opa',
					'at-trs',
					'at-tf'
				);

				/* Item Copy */
				const itemCopy = document.createElement('button');
				itemCopy.classList.add('at-btn', 'at-btn-primary');
				itemCopy.textContent = __('Copy', 'patterns-store');
				itemCopy.dataset.label = __('Copy', 'patterns-store');
				itemCopy.dataset.labelSuccess = __('Copied', 'patterns-store');

				itemCopy.onclick = async ({ target }) => {
					const content = item.pattern_content;

					const success = copyToClipboard(content);

					// Make sure we reset focus in case it was lost in the 'copy' command.
					target.focus();

					if (success) {
						speak(__('Copied pattern to clipboard.', 'patterns-store'));
						itemCopy.innerText = itemCopy.dataset.labelSuccess;
						setTimeout(() => {
							itemCopy.innerText = itemCopy.dataset.label;
						}, 5000);
					}
				};

				/* Content */
				const itemContent = document.createElement('div');
				itemContent.classList.add('at-cont', 'at-p');

				/* Title with price */
				const itemTitleWrap = document.createElement('div');
				itemTitleWrap.classList.add('at-flx', 'at-jfy-cont-btw', 'at-gap');

				/* Title */
				const itemTitleheading = document.createElement('h4');
				itemTitleheading.classList.add(
					'at-txt',
					'patterns-store-ls-itm-ttl',
					'at-m',
					'at-txt-h4'
				);

				const titleLink = document.createElement('a');
				titleLink.classList.add(
					'at-lnk',
					'at-txt',
					'patterns-store-ls-itm-ttl-lnk'
				);
				titleLink.href = item.link;
				titleLink.textContent = item.title.rendered;

				const itemPricing = document.createElement('span');
				itemPricing.classList.add(
					'at-txt',
					'patterns-store-ls-itm-pricing',
					'patterns-store-free',
					'at-txt-span'
				);
				itemPricing.textContent = item.price
					? item.price
					: __('Free', 'patterns-store');

				itemFigure.appendChild(itemFi);
				itemLink.appendChild(itemFigure);

				itemActions.appendChild(itemCopy);

				itemTitleheading.appendChild(titleLink);
				itemTitleWrap.appendChild(itemTitleheading);
				itemTitleWrap.appendChild(itemPricing);

				itemContent.appendChild(itemLink);
				itemContent.appendChild(itemTitleWrap);
				itemContent.appendChild(itemActions);

				itemContainer.appendChild(itemContent);

				atrcModalContent.appendChild(itemContainer);
			});
		}

		/* Caching */
		// Append the atrcModalContent to modal
		atrcModal.appendChild(atrcModalContent);
		PatternsStoreGlobalPatternsKitPatternsHTML[id] = atrcModal;
	}

	// Append the modal directly to the body
	document.body.appendChild(PatternsStoreGlobalPatternsKitPatternsHTML[id]);
}
export async function PatternsStorePatternsKitPatterns({ id }) {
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

		PatternsStorePatternModalPatternsKitPatterns({
			id: id,
			patterns: PatternsStoreGlobalPatternsKitPatterns[id],
		});
	} catch (error) {
		console.error('Error fetching posts:', error);
	}
}
