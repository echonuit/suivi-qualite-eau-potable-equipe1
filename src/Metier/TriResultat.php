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
            'libelle_unite' => $res['libelle_unite'],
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
            'conclusion_conformite' => $res['conclusion_conformite_prelevement'],
        ];
    }

    /**
         * @param array<string, mixed> $donnee
         * @return list<array<string, mixed>>
         */
    public function extraireReseaux(array $donnee): array
    {
        $resultat = [];
        foreach ($donnee['reseaux'] as $don) {
            $resultat[] = [
                'code_reseau' => $don['code'],
                'nom_reseau' => $don['nom'],
            ];
        }
        return $resultat;
    }

    /**
         * @param array<string, mixed> $donnee
         * @return array<string, mixed>
         */
    public function extraireResultat(array $donnee): array
    {
        return [
            'resultat_numerique' => $donnee['resultat_numerique'],
            'resultat_alphanumerique' => $donnee['resultat_alphanumerique'],
            'limite_qualite' => $donnee['limite_qualite_parametre'],
            'reference_qualite' => $donnee['reference_qualite_parametre'],
            'id_prelevement' => $donnee['code_prelevement'],
            'code_parametre' => $donnee['code_parametre'],
            'id_unite' => $donnee['code_unite'],
            'code_lieu_analyse' => $donnee['code_lieu_analyse'],
        ];
    }
}
