const visionneuse = document.getElementById('visionneuse');

if (visionneuse instanceof HTMLDialogElement) {
    const image = visionneuse.querySelector('[data-visionneuse-image]');
    const legende = visionneuse.querySelector('[data-visionneuse-legende]');

    document.querySelectorAll('a[data-agrandir]').forEach((lien) => {
        lien.addEventListener('click', (evenement) => {
            if (
                evenement.button !== 0 ||
                evenement.metaKey ||
                evenement.ctrlKey ||
                evenement.shiftKey ||
                evenement.altKey
            ) {
                return;
            }

            evenement.preventDefault();
            image.src = lien.href;
            legende.textContent = lien.dataset.legende ?? '';
            visionneuse.showModal();
        });
    });

    visionneuse.addEventListener('click', () => visionneuse.close());

    visionneuse.addEventListener('close', () => {
        image.removeAttribute('src');
    });
}
