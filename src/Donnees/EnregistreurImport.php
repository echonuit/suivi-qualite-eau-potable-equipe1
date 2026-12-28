<?php

declare(strict_types=1);

namespace EauPotable\Donnees;

use PDO;

final class EnregistreurImport
{
    public function __construct(private readonly PDO $pdo) {}

    /**
 * @param array<string, mixed> $donnee
 */
    public function enregistrerParametre(array $donnee): void
    {
        $requete = $this->pdo->prepare('INSERT INTO "PARAMETRE" (code_parametre, libelle_parametre, code_parametre_cas)
                                        VALUES (:code_parametre, :libelle_parametre, :code_parametre_cas)
                                        ON CONFLICT (code_parametre) DO NOTHING');
        $requete->execute($donnee);
    }

    /**
 * @param array<string, mixed> $donnee
 */
    public function enregistrerUnite(array $donnee): void
    {
        $requete = $this->pdo->prepare('INSERT INTO "UNITE" (id_unite, libelle_unite)
                                        VALUES (:id_unite, :libelle_unite)
                                        ON CONFLICT (id_unite) DO NOTHING');
        $requete->execute($donnee);
    }

    /**
 * @param array<string, mixed> $donnee
 */
    public function enregistrerPrelevement(array $donnee): void
    {
        $requete = $this->pdo->prepare('INSERT INTO "PRELEVEMENT" (id_prelevement, date_prelevement, conclusion_conformite)
                                        VALUES (:id_prelevement, :date_prelevement, :conclusion_conformite)
                                        ON CONFLICT (id_prelevement) DO NOTHING');
        $requete->execute($donnee);
    }

    /**
 * @param array<string, mixed> $donnee
 */
    public function enregistrerReseau(array $donnee): void
    {
        $requete = $this->pdo->prepare('INSERT INTO "RESEAU" (code_reseau, nom_reseau)
                                        VALUES (:code_reseau, :nom_reseau)
                                        ON CONFLICT (code_reseau) DO NOTHING');
        $requete->execute($donnee);
    }

    /**
 * @param array<string, mixed> $donnee
 */
    public function enregistrerLienReseau(array $donnee): void
    {
        $requete = $this->pdo->prepare('INSERT INTO "CONCERNER_RESEAU" (id_prelevement, code_reseau)
                                        VALUES (:id_prelevement, :code_reseau)
                                        ON CONFLICT (id_prelevement,code_reseau) DO NOTHING');
        $requete->execute($donnee);
    }

    /**
 * @param array<string, mixed> $donnee
 */
    public function enregistrerResultat(array $donnee): void
    {
        $requete = $this->pdo->prepare('INSERT INTO "RESULTAT" (resultat_numerique, resultat_alphanumerique, limite_qualite, reference_qualite, id_prelevement, code_parametre, id_unite, code_lieu_analyse)
                                        VALUES (:resultat_numerique, :resultat_alphanumerique, :limite_qualite, :reference_qualite, :id_prelevement, :code_parametre, :id_unite, :code_lieu_analyse)
                                        ON CONFLICT (id_prelevement, code_parametre, code_lieu_analyse) DO NOTHING');
        $requete->execute($donnee);
    }
}
