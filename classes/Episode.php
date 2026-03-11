<?php

class Episode
{
    private int      $numero;
    private string   $titre;
    private string   $description;
    private int      $duree;
    private \DateTime $dateDiffusion;

    // -------------------------------------------------------------------------
    // Constructeur
    // -------------------------------------------------------------------------
    public function __construct(
        int    $numero,
        string $titre,
        string $description,
        int    $duree,
        ?\DateTime $dateDiffusion = null
    ) {
        $this->setNumero($numero);
        $this->setTitre($titre);
        $this->setDescription($description);
        $this->setDuree($duree);
        $this->dateDiffusion = $dateDiffusion ?? new \DateTime();
    }

    // -------------------------------------------------------------------------
    // Méthode d'affichage
    // -------------------------------------------------------------------------
    public function afficherDetails(): string
    {
        return sprintf(
            "Épisode %d: %s (%s)",
            $this->numero,
            $this->titre,
            $this->formaterDuree()
        );
    }

    public function formaterDuree(): string
    {
        if ($this->duree >= 60) {
            $heures  = intdiv($this->duree, 60);
            $minutes = $this->duree % 60;
            return $minutes > 0 ? "{$heures}h{$minutes}" : "{$heures}h";
        }
        return "{$this->duree}min";
    }

    // -------------------------------------------------------------------------
    // Getters
    // -------------------------------------------------------------------------
    public function getNumero(): int            { return $this->numero; }
    public function getTitre(): string          { return $this->titre; }
    public function getDescription(): string    { return $this->description; }
    public function getDuree(): int             { return $this->duree; }
    public function getDateDiffusion(): \DateTime { return $this->dateDiffusion; }

    // -------------------------------------------------------------------------
    // Setters avec validation
    // -------------------------------------------------------------------------
    public function setNumero(int $numero): void
    {
        if ($numero <= 0) {
            throw new \InvalidArgumentException("Le numéro d'épisode doit être positif.");
        }
        $this->numero = $numero;
    }

    public function setTitre(string $titre): void
    {
        if (empty(trim($titre))) {
            throw new \InvalidArgumentException("Le titre de l'épisode ne peut pas être vide.");
        }
        $this->titre = $titre;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setDuree(int $duree): void
    {
        if ($duree <= 0) {
            throw new \InvalidArgumentException("La durée doit être un entier positif.");
        }
        $this->duree = $duree;
    }

    public function setDateDiffusion(\DateTime $date): void
    {
        $this->dateDiffusion = $date;
    }
}