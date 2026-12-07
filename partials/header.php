    <svg class="icon-symbols" aria-hidden="true" focusable="false">
        <symbol id="icon-info" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/>
            <path d="M12 11v5m0-8h.01" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </symbol>
        <symbol id="icon-heart" viewBox="0 0 24 24">
            <path d="M12 20 4.7 12.7a4.7 4.7 0 0 1 6.7-6.7l.6.6.6-.6a4.7 4.7 0 0 1 6.7 6.7z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
        </symbol>
    </svg>
    <a class="skip-link camelia-button" href="#contenu">Aller au contenu</a>

    <header class="shell site-header">
        <a class="brand glass" href="./" aria-label="À cause de Flash, accueil"<?= $currentPage === 'home' ? ' aria-current="page"' : '' ?>>
            <img src="assets/favicon.png" alt="" width="40" height="40">
            <span>À cause de Flash</span>
        </a>
        <nav class="site-nav glass" aria-label="Navigation principale">
            <a class="nav-link" href="infos.php" aria-label="Infos" title="Infos"<?= $currentPage === 'infos' ? ' aria-current="page"' : '' ?>>
                <svg class="icon" aria-hidden="true"><use href="#icon-info"/></svg>
                <span>Infos</span>
            </a>
            <a class="nav-link" href="soutenir.php" aria-label="Soutenir" title="Soutenir"<?= $currentPage === 'soutenir' ? ' aria-current="page"' : '' ?>>
                <svg class="icon" aria-hidden="true"><use href="#icon-heart"/></svg>
                <span>Soutenir</span>
            </a>
            <a class="nav-link" href="https://cila.camelia-studio.org/compagnonne/" aria-label="La Compagnonne" title="La Compagnonne">
                <img class="nav-avatar" src="assets/compagnonne.webp" alt="" width="22" height="22">
                <span>La Compagnonne</span>
            </a>
            <div class="theme-controls" role="group" aria-label="Thème d’affichage" hidden>
                <button class="theme-toggle" type="button" aria-label="Thème sombre" aria-pressed="false">
                    <span class="theme-icon" aria-hidden="true"></span>
                </button>
                <button class="theme-system" type="button" aria-label="Suivre le thème du système" aria-pressed="true">Système</button>
            </div>
        </nav>
    </header>
