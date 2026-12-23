<?php

declare(strict_types=1);
namespace EauPotable\Donnees;
class resultatModel
{
    private int $codeParametre;

    private string $libelleParametre;

    private string $codeParametreCas;

    private float $resultatNumerique;

    private string $resultatAlphanumerique;

    private string $libelleUnite;

    private string $limiteQualiteParametre;

    private string $referenceQualiteParametre;

    private string $datePrelevement;

    private string $conclusionConformitePrelevement;

    private reseauxModel $reseaux;

    public function __construct()
    {
    }

    public function getCodeParam(): int
    {
        // TODO implement here
        return 0;
    }

    public function getLibelleParam(): string
    {
        // TODO implement here
        return '';
    }

    public function getCodeParamCas(): string
    {
        // TODO implement here
        return '';
    }

    public function getResNum(): string
    {
        // TODO implement here
        return '';
    }

    public function getResAlphaNum(): string
    {
        // TODO implement here
        return '';
    }

    public function getLibelleUnite(): string
    {
        // TODO implement here
        return '';
    }

    public function getRefQualiteParam(): string
    {
        // TODO implement here
        return '';
    }

    public function getDatePrelev(): string
    {
        // TODO implement here
        throw new \LogicException('Not implemented');
    }

    public function getConclusion(): string
    {
        // TODO implement here
        return '';
    }

    public function getReseaux(): reseauxModel
    {
        // TODO implement here
        throw new \LogicException('Not implemented');
    }

    public function getLimiteQualiteParam(): string
    {
        // TODO implement here
        return '';
    }
}
