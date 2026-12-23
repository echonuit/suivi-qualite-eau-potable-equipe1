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
}
