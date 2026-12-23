<?php

declare(strict_types=1);

abstract class AbstractView
{
    protected string $titre;

    abstract public function afficher(): string;

    public function genererPage(): string
    {
        $titre = htmlspecialchars($this->titre, ENT_QUOTES, 'UTF-8');
        $contenu = $this->afficher();

        return <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>{$titre} - Qualité de l'eau</title>
            <link rel="stylesheet" href="css/style.css">
        </head>
        <body>
            <header class="entete">
                <details class="menu">
                    <summary aria-label="Menu"><span></span><span></span><span></span></summary>
                    <nav>
                        <ul>
                            <li><a href="index.php?page=accueil">Accueil</a></li>
                            <li><a href="index.php?page=donnees">Données publiques</a></li>
                            <li><a href="index.php?page=recherche">Recherche</a></li>
                            <li><a href="index.php?page=mentionsLegales">Mentions légales</a></li>
                            <li><a href="index.php?page=planSite">Plan du site</a></li>
                        </ul>
                    </nav>
                </details>
                <a class="entete-accueil" href="index.php?page=accueil">Accueil</a>
                <span class="logo" aria-hidden="true">💧</span>
            </header>

            <main>
                {$contenu}
            </main>

            <footer class="pied">
                <section>
                    <h2>À propos du site</h2>
                </section>
                <section>
                    <h2>Restez connectés</h2>
                    <ul>
                        <li><a href="https://www.reddit.com/">Suivez-nous sur Reddit</a></li>
                        <li><a href="https://www.instagram.com/">Suivez-nous sur Instagram</a></li>
                    </ul>
                </section>
                <section>
                    <h2>Contact</h2>
                    <ul>
                        <li>adresse : chemin du boulevard des tenracs</li>
                        <li>numéro : 06 12 34 56 78</li>
                        <li>mail : <a href="mailto:butinfosaeKYS@protonmail.com">butinfosaeKYS@protonmail.com</a></li>
                    </ul>
                </section>
            </footer>
        </body>
        </html>
        HTML;
    }

    public function __construct(string $titre)
    {
        $this->titre = $titre;
    }
}
