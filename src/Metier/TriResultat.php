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

    /**
         * @param array<string, mixed> $res
         * @return array<string, mixed>
         */
    public function extraireUnite(array $res): array
    {
        return [
            'id_unite' => $res['code_unite'],
            'libelle_unite' => $res['libelle_unite']
        ];
    }

    /**
         * @param array<string, mixed> $res
         * @return array<string, mixed>
         */
    public function extrairePrelevement(array $res): array
    {
        return [
            'id_prelevement' => $res['code_prelevement'],
            'date_prelevement' => $res['date_prelevement'],
            'conclusion_conformite' => $res['conclusion_conformite_prelevement']
        ];
    }
}
