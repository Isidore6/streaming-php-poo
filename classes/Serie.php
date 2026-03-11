<?php

require_once __DIR__ . '/Video.php';
require_once __DIR__ . '/Episode.php';

class Serie extends Video
{
    public const STATUTS = ['En cours', 'Terminée', 'Annulée'];

    private int    $nombreSaisons;
    private string $statut;

    /** @var Episode[] */
    private array $episodes = [];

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
        int    $nombreSaisons,
        string $statut
    ) {
        parent::__construct(
            $id, $titre, $description, $duree,
            $anneePublication, $realisateur, $genre, $notation, $urlAffiche
        );
        $this->setNombreSaisons($nombreSaisons);
        $this->setStatut($statut);
    }

    // -------------------------------------------------------------------------
    // Implémentation des méthodes abstraites
    // -------------------------------------------------------------------------
    public function getType(): string
    {
        return 'Série';
    }

    public function afficherDetails(): string
    {
        return sprintf(
            "[Série] %s (%d) | Genre: %s | Durée/épisode: %s | Statut: %s\n" .
            "  Saisons: %d | Épisodes: %d | Durée totale: %s | Note: %.1f/5\n" .
            "  Réalisateur: %s\n  %s",
            $this->titre,
            $this->anneePublication,
            $this->genre,
            $this->formaterDuree(),
            $this->statut,
            $this->nombreSaisons,
            $this->getNombreEpisodes(),
            $this->formaterMinutes($this->getDureeTotale()),
            $this->notation,
            $this->realisateur,
            $this->description
        );
    }

    // -------------------------------------------------------------------------
    // Gestion des épisodes
    // -------------------------------------------------------------------------
    public function ajouterEpisode(Episode $episode): void
    {
        foreach ($this->episodes as $ep) {
            if ($ep->getNumero() === $episode->getNumero()) {
                throw new \InvalidArgumentException(
                    "L'épisode n°{$episode->getNumero()} existe déjà dans la série."
                );
            }
        }
        $this->episodes[] = $episode;
    }

    public function supprimerEpisode(int $numero): bool
    {
        foreach ($this->episodes as $index => $ep) {
            if ($ep->getNumero() === $numero) {
                array_splice($this->episodes, $index, 1);
                return true;
            }
        }
        return false;
    }

    public function getNombreEpisodes(): int
    {
        return count($this->episodes);
    }

    public function getDureeTotale(): int
    {
        return array_sum(array_map(fn(Episode $ep) => $ep->getDuree(), $this->episodes));
    }

    public function listerEpisodes(): string
    {
        if (empty($this->episodes)) {
            return "Aucun épisode disponible.";
        }

        $sorted = $this->episodes;
        usort($sorted, fn(Episode $a, Episode $b) => $a->getNumero() <=> $b->getNumero());

        return implode("\n", array_map(fn(Episode $ep) => $ep->afficherDetails(), $sorted));
    }

    // -------------------------------------------------------------------------
    // Getters
    // -------------------------------------------------------------------------
    public function getNombreSaisons(): int { return $this->nombreSaisons; }
    public function getStatut(): string     { return $this->statut; }

    /** @return Episode[] */
    public function getEpisodes(): array    { return $this->episodes; }

    // -------------------------------------------------------------------------
    // Setters avec validation
    // -------------------------------------------------------------------------
    public function setNombreSaisons(int $nombre): void
    {
        if ($nombre <= 0) {
            throw new \InvalidArgumentException("Le nombre de saisons doit être positif.");
        }
        $this->nombreSaisons = $nombre;
    }

    public function setStatut(string $statut): void
    {
        if (!in_array($statut, self::STATUTS, true)) {
            $liste = implode(', ', self::STATUTS);
            throw new \InvalidArgumentException(
                "Statut invalide. Valeurs autorisées : {$liste}."
            );
        }
        $this->statut = $statut;
    }

    // -------------------------------------------------------------------------
    // Utilitaire privé
    // -------------------------------------------------------------------------
    private function formaterMinutes(int $minutes): string
    {
        if ($minutes >= 60) {
            $h = intdiv($minutes, 60);
            $m = $minutes % 60;
            return $m > 0 ? "{$h}h{$m}" : "{$h}h";
        }
        return "{$minutes}min";
    }
}