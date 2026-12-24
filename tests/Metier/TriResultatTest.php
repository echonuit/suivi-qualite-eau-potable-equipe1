<?php

declare(strict_types=1);

namespace EauPotable\Tests\Metier;

use EauPotable\Metier\TriResultat;
use PHPUnit\Framework\TestCase;

final class TriResultatTest extends TestCase
{
    public function testExtraireParametre(): void
    {
        $data = ['code_parametre' => '1340', 'libelle_parametre' => 'Nitrates (en NO3)', 'code_parametre_cas' => '14797-55-8', 'nom_commune' => 'Aix-en-Provence'];
        $attendu = ['code_parametre' => '1340', 'libelle_parametre' => 'Nitrates (en NO3)', 'code_parametre_cas' => '14797-55-8'];
        $reel = (new TriResultat())->extraireParametre($data);
        self::assertSame($attendu, $reel);
    }

    public function testExtraireUnite(): void
    {
        $data = ['code_unite' => '264', 'libelle_unite' => 'unité pH', 'code_commune' => '13001'];
        $attendu = ['id_unite' => '264', 'libelle_unite' => 'unité pH'];
        $reel = (new TriResultat())->extraireUnite($data);
        self::assertSame($attendu, $reel);
    }

    public function testExtrairePrelevement(): void
    {
        $data = ['code_prelevement' => '01300294607', 'date_prelevement' => '2026-10-22T10:48:00Z', 'conclusion_conformite_prelevement' => "L’eau d’alimentation est conforme aux exigences de qualité en vigueur pour l'ensemble des paramètres mesurés. Cependant, la teneur en chlore libre est en excès sur le réseau. Il est conseillé d’atteindre une teneur en chlore libre de 0,1 mg/l en tout point du réseau et de ne pas dépasser une teneur en chlore de 0,3 mg/l. Une analyse complémentaire a été programmée.",'code_commune' => '13001'];
        $attendu = ['id_prelevement' => '01300294607', 'date_prelevement' => '2026-10-22T10:48:00Z', 'conclusion_conformite' => "L’eau d’alimentation est conforme aux exigences de qualité en vigueur pour l'ensemble des paramètres mesurés. Cependant, la teneur en chlore libre est en excès sur le réseau. Il est conseillé d’atteindre une teneur en chlore libre de 0,1 mg/l en tout point du réseau et de ne pas dépasser une teneur en chlore de 0,3 mg/l. Une analyse complémentaire a été programmée."];
        $reel = (new TriResultat())->extrairePrelevement($data);
        self::assertSame($attendu, $reel);
    }

    public function testExtraireReseaux(): void
    {
        $reseau = [
            'code_commune' => '13001',
            'reseaux' => [
                ['code' => '013000618', 'nom' => 'AIX-COUTERON'],
                ['code' => '013000999', 'nom' => 'TEST'],
            ],
        ];
        $attendu = [
            ['code_reseau' => '013000618', 'nom_reseau' => 'AIX-COUTERON'],
            ['code_reseau' => '013000999', 'nom_reseau' => 'TEST'],
        ];
        $reel = (new TriResultat())->extraireReseaux($reseau);
        self::assertSame($attendu, $reel);
    }

    public function testExtraireResultat(): void
    {
        $data = ['resultat_numerique' => 8.0, 'resultat_alphanumerique' => '8,0', 'limite_qualite_parametre' => null, 'reference_qualite_parametre' => '>=6,5 et <=9 unité pH', 'code_prelevement' => '01300294607', 'code_parametre' => '1302', 'code_unite' => '264','code_lieu_analyse' => 'T', 'code_commune' => '13001'];
        $attendu = ['resultat_numerique' => 8.0, 'resultat_alphanumerique' => '8,0', 'limite_qualite' => null, 'reference_qualite' => '>=6,5 et <=9 unité pH', 'id_prelevement' => '01300294607', 'code_parametre' => '1302', 'id_unite' => '264', 'code_lieu_analyse' => 'T'];
        $reel = (new TriResultat())->extraireResultat($data);
        self::assertSame($attendu, $reel);
    }
}
