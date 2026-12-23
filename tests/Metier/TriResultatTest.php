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
}
