const flowerSelection = document.querySelector('[data-flower-selection]');

if (flowerSelection) {
    const maximumSelections = Number(flowerSelection.dataset.maxSelections);
    const flowerCount = document.getElementById('flower-count');
    const selectionStatus = document.getElementById('flower-selection-status');
    const chooseWrapButton = document.getElementById('choose-wrap');

    const updateFlowerSelection = () => {
        const flowerInputs = Array.from(flowerSelection.querySelectorAll('[data-flower-input]'));
        const selectedCount = flowerInputs.filter((input) => input.checked).length;
        const limitReached = selectedCount >= maximumSelections;

        flowerCount.textContent = `${selectedCount} of ${maximumSelections} flowers selected`;
        selectionStatus.textContent = limitReached
            ? `You’ve reached the limit of ${maximumSelections} flowers.`
            : 'Select up to five flowers for your bouquet.';
        chooseWrapButton.disabled = selectedCount === 0;

        flowerInputs.forEach((input) => {
            const card = input.nextElementSibling;
            const isSelected = input.checked;
            const isUnavailable = !isSelected && limitReached;

            input.disabled = isUnavailable;
            card.classList.toggle('border-success', isSelected);
            card.classList.toggle('shadow', isSelected);
            card.classList.toggle('is-selected', isSelected);
            card.classList.toggle('opacity-50', isUnavailable);
        });
    };

    flowerSelection.addEventListener('change', (event) => {
        if (event.target.matches('[data-flower-input]')) {
            updateFlowerSelection();
        }
    });

    updateFlowerSelection();
}

const wrapSelection = document.querySelector('[data-wrap-selection]');

if (wrapSelection) {
    const wrapInputs = Array.from(wrapSelection.querySelectorAll('[data-wrap-input]'));
    const wrapCount = document.getElementById('wrap-count');
    const selectionStatus = document.getElementById('wrap-selection-status');
    const chooseBouquetButton = document.getElementById('choose-bouquet');

    const updateWrapSelection = () => {
        const selectedCount = wrapInputs.filter((input) => input.checked).length;

        wrapCount.textContent = `${selectedCount} of 1 wrap selected`;
        selectionStatus.textContent = selectedCount === 0
            ? 'Select a wrap to continue.'
            : 'Your wrap is selected. Finish your bouquet.';
        chooseBouquetButton.disabled = selectedCount === 0;

        wrapInputs.forEach((input) => {
            input.nextElementSibling.classList.toggle('is-selected', input.checked);
        });
    };

    wrapSelection.addEventListener('change', (event) => {
        if (event.target.matches('[data-wrap-input]')) {
            updateWrapSelection();
        }
    });

    updateWrapSelection();
}

const shareBouquetButton = document.querySelector('[data-share-bouquet]');

if (shareBouquetButton) {
    const shareStatus = document.querySelector('[data-share-status]');
    const shareUrl = shareBouquetButton.dataset.shareUrl;

    shareBouquetButton.addEventListener('click', async () => {
        shareStatus.textContent = '';

        try {
            if (navigator.share) {
                await navigator.share({
                    title: 'My bouquet',
                    text: 'Take a look at the bouquet I made.',
                    url: shareUrl,
                });
                shareStatus.textContent = 'Bouquet shared.';

                return;
            }

            await navigator.clipboard.writeText(shareUrl);
            shareStatus.textContent = 'Share link copied.';
        } catch (error) {
            if (error instanceof DOMException && error.name === 'AbortError') {
                return;
            }

            shareStatus.textContent = 'Unable to share this bouquet right now.';
        }
    });
}
