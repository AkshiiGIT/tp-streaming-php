<?php
class Playlist {
    private $id;
    private $nom;
    private $description;
    private $createurId;
    private $dateCreation;
    private $videos = []; // Tableau de vidéos [cite: 898]

    public function __construct(string $nom, string $description, string $createurId) {
        $this->id = uniqid();
        $this->nom = $nom;
        $this->description = $description;
        $this->createurId = $createurId;
        $this->dateCreation = new DateTime();
    }

    public function ajouterVideo(Video $video): void {
        foreach ($this->videos as $v) {
            if ($v->getId() === $video->getId()) {
                return; // Empêche les doublons [cite: 900]
            }
        }
        $this->videos[] = $video;
    }

    public function supprimerVideo(string $videoId): bool {
        foreach ($this->videos as $key => $video) {
            if ($video->getId() === $videoId) {
                unset($this->videos[$key]);
                $this->videos = array_values($this->videos);
                return true; // Retourne booléen [cite: 901]
            }
        }
        return false;
    }

    public function getNombreVideos(): int {
        return count($this->videos); // [cite: 902]
    }

    public function getDureeTotale(): int {
        $total = 0;
        foreach ($this->videos as $video) {
            $total += $video->getDuree();
        }
        return $total; // [cite: 903]
    }

    public function afficherDetails(): string {
        return "📁 Playlist : " . $this->nom . " - " . $this->getNombreVideos() . " vidéos (" . $this->getDureeTotale() . " min au total)"; // String formatée [cite: 904]
    }
}