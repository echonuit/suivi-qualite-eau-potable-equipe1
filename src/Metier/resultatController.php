<?php

declare(strict_types=1);

namespace EauPotable\Metier;

use EauPotable\Donnees\reseauxModel;
use EauPotable\Donnees\resultatModel;

class resultatController
{

    public function __construct()
    {
    }

    private function resultatModel(): resultatModel
    {
        // TODO implement here
        throw new \LogicException('Not implemented');
    }

    private function reseauxModel(): reseauxModel
    {
        // TODO implement here
        throw new \LogicException('Not implemented');
    }

    public function index(): void
    {
        // TODO implement here
    }

    public function afficherResultats(string $codeReseau, array $parametres, string $periode): void
    {
        // TODO implement here
    }

    public function exporterCsv(string $codeReseau, array $parametres): void
    {
        // TODO implement here
    }
}
