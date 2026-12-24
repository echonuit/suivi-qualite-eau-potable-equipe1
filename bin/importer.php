<?php

declare(strict_types=1);

use EauPotable\Donnees\ClientHubeau;
use EauPotable\Donnees\Connexion;
use EauPotable\Donnees\EnregistreurImport;
use EauPotable\Metier\TriResultat;

require __DIR__ . '/../vendor/autoload.php';

$client = new ClientHubeau();
$donnees = $client->parcourir('https://hubeau.eaufrance.fr/api/v1/qualite_eau_potable/resultats_dis?code_reseau=013000618&code_parametre=1340&size=100');
echo count($donnees) . " données reçues\n";
$pdo = Connexion::ouvrir();
$enregistreur = new EnregistreurImport($pdo);
$tri = new TriResultat();

foreach ($donnees as $donnee) {
    $enregistreur->enregistrerParametre($tri->extraireParametre($donnee));
    $enregistreur->enregistrerUnite($tri->extraireUnite($donnee));
    $enregistreur->enregistrerPrelevement($tri->extrairePrelevement($donnee));
    $enregistreur->enregistrerResultat($tri->extraireResultat($donnee));
    foreach ($tri->extraireReseaux($donnee) as $reseau) {
        $enregistreur->enregistrerReseau($reseau);
        $enregistreur->enregistrerLienReseau(['id_prelevement' => $donnee['code_prelevement'], 'code_reseau' => $reseau['code_reseau']]);
    }
}

echo 'Import terminé';
