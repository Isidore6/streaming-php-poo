<?php

abstract class Video
{
    // Constante publique des genres autorisés
    public const GENRES = [
        'Action', 'Comédie', 'Drame', 'Horreur', 'Science-Fiction',
        'Romance', 'Thriller', 'Animation', 'Documentaire', 'Fantaisie'
    ];

    // Propriétés protégées
    protected string $id;
    protected string $titre;
    protected string $description;
    protected int    $duree;
    protected int    $anneePublication;
    protected string $realisateur;
    protected string $genre;
    protected float  $notation;
    protected string $urlAffiche;
    protected \DateTime $dateAjout;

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
        string $urlAffiche
    ) {
        $this->setId($id);
        $this->setTitre($titre);
        $this->setDescription($description);
        $this->setDuree($duree);
        $this->setAnneePublication($anneePublication);
        $this->setRealisateur($realisateur);
        $this->setGenre($genre);
        $this->setNotation($notation);
        $this->setUrlAffiche($urlAffiche);
        $this->dateAjout = new \DateTime();
    }

    // -------------------------------------------------------------------------
    // Méthodes abstraites
    // -------------------------------------------------------------------------
    abstract public function afficherDetails(): string;
    abstract public function getType(): string;

    // -------------------------------------------------------------------------
    // Méthode concrète utilitaire
    // -------------------------------------------------------------------------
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
    public function getId(): string           { return $this->id; }
    public function getTitre(): string        { return $this->titre; }
    public function getDescription(): string  { return $this->description; }
    public function getDuree(): int           { return $this->duree; }
    public function getAnneePublication(): int { return $this->anneePublication; }
    public function getRealisateur(): string  { return $this->realisateur; }
    public function getGenre(): string        { return $this->genre; }
    public function getNotation(): float      { return $this->notation; }
    public function getUrlAffiche(): string   { return $this->urlAffiche; }
    public function getDateAjout(): \DateTime { return $this->dateAjout; }

    // -------------------------------------------------------------------------
    // Setters avec validation
    // -------------------------------------------------------------------------
    public function setId(string $id): void
    {
        if (empty(trim($id))) {
            throw new \InvalidArgumentException("L'identifiant ne peut pas être vide.");
        }
        $this->id = $id;
    }

    public function setTitre(string $titre): void
    {
        if (empty(trim($titre))) {
            throw new \InvalidArgumentException("Le titre ne peut pas être vide.");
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

    public function setAnneePublication(int $annee): void
    {
        $anneeActuelle = (int) date('Y');
        if ($annee < 1888 || $annee > $anneeActuelle) {
            throw new \InvalidArgumentException(
                "L'année de publication doit être comprise entre 1888 et {$anneeActuelle}."
            );
        }
        $this->anneePublication = $annee;
    }

    public function setRealisateur(string $realisateur): void
    {
        if (empty(trim($realisateur))) {
            throw new \InvalidArgumentException("Le réalisateur ne peut pas être vide.");
        }
        $this->realisateur = $realisateur;
    }

    public function setGenre(string $genre): void
    {
        if (!in_array($genre, self::GENRES, true)) {
            $genresListe = implode(', ', self::GENRES);
            throw new \InvalidArgumentException(
                "Genre invalide. Genres autorisés : {$genresListe}."
            );
        }
        $this->genre = $genre;
    }

    public function setNotation(float $notation): void
    {
        if ($notation < 0 || $notation > 5) {
            throw new \InvalidArgumentException("La notation doit être comprise entre 0 et 5.");
        }
        $this->notation = $notation;
    }

    public function setUrlAffiche(string $url): void
    {
        $this->urlAffiche = $url;
    }
}