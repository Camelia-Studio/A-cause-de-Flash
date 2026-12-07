<?php
$pageTitle = 'Infos · À cause de Flash';
$description = 'L’origine d’À cause de Flash, le fonctionnement du générateur de bugs Dofus, ses crédits et sa licence.';
$currentPage = 'infos';
?>
<!doctype html>
<html lang="fr">
<?php require __DIR__ . '/partials/head.php'; ?>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

    <main id="contenu" class="shell content-page" tabindex="-1">
        <section class="hero hero--compact" aria-labelledby="titre">
            <div>
                <h1 id="titre">À propos du <span>projet</span></h1>
                <p class="lead">À cause de Flash détourne les bugs de Dofus pour en faire des phrases absurdes à partager avec ta guilde.</p>
            </div>
        </section>

        <section class="camelia-card prose-card" aria-labelledby="origine">
            <h2 id="origine">Né dans une guilde</h2>
            <p>Le site est né à l’initiative de <a href="https://camelia-studio.org/sufokia/">La Compagnie de Sufokia</a>, une guilde du serveur Orukam. Il assemble au hasard une accroche, un bug et une fonctionnalité du jeu, puis te laisse télécharger le résultat en image.</p>
            <div class="content-actions">
                <a class="camelia-button" href="./">Ouvrir le générateur</a>
                <a href="https://git.crystalyx.net/camelia-studio/A-cause-de-Flash">Voir le code source</a>
            </div>
        </section>

        <div class="content-grid content-grid--two">
            <section class="camelia-card prose-card" aria-labelledby="credits">
                <h2 id="credits">Crédits et licence</h2>
                <p>Le code est publié par <a href="https://camelia-studio.org/">Camélia Studio</a> sous <a href="LICENSE.md">licence MIT</a>. À cause de Flash est un site de fans. Dofus et ses illustrations appartiennent à Ankama.</p>
            </section>
            <section class="camelia-card prose-card" aria-labelledby="contact">
                <h2 id="contact">Nous contacter</h2>
                <p>Une idée de phrase ou un problème sur le site&nbsp;? Discutons-en sur Discord ou sur le dépôt du projet.</p>
                <div class="content-actions">
                    <a href="https://discord.gg/nBuZ9vJ">Rejoindre le Discord</a>
                    <a href="https://git.crystalyx.net/camelia-studio/A-cause-de-Flash/issues">Ouvrir un ticket</a>
                </div>
            </section>
        </div>
    </main>

<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
