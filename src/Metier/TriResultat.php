<?php

declare(strict_types=1);

namespace EauPotable\Metier;

final class TriResultat
{
    /**
         * @param array<string, mixed> $res
         * @return array<string, mixed>
         */
    public function extraireParametre(array $res): array
    {
        return [
            'code_parametre' => $res['code_parametre'],
            'libelle_parametre' => $res['libelle_parametre'],
            'code_parametre_cas' => $res['code_parametre_cas'],
        ];
    }
}
