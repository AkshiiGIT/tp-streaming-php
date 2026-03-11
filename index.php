<?php
require_once 'autoload.php';

echo "<h1>Test du système de Streaming </h1>";

try {
    // 1. Création du contenu
    $film = new Film("Inception", 148, 4.8, 160000000, 836800000);
    
    $serie = new Serie("Breaking Bad", 4.9, "Terminée");
    $serie->ajouterEpisode(new Episode(1, "Chute libre", 58));
    $serie->ajouterEpisode(new Episode(2, "Le choix", 48));

    // 2. Création d'un utilisateur
    $user = new Utilisateur("Alice", "alice@email.com");
    echo "<h3>Profil Utilisateur</h3>";
    echo $user->afficherProfil() . "<br><br>";

    // 3. Gestion de l'historique
    echo "<h3>Historique de visionnage</h3>";
    $user->ajouterHistorique($film);
    $user->ajouterHistorique($serie);
    $user->ajouterHistorique($film); // Test anti-doublon (Inception ne doit pas apparaître 2 fois)
    echo $user->afficherHistorique();

    // 4. Gestion de la Playlist
    echo "<h3>Test de la Playlist</h3>";
    $maPlaylist = $user->creerPlaylist("Soirée Netflix", "Ma sélection pour le weekend");
    $maPlaylist->ajouterVideo($film);
    $maPlaylist->ajouterVideo($serie);
    
    echo $maPlaylist->afficherDetails() . "<br>";
    
} catch (Exception $e) {
    echo "<span style='color:red;'>Erreur : " . $e->getMessage() . "</span>";
}