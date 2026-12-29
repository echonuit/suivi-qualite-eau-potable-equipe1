<?php

declare(strict_types=1);

namespace EauPotable\Metier;

use EauPotable\Donnees\rechercheModel;
use EauPotable\Pages\RechercheView;

class rechercheController
{
    public function __construct() {}

    public function rechercheModel(): rechercheModel
    {
        return new rechercheModel();
    }

    public function index(): string
    {
        return (new RechercheView())->genererPage();
    }

    public function chercherCommune(string $nom): string
    {
        $recheche = $this->rechercheModel()->getCommune($nom);
        return (new RechercheView($recheche))->genererPage();
    }
}
