<?php

declare(strict_types=1);

namespace EauPotable\Metier;

use EauPotable\Donnees\reseauxModel;

class reseauxController
{
    public function __construct()
    {
    }

    public function reseauxModel(): ReseauxModel
    {
        // TODO implement here
        throw new \LogicException('Not implemented');
    }

    public function index(string $codeInsee): void
    {
        // TODO implement here
    }

    public function afficherReseaux(string $codeInsee): void
    {
        // TODO implement here
    }
}
