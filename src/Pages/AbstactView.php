<?php

declare(strict_types=1);

abstract class AbstactView
{
    protected string $titre;

    abstract public function afficher(): string;

    public function genererPage(): string
    {
        // TODO implement here
        return '';
    }

    public function __construct(string $titre)
    {
        // TODO implement here
    }
}
