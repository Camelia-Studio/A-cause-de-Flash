<?php
$pageTitle = 'Soutenir · À cause de Flash';
$description = 'Soutenir À cause de Flash et les projets de Camélia Studio par un don, un partage ou une contribution.';
$currentPage = 'soutenir';
$pageScript = 'assets/share-project.js';
?>
<!doctype html>
<html lang="fr">
<?php require __DIR__ . '/partials/head.php'; ?>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

    <main id="contenu" class="shell content-page" tabindex="-1">
        <section class="hero hero--compact hero--support" aria-labelledby="titre">
            <div>
                <h1 id="titre">Soutenir <span>À cause de Flash</span></h1>
                <p class="lead">Le générateur est libre et gratuit. Un don à Camélia Studio aide l’association à héberger et à maintenir ses projets.</p>
                <div class="content-actions">
                    <a class="camelia-button" href="https://fr.tipeee.com/asso-camelia">
                        <svg class="icon" aria-hidden="true"><use href="#icon-heart"/></svg>
                        Faire un don sur Tipeee
                    </a>
                    <a href="#contribuer">Autres façons d’aider</a>
                </div>
            </div>
            <aside class="support-panel" aria-label="Association bénéficiaire">
                <img src="assets/camelia.webp" alt="" width="72" height="72">
                <div>
                    <strong>Camélia Studio</strong>
                    <p>L’association qui porte le projet.</p>
                </div>
            </aside>
        </section>

        <section id="contribuer" class="content-section" aria-labelledby="soutiens">
            <h2 id="soutiens">Autres façons d’aider</h2>
            <div class="content-grid">
                <article class="camelia-card prose-card">
                    <h3>Partager le générateur</h3>
                    <p>Envoie le lien à ta guilde ou à tes amis qui jouent à Dofus.</p>
                    <div class="content-actions">
                        <button class="camelia-button camelia-button--secondary" type="button" id="copy-project" hidden>Copier le lien</button>
                        <a id="project-link" href="https://cila.camelia-studio.org/a-cause-de-flash/">Lien du générateur</a>
                    </div>
                    <p id="share-status" role="status"></p>
                </article>
                <article class="camelia-card prose-card">
                    <h3>Proposer un bug</h3>
                    <p>Tu as vécu un bug mémorable&nbsp;? Propose-le pour enrichir les phrases du générateur.</p>
                    <div class="content-actions">
                        <a href="https://git.crystalyx.net/camelia-studio/A-cause-de-Flash/issues">Ouvrir un ticket</a>
                    </div>
                </article>
                <article class="camelia-card prose-card">
                    <h3>Contribuer au code</h3>
                    <p>Le dépôt contient le générateur et les listes de phrases. Tu peux y proposer une amélioration.</p>
                    <div class="content-actions">
                        <a href="https://git.crystalyx.net/camelia-studio/A-cause-de-Flash">Consulter le dépôt</a>
                    </div>
                </article>
            </div>
        </section>
    </main>

<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
