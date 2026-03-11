<?php

require_once __DIR__ . '/autoload.php';

echo "========================================\n";
echo "  SYSTÈME DE STREAMING - Démonstration  \n";
echo "========================================\n\n";

// ─── 1. Création de films ────────────────────────────────────────────────────
echo "--- Films ---\n";

$film1 = new Film(
    'f001', 'Inception', 'Un voleur pénètre les rêves pour implanter une idée.',
    148, 2010, 'Christopher Nolan', 'Science-Fiction', 4.8,
    'https://example.com/inception.jpg', 160_000_000, 836_800_000, 'Anglais'
);

$film2 = new Film(
    'f002', 'Intouchables', 'Un milliardaire handicapé et son aide-soignant.',
    112, 2011, 'Olivier Nakache', 'Comédie', 4.7,
    'https://example.com/intouchables.jpg', 9_500_000, 426_000_000, 'Français'
);

echo $film1->afficherDetails() . "\n\n";
echo $film2->afficherDetails() . "\n\n";

// ─── 2. Création d'une série avec épisodes ───────────────────────────────────
echo "--- Série ---\n";

$serie = new Serie(
    's001', 'Breaking Bad', 'Un professeur de chimie devient baron de la drogue.',
    47, 2008, 'Vince Gilligan', 'Thriller', 4.9,
    'https://example.com/bb.jpg', 5, 'Terminée'
);

$ep1 = new Episode(1, 'Pilot', 'Walter découvre sa maladie.', 58, new DateTime('2008-01-20'));
$ep2 = new Episode(2, "Cat's in the Bag", 'Les conséquences du premier cook.', 48, new DateTime('2008-01-27'));
$ep3 = new Episode(3, "...And the Bag's in the River", 'Walter face à un choix difficile.', 48, new DateTime('2008-02-10'));

$serie->ajouterEpisode($ep1);
$serie->ajouterEpisode($ep2);
$serie->ajouterEpisode($ep3);

echo $serie->afficherDetails() . "\n\n";
echo "Épisodes :\n" . $serie->listerEpisodes() . "\n\n";

// Suppression d'un épisode
$serie->supprimerEpisode(2);
echo "Après suppression épisode 2 : " . $serie->getNombreEpisodes() . " épisode(s)\n\n";

// ─── 3. Catalogue ────────────────────────────────────────────────────────────
echo "--- Catalogue ---\n";

$catalogue = new Catalogue();
$catalogue->ajouterVideo($film1);
$catalogue->ajouterVideo($film2);
$catalogue->ajouterVideo($serie);

echo "Nombre de vidéos : " . $catalogue->getNombreVideos() . "\n";

$resultats = $catalogue->rechercherParTitre('in');
echo "Recherche 'in' : " . count($resultats) . " résultat(s)\n";
foreach ($resultats as $v) {
    echo "  - [{$v->getType()}] {$v->getTitre()}\n";
}

echo "\nTop par notation :\n";
foreach ($catalogue->trierParNotation() as $v) {
    echo "  {$v->getNotation()}/5 - {$v->getTitre()}\n";
}
echo "\n";

// ─── 4. Utilisateur, historique et playlist ──────────────────────────────────
echo "--- Utilisateur ---\n";

$user = new Utilisateur('u001', 'Alice Martin', 'alice@example.com', true);

$user->ajouterHistorique($film1);
$user->ajouterHistorique($serie);
$user->ajouterHistorique($film1); // doublon → ignoré

echo $user->afficherProfil() . "\n\n";
echo $user->afficherHistorique(5) . "\n\n";

// Playlist
$playlist = $user->creerPlaylist('Mes favoris');
$playlist->setDescription('Les meilleures vidéos selon Alice');
$playlist->ajouterVideo($film1);
$playlist->ajouterVideo($serie);

echo $playlist->afficherDetails() . "\n\n";

// ─── 5. Validation des exceptions ────────────────────────────────────────────
echo "--- Test des validations ---\n";

$tests = [
    'Notation invalide'  => fn() => new Film('f003', 'Test', '', 90, 2020, 'Dir', 'Action', 6.0, '', 0, 0, 'Fr'),
    'Genre invalide'     => fn() => new Film('f004', 'Test', '', 90, 2020, 'Dir', 'Inconnu', 4.0, '', 0, 0, 'Fr'),
    'Email invalide'     => fn() => new Utilisateur('u002', 'Bob', 'not-an-email'),
    'Durée négative'     => fn() => new Episode(1, 'Test', '', -10),
    'Statut série invalide' => fn() => (function () {
        $s = new Serie('s002', 'Test', '', 45, 2020, 'Dir', 'Action', 4.0, '', 2, 'Terminée');
        $s->setStatut('Pause');
    })(),
];

foreach ($tests as $label => $test) {
    try {
        $test();
        echo "  [ERREUR] {$label} : exception attendue non levée\n";
    } catch (\InvalidArgumentException $e) {
        echo "  [OK] {$label} : {$e->getMessage()}\n";
    }
}

echo "\nFin de la démonstration.\n";