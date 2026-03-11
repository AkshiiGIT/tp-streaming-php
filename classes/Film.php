<?php
class Film extends Video {
    private $budget;
    private $boxOffice;

    public function __construct(string $titre, int $duree, float $notation, float $budget, float $boxOffice) {
        parent::__construct($titre, $duree, $notation);
        $this->budget = $budget;
        $this->boxOffice = $boxOffice;
    }

    public function getType(): string { return "Film"; }

    public function afficherDetails(): string {
        return "🎬 Film : " . $this->titre . " (" . $this->formaterDuree() . ") - Rentabilité : " . $this->calculerRentabilite() . "%";
    }

    public function calculerRentabilite(): float {
        if ($this->budget <= 0) return 0;
        return round((($this->boxOffice - $this->budget) / $this->budget) * 100, 2);
    }
}
