<?php

require_once __DIR__ . '/Video.php';
require_once __DIR__ . '/Playlist.php';

class Utilisateur
{
    private string    $id;
    private string    $nom;
    private string    $email;
    private \DateTime $dateInscription;
    private bool      $abonnementActif;

    /** @var Video[] */
    private array $historique = [];

    /** @var Playlist[] */
    private array $playlists = [];

    // -------------------------------------------------------------------------
    // Constructeur
    // -------------------------------------------------------------------------
    public function __construct(
        string $id,
        string $nom,
        string $email,
        bool   $abonnementActif = false
    ) {
        $this->setId($id);
        $this->setNom($nom);
        $this->setEmail($email);
        $this->abonnementActif = $abonnementActif;
        $this->dateInscription = new \DateTime();
    }

    // -------------------------------------------------------------------------
    // Historique
    // -------------------------------------------------------------------------
    public function ajouterHistorique(Video $video): void
    {
        foreach ($this->historique as $v) {
            if ($v->getId() === $video->getId()) {
                return; // doublon ignoré
            }
        }
        $this->historique[] = $video;
    }

    public function afficherHistorique(int $limit = 10): string
    {
        if (empty($this->historique)) {
            return "Aucune vidéo dans l'historique.";
        }

        $recent = array_slice(array_reverse($this->historique), 0, $limit);
        $lignes = ["Historique de {$this->nom} (dernières {$limit} vidéos) :"];

        foreach ($recent as $i => $v) {
            $lignes[] = sprintf(
                "  %d. [%s] %s (%d)",
                $i + 1,
                $v->getType(),
                $v->getTitre(),
                $v->getAnneePublication()
            );
        }

        return implode("\n", $lignes);
    }

    // -------------------------------------------------------------------------
    // Playlists
    // -------------------------------------------------------------------------
    public function creerPlaylist(string $nom): Playlist
    {
        $id       = uniqid('pl_');
        $playlist = new Playlist($id, $nom, '', $this->id);
        $this->playlists[] = $playlist;
        return $playlist;
    }

    // -------------------------------------------------------------------------
    // Profil
    // -------------------------------------------------------------------------
    public function afficherProfil(): string
    {
        $abonnement = $this->abonnementActif ? 'Actif' : 'Inactif';
        return sprintf(
            "Profil utilisateur\n" .
            "-----------------------\n" .
            "ID           : %s\n" .
            "Nom          : %s\n" .
            "Email        : %s\n" .
            "Inscription  : %s\n" .
            "Abonnement   : %s\n" .
            "Historique   : %d vidéo(s)\n" .
            "Playlists    : %d",
            $this->id,
            $this->nom,
            $this->email,
            $this->dateInscription->format('d/m/Y'),
            $abonnement,
            count($this->historique),
            count($this->playlists)
        );
    }

    // -------------------------------------------------------------------------
    // Getters
    // -------------------------------------------------------------------------
    public function getId(): string              { return $this->id; }
    public function getNom(): string             { return $this->nom; }
    public function getEmail(): string           { return $this->email; }
    public function getDateInscription(): \DateTime { return $this->dateInscription; }
    public function isAbonnementActif(): bool    { return $this->abonnementActif; }

    /** @return Video[] */
    public function getHistorique(): array       { return $this->historique; }

    /** @return Playlist[] */
    public function getPlaylists(): array        { return $this->playlists; }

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

    public function setNom(string $nom): void
    {
        if (empty(trim($nom))) {
            throw new \InvalidArgumentException("Le nom ne peut pas être vide.");
        }
        $this->nom = $nom;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Adresse email invalide : {$email}.");
        }
        $this->email = $email;
    }

    public function setAbonnementActif(bool $actif): void
    {
        $this->abonnementActif = $actif;
    }
}