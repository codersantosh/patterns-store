/* Close button */
export function PatternsStoreCloseButton() {
	const atrcCloseButton = document.createElement('button');
	// atrcCloseButton.classList.add('patterns-store-bottom-msg','abc');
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
