<?php

declare(strict_types=1);
namespace EauPotable\Donnees;
class reseauxModel
{
    private string $idReseaux;

    private string $nomReseau;

    private string $codeInsee;

    public function __construct()
    {
    }

    public function getInfosReseaux(string $idReseau): array
    {
        // TODO implement here
        return [];
    }

    public function getReseaux(string $codeInsee): array
    {
        // TODO implement here
        return [];
    }
}
