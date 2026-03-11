<?php

require_once __DIR__ . '/Video.php';
require_once __DIR__ . '/Film.php';
require_once __DIR__ . '/Serie.php';

class Catalogue
{
    /** @var Video[] */
    private array $videos = [];

    // -------------------------------------------------------------------------
    // Gestion des vidéos
    // -------------------------------------------------------------------------
    public function ajouterVideo(Video $video): void
    {
        foreach ($this->videos as $v) {
            if ($v->getId() === $video->getId()) {
                throw new \InvalidArgumentException(
                    "Une vidéo avec l'ID \"{$video->getId()}\" existe déjà dans le catalogue."
                );
            }
        }
        $this->videos[] = $video;
    }

    public function supprimerVideo(string $id): bool
    {
        foreach ($this->videos as $index => $v) {
            if ($v->getId() === $id) {
                array_splice($this->videos, $index, 1);
                return true;
            }
        }
        return false;
    }

    public function rechercherParId(string $id): ?Video
    {
        foreach ($this->videos as $v) {
            if ($v->getId() === $id) {
                return $v;
            }
        }
        return null;
    }

    public function rechercherParTitre(string $titre): array
    {
        return array_values(array_filter(
            $this->videos,
            fn(Video $v) => stripos($v->getTitre(), $titre) !== false
        ));
    }

    public function filtrerParGenre(string $genre): array
    {
        return array_values(array_filter(
            $this->videos,
            fn(Video $v) => $v->getGenre() === $genre
        ));
    }

    public function filtrerParType(string $type): array
    {
        return array_values(array_filter(
            $this->videos,
            fn(Video $v) => $v->getType() === $type
        ));
    }

    public function trierParNotation(bool $desc = true): array
    {
        $videos = $this->videos;
        usort($videos, function (Video $a, Video $b) use ($desc) {
            return $desc
                ? $b->getNotation() <=> $a->getNotation()
                : $a->getNotation() <=> $b->getNotation();
        });
        return $videos;
    }

    public function trierParAnnee(bool $desc = true): array
    {
        $videos = $this->videos;
        usort($videos, function (Video $a, Video $b) use ($desc) {
            return $desc
                ? $b->getAnneePublication() <=> $a->getAnneePublication()
                : $a->getAnneePublication() <=> $b->getAnneePublication();
        });
        return $videos;
    }

    public function afficherCatalogue(): string
    {
        if (empty($this->videos)) {
            return "Le catalogue est vide.";
        }

        $lignes = ["=== Catalogue (" . count($this->videos) . " vidéo(s)) ==="];
        foreach ($this->videos as $v) {
            $lignes[] = $v->afficherDetails();
            $lignes[] = str_repeat('-', 60);
        }
        return implode("\n", $lignes);
    }

    // -------------------------------------------------------------------------
    // Getters
    // -------------------------------------------------------------------------
    /** @return Video[] */
    public function getVideos(): array { return $this->videos; }

    public function getNombreVideos(): int { return count($this->videos); }
}