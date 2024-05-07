/* WordPress */
import { addQueryArgs } from '@wordpress/url';
import { decodeEntities } from '@wordpress/html-entities';

/* Internal */
import {
	PatternsStoreModal,
	PatternsStoreModalContent,
} from './../../blocks-components/modal';
import { PatternsStoreCloseButton } from './../../blocks-components/close-button';

/* Internal */
const PatternsStoreGlobalRelatedItems = {};

async function PatternsStoreGetRelatedItems({ currentPattern, postIds }) {
	if ('pattern-kit' === currentPattern['product-type']) {
		if (currentPattern.patterns) {
			return currentPattern.patterns;
		}
	} else {
		try {
			const cacheKey =
				postIds && postIds.length ? 'ps-' + postIds.join('-') : null;
			if (!cacheKey) {
				return null;
			}
			if (!PatternsStoreGlobalRelatedItems.hasOwnProperty(cacheKey)) {
				const urlObject = new URL(
					`${patternsStoreData.rest_url}wp/v2/edd-downloads`
				);
				urlObject.searchParams.append('include', postIds.join(','));
				const response = await fetch(urlObject.toString());
				if (!response.ok) {
					throw new Error(`Error fetching posts: ${response.statusText}`);
				}
				const data = await response.json();

				/* Caching */
				PatternsStoreGlobalRelatedItems[cacheKey] = data;
			}
			return PatternsStoreGlobalRelatedItems[cacheKey];
		} catch (error) {
			console.error('Error fetching posts:', error);
			return null;
		}
	}
}

function PatternsStoreGetPrevNextPtterns({ currentPattern, relatedItems }) {
	const prevNext = {
		prev: null,
		next: null,
	};

	if (currentPattern && relatedItems && Array.isArray(relatedItems)) {
		const index = relatedItems.findIndex((obj) => obj.id === currentPattern.id);

		if (index !== -1) {
			// Set prev and next based on the found index
			const prev = index > 0 ? relatedItems[index - 1] : null;
			const next =
				index < relatedItems.length - 1 ? relatedItems[index + 1] : null;

			prevNext.prev = prev;
			prevNext.next = next;
		}
	}

	return prevNext;
}

async function PatternsStorePatternModalPreviewDynamic({
	sidebarContentEl,
	mainProduct,
	iframeEl,
	prevEl,
	nextEl,
	postIds,
}) {
	/* first empty sidebar content element */
	if (sidebarContentEl.firstChild) {
		while (sidebarContentEl.firstChild) {
			sidebarContentEl.removeChild(sidebarContentEl.firstChild);
		}
	}

	/* Related Items */
	const relatedItems = await PatternsStoreGetRelatedItems({
		currentPattern: mainProduct,
		postIds,
	});

	/* Preve Next Items */
	let prevNextPattern = PatternsStoreGetPrevNextPtterns({
		currentPattern: mainProduct,
		relatedItems,
	});
	if (!prevNextPattern.prev) {
		prevEl.disabled = true;
	} else {
		prevEl.addEventListener('click', () => {
			PatternsStorePatternModalPreviewDynamic({
				sidebarContentEl: sidebarContentEl,
				mainProduct: prevNextPattern.prev,
				iframeEl: iframeEl,
				prevEl: prevEl,
				nextEl: nextEl,
				postIds: postIds,
			});
		});
	}

	if (!prevNextPattern.next) {
		nextEl.disabled = true;
	} else {
		nextEl.addEventListener('click', () => {
			PatternsStorePatternModalPreviewDynamic({
				sidebarContentEl: sidebarContentEl,
				mainProduct: prevNextPattern.next,
				iframeEl: iframeEl,
				prevEl: prevEl,
				nextEl: nextEl,
				postIds: postIds,
			});
		});
	}

	// Create ps-preview__modal--cont-itm wrapper
	const psPreviewModalContItm = document.createElement('div');
	psPreviewModalContItm.classList.add('ps-preview__modal--cont-itm');

	// Create h4 element
	const h4 = document.createElement('h4');
	// Set inner text using decodeEntities
	h4.innerText = decodeEntities(mainProduct.title.rendered);

	// Create ps-ls-itm-preview wrapper
	const psLsItmPreview = document.createElement('div');
	psLsItmPreview.classList.add('ps-ls-itm-preview', 'at-pos', 'at-z-idx');

	// Create img element
	const img = document.createElement('img');
	img.src = mainProduct.featured_images.full.url;
	img.alt = decodeEntities(mainProduct.title.rendered);

	// Create PatternCopyOrMessage component
	const patternCopyOrMessage = document.createElement('div');
	patternCopyOrMessage.setAttribute('pattern', mainProduct);
	patternCopyOrMessage.setAttribute('showGuide', 'false');

	// Append img and patternCopyOrMessage to psLsItmPreview
	psLsItmPreview.appendChild(img);
	psLsItmPreview.appendChild(patternCopyOrMessage);

	// Create hr element
	const hr = document.createElement('hr');

	// Append h4, psLsItmPreview, and hr to psPreviewModalContItm
	psPreviewModalContItm.appendChild(h4);
	psPreviewModalContItm.appendChild(psLsItmPreview);
	psPreviewModalContItm.appendChild(hr);

	sidebarContentEl.appendChild(psPreviewModalContItm);
}

function PatternsStorePatternModalPreview({ id, previewPattern, postIds }) {
	/* Modal */
	const atrcModal = PatternsStoreModal();
	atrcModal.classList.add('ps-preview__modal');

	/* Modal Content */
	const atrcModalContent = PatternsStoreModalContent();
	atrcModalContent.classList.add('ps-preview__modal--body');

	// Sidebar
	const psPreviewModalSidebar = document.createElement('div');
	atrcModalContent.classList.add(
		'ps-preview__modal--sidebar',
		'at-pos',
		'at-z-idx',
		'at-trs',
		'at-bg-cl',
		'at-bdr',
		'at-box-szg',
		'at-h',
		'at-w'
	);

	// Sidebar Header
	const psPreviewModalHeader = document.createElement('header');
	atrcModalContent.classList.add(
		'ps-preview__modal--hdr',
		'at-pos',
		'at-z-idx',
		'at-bg-cl',
		'at-bdr'
	);

	// Sidebar Header Actions
	const psPreviewModalHeaderActions = document.createElement('div');
	psPreviewModalHeaderActions.classList.add('ps-preview__modal--hdr-actions');

	/* Close button */
	const psPreviewModalCloseButton = PatternsStoreCloseButton();
	// Add click event listener to close button
	psPreviewModalCloseButton.addEventListener('click', () => {
		if (atrcModal.parentNode) {
			atrcModal.parentNode.removeChild(atrcModal);
		}
	});
	psPreviewModalHeaderActions.appendChild(psPreviewModalCloseButton);

	// Previous button
	const psPreviewModalPrevButton = document.createElement('button');
	psPreviewModalPrevButton.classList.add(
		'ps-preview__modal--prev',
		'at-h',
		'at-m'
	);
	psPreviewModalPrevButton.innerHTML =
		'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="at-svg" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/></svg>';

	psPreviewModalHeaderActions.appendChild(psPreviewModalPrevButton);

	// Next button
	const psPreviewModalNextButton = document.createElement('button');
	psPreviewModalNextButton.classList.add(
		'ps-preview__modal--next',
		'at-h',
		'at-m'
	);
	psPreviewModalNextButton.innerHTML =
		'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="at-svg" viewBox="0 0 16 16"> <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/></svg>';

	psPreviewModalHeaderActions.appendChild(psPreviewModalNextButton);

	// Append actions to the header
	psPreviewModalHeader.appendChild(psPreviewModalHeaderActions);

	// Append header to the sidebar
	psPreviewModalSidebar.appendChild(psPreviewModalHeader);

	// Sidebar content
	const psPreviewModalContent = document.createElement('div');
	psPreviewModalContent.classList.add(
		'ps-preview__modal--cont',
		'at-p',
		'at-pos',
		'at-w',
		'at-h',
		'at-ovf',
		'at-d-non',
		'at-lg-blk',
		'at-z-idx'
	);

	// Append content to the sidebar
	psPreviewModalSidebar.appendChild(psPreviewModalContent);

	// Sidebar footer
	const psPreviewModalFooter = document.createElement('footer');
	psPreviewModalFooter.classList.add(
		'ps-preview__modal--ftr',
		'at-w',
		'at-bdr',
		'at-bg-cl',
		'at-d-non',
		'at-lg-blk'
	);

	// Sidebar footer content
	const psPreviewModalFooterContent = document.createElement('div');
	psPreviewModalFooterContent.classList.add(
		'at-h',
		'at-flx',
		'at-al-itm-strh',
		'at-jfy-cont-btw'
	);

	// Footer actions
	const psPreviewModalToggleControlsButton = document.createElement('button');
	psPreviewModalToggleControlsButton.classList.add('ps-preview__collapse--btn');

	psPreviewModalToggleControlsButton.innerHTML =
		'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="at-svg" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z"/></svg>';
	psPreviewModalToggleControlsButton.addEventListener('click', () => {
		psPreviewModalToggleControlsButton.classList.toggle('at-pos');
		psPreviewModalToggleControlsButton.classList.toggle('at-z-idx');
	});

	psPreviewModalFooterContent.appendChild(psPreviewModalToggleControlsButton);

	// Devices
	const psPreviewModalDeviceButtons = document.createElement('div');
	psPreviewModalDeviceButtons.classList.add('ps-preview__modal--devices');

	const deviceLabels = ['desktop', 'tablet', 'mobile'];
	deviceLabels.forEach((device) => {
		const deviceButton = document.createElement('button');
		deviceButton.addEventListener('click', () => {
			psPreviewModalDeviceButtons.querySelectorAll('button').forEach((btn) => {
				btn.classList.remove('ps-btn-active');
			});
			deviceButton.classList.add('ps-btn-active');
			atrcModalContent.classList.remove(
				'ps-preview__modal--device-t',
				'ps-preview__modal--device-d',
				'ps-preview__modal--device-m'
			);
			atrcModalContent.classList.add(
				'ps-preview__modal--device-' + device.charAt(0)
			);
		});

		const deviceIcon = document.createElement('svg');
		deviceIcon.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
		deviceIcon.setAttribute('width', '16');
		deviceIcon.setAttribute('height', '16');
		deviceIcon.setAttribute('fill', 'currentColor');
		deviceIcon.setAttribute('class', 'at-svg');
		deviceIcon.setAttribute('viewBox', '0 0 16 16');

		// Replace '...' with actual path data when different device
		let pathData = '';
		switch (device) {
			case 'tablet':
				pathData =
					'M12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/><path d="M8 14a1 1 0 1 0 0-2 1 1 0 0 0 0 2';
				break;
			case 'mobile':
				pathData =
					'M11 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM5 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/><path d="M8 14a1 1 0 1 0 0-2 1 1 0 0 0 0 2';
				break;
			default:
				pathData =
					'M0 4s0-2 2-2h12s2 0 2 2v6s0 2-2 2h-4q0 1 .25 1.5H11a.5.5 0 0 1 0 1H5a.5.5 0 0 1 0-1h.75Q6 13 6 12H2s-2 0-2-2zm1.398-.855a.76.76 0 0 0-.254.302A1.5 1.5 0 0 0 1 4.01V10c0 .325.078.502.145.602q.105.156.302.254a1.5 1.5 0 0 0 .538.143L2.01 11H14c.325 0 .502-.078.602-.145a.76.76 0 0 0 .254-.302 1.5 1.5 0 0 0 .143-.538L15 9.99V4c0-.325-.078-.502-.145-.602a.76.76 0 0 0-.302-.254A1.5 1.5 0 0 0 13.99 3H2c-.325 0-.502.078-.602.145';
		}
		deviceIcon.innerHTML = `<path d="${pathData}"/>`;

		const deviceLabelText = document.createElement('span');
		deviceLabelText.classList.add('screen-reader-text');
		deviceLabelText.textContent = `Enter ${device} preview mode`;

		deviceButton.appendChild(deviceLabelText);
		deviceButton.appendChild(deviceIcon);
		psPreviewModalDeviceButtons.appendChild(deviceButton);
	});

	psPreviewModalFooterContent.appendChild(psPreviewModalDeviceButtons);
	psPreviewModalFooter.appendChild(psPreviewModalFooterContent);

	// Append footer to the sidebar
	psPreviewModalSidebar.appendChild(psPreviewModalFooter);

	/* Dynamic Iframe wrapper and content */
	const iframeWrap = document.createElement('div');
	iframeWrap.classList.add(
		'at-trs',
		'at-p',
		'at-pos',
		'at-h',
		'at-w',
		'ps-preview__modal--main'
	);
	const iframe = document.createElement('iframe');

	iframe.src = addQueryArgs(previewPattern.link, {
		view: 'patterns-store-pattern-only',
	});
	iframe.frameBorder = 0;
	iframe.tabIndex = -1;
	iframe.style.width = '100%';
	iframe.style.height = '100%';

	iframeWrap.appendChild(iframe);

	// Append the atrcModalContent
	atrcModalContent.appendChild(psPreviewModalSidebar);
	atrcModalContent.appendChild(iframeWrap);

	// Append the atrcModalContent to modal
	atrcModal.appendChild(atrcModalContent);

	// Append the modal directly to the body
	document.body.appendChild(atrcModal);

	/* Dynamic data */
	PatternsStorePatternModalPreviewDynamic({
		sidebarContentEl: psPreviewModalContent,
		mainProduct: previewPattern,
		iframeEl: iframe,
		prevEl: psPreviewModalPrevButton,
		nextEl: psPreviewModalNextButton,
		postIds: postIds,
	});
}
const PatternsStoreGlobalPatternsPreview = {};
async function PatternsStoreInitPreview({ id, postIds }) {
	try {
		if (!PatternsStoreGlobalPatternsPreview.hasOwnProperty(id)) {
			const urlObject = new URL(
				`${patternsStoreData.rest_url}wp/v2/edd-downloads/${id}`
			);

			const response = await fetch(urlObject.toString());
			if (!response.ok) {
				throw new Error(`Error fetching posts: ${response.statusText}`);
			}
			const data = await response.json();

			/* Caching */
			PatternsStoreGlobalPatternsPreview[id] = data;
		}

		PatternsStorePatternModalPreview({
			id: id,
			postIds: postIds,
			previewPattern: PatternsStoreGlobalPatternsPreview[id],
		});
	} catch (error) {
		console.error('Error fetching posts:', error);
	}
}

function PatternsStoreGetPostIdsFromPreviewButtons(element) {
	const postIds = [];
	const postTemplates = element.closest('.wp-block-post-template');
	if (postTemplates) {
		const previewButtons = postTemplates.querySelectorAll(
			'.pattern-store-button-preview'
		);
		if (previewButtons) {
			previewButtons.forEach((postData) => {
				postIds.push(parseInt(postData.getAttribute('data-id')));
			});
		}
	}
	return postIds;
}

const init = () => {
	const containers = document.querySelectorAll('.pattern-store-button-preview');
	if (containers) {
		containers.forEach((element) => {
			element.disabled = false;
			element.onclick = async () => {
				PatternsStoreInitPreview({
					id: element.getAttribute('data-id'),
					postIds: PatternsStoreGetPostIdsFromPreviewButtons(element),
				});
			};
		});
	}
};
window.addEventListener('load', init);
