<?php

declare(strict_types=1);

namespace EauPotable\Pages;

class RechercheView extends AbstractView
{
    /** @param list<array{nom: string, code: string}> $communes */
    public function __construct(private array $communes = [])
    {
        parent::__construct('Recherche');
    }

    public function afficher(): string
    {
        $lignes = '';
        foreach ($this->communes as $commune){
            $nom = htmlspecialchars($commune['nom'], ENT_QUOTES, 'UTF-8');
            $code = urlencode($commune['code']);
            $lignes .= "<li><a href=\"/commune?code={$code}\">{$nom}</a></li>";
        }
    return <<<HTML
        <section class="recherche">
            <h1>Critères de recherche</h1>
            <form method="get">
                <label for="commune">Commune</label>
                <input type="text" id="commune" name="commune" placeholder="Nom de la commune" required>
                <button type="submit">Rechercher</button>
            </form>
            <ul class="resultats">{$lignes}</ul>
        </section>
        HTML;
    }
}
