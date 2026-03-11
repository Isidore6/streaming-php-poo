<?php

require_once __DIR__ . '/Video.php';

class Film extends Video
{
    private float  $budget;
    private float  $boxOffice;
    private string $langueOriginale;

    // -------------------------------------------------------------------------
    // Constructeur
    // -------------------------------------------------------------------------
    public function __construct(
        string $id,
        string $titre,
        string $description,
        int    $duree,
        int    $anneePublication,
        string $realisateur,
        string $genre,
        float  $notation,
        string $urlAffiche,
        float  $budget,
        float  $boxOffice,
        string $langueOriginale
    ) {
        parent::__construct(
            $id, $titre, $description, $duree,
            $anneePublication, $realisateur, $genre, $notation, $urlAffiche
        );
        $this->setBudget($budget);
        $this->setBoxOffice($boxOffice);
        $this->setLangueOriginale($langueOriginale);
    }

    // -------------------------------------------------------------------------
    // Implémentation des méthodes abstraites
    // -------------------------------------------------------------------------
    public function getType(): string
    {
        return 'Film';
    }

    public function afficherDetails(): string
    {
        return sprintf(
            "[Film] %s (%d) | Genre: %s | Durée: %s | Réalisateur: %s\n" .
            "  Note: %.1f/5 | Budget: %.0f€ | Box-office: %.0f€ | Rentabilité: %.1f%%\n" .
            "  %s",
            $this->titre,
            $this->anneePublication,
            $this->genre,
            $this->formaterDuree(),
            $this->realisateur,
            $this->notation,
            $this->budget,
            $this->boxOffice,
            $this->calculerRentabilite(),
            $this->description
        );
    }

    // -------------------------------------------------------------------------
    // Méthode métier
    // -------------------------------------------------------------------------
    /**
     * Retourne le pourcentage de rentabilité par rapport au budget.
     * Retourne 0 si le budget est nul pour éviter une division par zéro.
     */
    public function calculerRentabilite(): float
    {
        if ($this->budget == 0) {
            return 0.0;
        }
        return round((($this->boxOffice - $this->budget) / $this->budget) * 100, 2);
    }

    // -------------------------------------------------------------------------
    // Getters
    // -------------------------------------------------------------------------
    public function getBudget(): float          { return $this->budget; }
    public function getBoxOffice(): float       { return $this->boxOffice; }
    public function getLangueOriginale(): string { return $this->langueOriginale; }

    // -------------------------------------------------------------------------
    // Setters avec validation
    // -------------------------------------------------------------------------
    public function setBudget(float $budget): void
    {
        if ($budget < 0) {
            throw new \InvalidArgumentException("Le budget ne peut pas être négatif.");
        }
        $this->budget = $budget;
    }

    public function setBoxOffice(float $boxOffice): void
    {
        if ($boxOffice < 0) {
            throw new \InvalidArgumentException("Le box-office ne peut pas être négatif.");
        }
        $this->boxOffice = $boxOffice;
    }

    public function setLangueOriginale(string $langue): void
    {
        if (empty(trim($langue))) {
            throw new \InvalidArgumentException("La langue originale ne peut pas être vide.");
        }
        $this->langueOriginale = $langue;
    }
}