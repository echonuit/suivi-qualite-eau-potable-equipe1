<?php

declare(strict_types=1);

namespace EauPotable\Donnees;

class rechercheModel
{
    private string $nomCommune;

    private string $codeInsee;

    public function __construct() {}

    /** @return list<array{nom: string, code: string, departement: string}> */
    public function getCommune(string $nomCommune): array
    {
    $client = new ClientGeo();
    $resultats = $client->rechercherCommune($nomCommune);
    $communes = [];
    foreach ($resultats as $resultat) {
        $nom = $resultat['nom'];
        $code = $resultat['code'];
        $departement = $resultat['departement']['nom'] ?? '';
        if (is_string($nom) && is_string($code)&& is_string($departement)) {
            $communes[] = ['nom' => $nom, 'code' => $code, 'departement' => $departement];
        }
    }
    return $communes;
    }
    

    public function getDepartement(string $codePostal): array
    {
    return [];
    }
}
