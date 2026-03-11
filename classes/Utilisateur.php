<?php
class Utilisateur {
    private $id;
    private $nom;
    private $email;
    private $dateInscription;
    private $abonnementActif;
    private $historique = []; 
    private $playlists = [];  

    public function __construct(string $nom, string $email, bool $abonnementActif = true) {
        $this->id = uniqid();
        $this->nom = $nom;
        $this->email = $email;
        $this->dateInscription = new DateTime();
        $this->abonnementActif = $abonnementActif;
    }

    public function ajouterHistorique(Video $video): void {
        foreach ($this->historique as $v) {
            if ($v->getId() === $video->getId()) {
                return; // Empêche les doublons [cite: 891]
            }
        }
        array_unshift($this->historique, $video);
    }

    public function creerPlaylist(string $nom, string $description = ""): Playlist {
        $playlist = new Playlist($nom, $description, $this->id);
        $this->playlists[] = $playlist;
        return $playlist; // Retourne un objet Playlist [cite: 892]
    }

    public function afficherProfil(): string {
        $statut = $this->abonnementActif ? "✅ Actif" : "❌ Inactif";
        return "👤 Profil de " . $this->nom . " (" . $this->email . ")<br>Abonnement : " . $statut . "<br>Playlists : " . count($this->playlists); // Infos formatées [cite: 893]
    }

    public function afficherHistorique(int $limit = 10): string {
        if (empty($this->historique)) return "Historique vide.";
        
        $html = "<ul>";
        $count = 0;
        foreach ($this->historique as $video) {
            if ($count >= $limit) break;
            $html .= "<li>" . $video->getTitre() . " (" . $video->getType() . ")</li>"; // Liste les dernières vidéos [cite: 894]
            $count++;
        }
        $html .= "</ul>";
        return $html;
    }
}