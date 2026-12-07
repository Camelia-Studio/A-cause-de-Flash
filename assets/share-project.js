if (navigator.clipboard?.writeText) {
    const copyButton = document.getElementById('copy-project');
    const projectLink = document.getElementById('project-link');
    const status = document.getElementById('share-status');

    copyButton.hidden = false;
    copyButton.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(projectLink.href);
            status.textContent = 'Lien copié.';
        } catch {
            status.textContent = 'La copie a échoué. Utilise le lien du générateur ci-dessus.';
        }
    });
}
