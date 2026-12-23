<?php

declare(strict_types=1);

class rechercheModel
{
    private string $nomCommune;

    private string $codeInsee;

    public function __construct()
    {
    }

    public function getCommune(string $nomCommune): array
    {
        // TODO implement here
        return [];
    }

    public function getDepartement(string $codePostal): array
    {
        // TODO implement here
        return [];
    }
}
