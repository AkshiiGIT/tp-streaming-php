<?php
class Episode {
    private $numero;
    private $titre;
    private $duree;

    public function __construct(int $numero, string $titre, int $duree) {
        $this->numero = $numero;
        $this->titre = $titre;
        $this->duree = $duree;
    }

    public function getDuree(): int { return $this->duree; }
    
    public function formaterDuree(): string { return $this->duree . "min"; }
    
    public function afficherDetails(): string {
        return "Épisode " . $this->numero . " : " . $this->titre . " (" . $this->formaterDuree() . ")";
    }
}
