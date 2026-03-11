<?php

require_once __DIR__ . '/Video.php';

class Playlist
{
    private string    $id;
    private string    $nom;
    private string    $description;
    private string    $createurId;
    private \DateTime $dateCreation;

    /** @var Video[] */
    private array $videos = [];

    // -------------------------------------------------------------------------
    // Constructeur
    // -------------------------------------------------------------------------
    public function __construct(
        string $id,
        string $nom,
        string $description,
        string $createurId
    ) {
        $this->setId($id);
        $this->setNom($nom);
        $this->setDescription($description);
        $this->setCreateurId($createurId);
        $this->dateCreation = new \DateTime();
    }

    // -------------------------------------------------------------------------
    // Gestion des vidéos
    // -------------------------------------------------------------------------
    public function ajouterVideo(Video $video): void
    {
        foreach ($this->videos as $v) {
            if ($v->getId() === $video->getId()) {
                throw new \InvalidArgumentException(
                    "La vidéo \"{$video->getTitre()}\" est déjà dans la playlist."
                );
            }
        }
        $this->videos[] = $video;
    }

    public function supprimerVideo(string $videoId): bool
    {
        foreach ($this->videos as $index => $v) {
            if ($v->getId() === $videoId) {
                array_splice($this->videos, $index, 1);
                return true;
            }
        }
        return false;
    }

    public function getNombreVideos(): int
    {
        return count($this->videos);
    }

    public function getDureeTotale(): int
    {
        return array_sum(array_map(fn(Video $v) => $v->getDuree(), $this->videos));
    }

    public function afficherDetails(): string
    {
        $dureeTotale  = $this->getDureeTotale();
        $heures       = intdiv($dureeTotale, 60);
        $minutes      = $dureeTotale % 60;
        $dureeFormatee = $minutes > 0 ? "{$heures}h{$minutes}" : "{$heures}h";

        $lignes = [
            "Playlist: {$this->nom}",
            "Description: {$this->description}",
            "Créée le: {$this->dateCreation->format('d/m/Y')}",
            "Vidéos: {$this->getNombreVideos()} | Durée totale: {$dureeFormatee}",
        ];

        if (!empty($this->videos)) {
            $lignes[] = "---";
            foreach ($this->videos as $i => $v) {
                $lignes[] = sprintf(
                    "  %d. [%s] %s (%s)",
                    $i + 1,
                    $v->getType(),
                    $v->getTitre(),
                    $v->formaterDuree()
                );
            }
        }

        return implode("\n", $lignes);
    }

    // -------------------------------------------------------------------------
    // Getters
    // -------------------------------------------------------------------------
    public function getId(): string           { return $this->id; }
    public function getNom(): string          { return $this->nom; }
    public function getDescription(): string  { return $this->description; }
    public function getCreateurId(): string   { return $this->createurId; }
    public function getDateCreation(): \DateTime { return $this->dateCreation; }

    /** @return Video[] */
    public function getVideos(): array        { return $this->videos; }

    // -------------------------------------------------------------------------
    // Setters avec validation
    // -------------------------------------------------------------------------
    public function setId(string $id): void
    {
        if (empty(trim($id))) {
            throw new \InvalidArgumentException("L'identifiant de la playlist ne peut pas être vide.");
        }
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        if (empty(trim($nom))) {
            throw new \InvalidArgumentException("Le nom de la playlist ne peut pas être vide.");
        }
        $this->nom = $nom;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setCreateurId(string $createurId): void
    {
        if (empty(trim($createurId))) {
            throw new \InvalidArgumentException("L'identifiant du créateur ne peut pas être vide.");
        }
        $this->createurId = $createurId;
    }
}