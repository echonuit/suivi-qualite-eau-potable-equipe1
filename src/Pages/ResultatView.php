<?php

declare(strict_types=1);

class ResultatView extends AbstractView
{
    private array $resultat;

    private int $pageCourante = 1;

    public function afficher(): string
    {
        // TODO implement here
        return '';
    }

    public function __construct(array $resultat, int $page = 1)
    {
        // TODO implement here
    }
}
