<?php
abstract class Video {
    protected $id;
    protected $titre;
    protected $duree;
    protected $notation;
    
    public const GENRES = ['Action', 'Comédie', 'Drame', 'Science-Fiction'];

    public function __construct(string $titre, int $duree, float $notation) {
        $this->id = uniqid();
        $this->titre = $titre;
        $this->duree = $duree;
        $this->setNotation($notation);
    }

    abstract public function afficherDetails(): string;
    abstract public function getType(): string;

    public function formaterDuree(): string {
        $heures = floor($this->duree / 60);
        $minutes = $this->duree % 60;
        return $heures > 0 ? sprintf("%dh%02d", $heures, $minutes) : $minutes . "min";
    }

    public function setNotation(float $notation): void {
        if ($notation < 0 || $notation > 5) {
            throw new Exception("La notation doit être entre 0 et 5.");
        }
        $this->notation = $notation;
    }

    public function getTitre(): string { return $this->titre; }
    public function getDuree(): int { return $this->duree; }
    public function getId(): string { return $this->id; }
}
