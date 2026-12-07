<?php
$pageTitle = 'À cause de Flash';
$description = "T'inquiète frère, une fois sur le moteur Unity il n'y aura plus aucun souci !";
$currentPage = 'home';
$pageScript = 'assets/bug-generator.js';
?>
<!doctype html>
<html lang="fr">
<?php require __DIR__ . '/partials/head.php'; ?>
<body>
<?php require __DIR__ . '/partials/header.php'; ?>

    <main id="contenu" class="shell" tabindex="-1">
        <section class="hero" aria-labelledby="titre">
            <div class="hero-copy">
                <h1 id="titre">À cause de <span>Flash</span></h1>
                <p class="lead">T’inquiète frère, une fois sur le moteur Unity il n’y aura plus aucun souci&nbsp;!</p>
                <div class="hero-actions">
                    <button class="camelia-button generate-button" type="button" aria-controls="resultat" disabled>
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h3c4.5 0 7.5 12 12 12h3m-4-4 4 4-4 4m0-20 4 4-4 4m4-4h-3c-1.6 0-3 1.6-4.3 3.7M3 18h3c1.6 0 3-1.6 4.3-3.7"/></svg>
                        <span>Générer un bug&nbsp;!</span>
                    </button>
                    <button class="camelia-button camelia-button--secondary share-button" type="button" disabled>
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4"/></svg>
                        <span>Télécharger l’image</span>
                    </button>
                </div>
                <p class="bug-error" role="alert"></p>
                <noscript><p>Activez JavaScript pour générer un bug.</p></noscript>
            </div>
            <div class="hero-art" aria-hidden="true">
                <div class="medallion">
                    <div class="medallion-inner">
                        <img src="assets/favicon.png" alt="" width="144" height="144">
                    </div>
                </div>
            </div>
        </section>

        <section class="camelia-card bug-container" aria-label="Résultat du générateur">
            <div class="quote-icon" aria-hidden="true">
                <svg class="icon" viewBox="0 0 24 24" fill="currentColor"><path d="M4 13c0-4 2-6 6-7v2c-2 1-3 2-3 3h3v7H4zm10 0c0-4 2-6 6-7v2c-2 1-3 2-3 3h3v7h-6z"/></svg>
            </div>
            <p class="bug-result" id="resultat" role="status" aria-atomic="true">Qui peut s’assoir à la même table que Dofus et dire qu’il a des bugs qui sont tout aussi stylés&nbsp;?</p>
        </section>
    </main>

<?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
