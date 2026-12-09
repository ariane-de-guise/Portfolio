const visionneuse = document.getElementById('visionneuse');

if (visionneuse instanceof HTMLDialogElement) {
    const image = visionneuse.querySelector('[data-visionneuse-image]');
    const legende = visionneuse.querySelector('[data-visionneuse-legende]');

    document.querySelectorAll('a[data-agrandir]').forEach((lien) => {
        lien.addEventListener('click', (evenement) => {
            evenement.preventDefault();
            image.src = lien.href;
            image.alt = lien.dataset.legende ?? '';
            legende.textContent = lien.dataset.legende ?? '';
            visionneuse.showModal();
        });
    });

    visionneuse.addEventListener('click', () => visionneuse.close());

    visionneuse.addEventListener('close', () => {
        image.removeAttribute('src');
    });
}
