const racine = document.documentElement;
const preferenceSysteme = matchMedia('(prefers-color-scheme: dark)');
const bascule = document.querySelector('[data-theme-bascule]');

const lireChoix = () => {
    try {
        const choix = localStorage.getItem('theme');
        return choix === 'sombre' || choix === 'clair' ? choix : null;
    } catch {
        return null;
    }
};

const appliquerTheme = (sombre) => {
    racine.classList.toggle('dark', sombre);
    document.querySelectorAll('meta[name="theme-color"]').forEach((balise) => {
        balise.content = sombre ? '#0b1322' : '#e9f2ff';
    });
    if (bascule) {
        bascule.hidden = false;
        bascule.setAttribute(
            'aria-label',
            sombre
                ? bascule.dataset.libelleClair
                : bascule.dataset.libelleSombre,
        );
    }
};

appliquerTheme(racine.classList.contains('dark'));

bascule?.addEventListener('click', () => {
    const sombre = !racine.classList.contains('dark');
    appliquerTheme(sombre);
    try {
        localStorage.setItem('theme', sombre ? 'sombre' : 'clair');
    } catch {}
});

preferenceSysteme.addEventListener('change', (evenement) => {
    if (lireChoix() === null) {
        appliquerTheme(evenement.matches);
    }
});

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
            image.src = lien.querySelector('img')?.currentSrc || lien.href;
            legende.textContent = lien.dataset.legende ?? '';
            visionneuse.showModal();
        });
    });

    visionneuse.addEventListener('click', () => visionneuse.close());

    visionneuse.addEventListener('close', () => {
        image.removeAttribute('src');
    });
}
