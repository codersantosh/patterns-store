/* Modals */
export function PatternsStoreModal() {
	// Check for existing notice element and remove it if present
	const existingEl = document.querySelector('.patterns-store-modal');
	if (existingEl) {
		existingEl.parentNode.removeChild(existingEl);
	}

	const atrcModal = document.createElement('div');
	atrcModal.classList.add('patterns-store-modal', 'at-pos');
	return atrcModal;
}

export function PatternsStoreModalContent() {
	const atrcModalContent = document.createElement('div');
	atrcModalContent.classList.add('patterns-store-modal-content');
	return atrcModalContent;
}
