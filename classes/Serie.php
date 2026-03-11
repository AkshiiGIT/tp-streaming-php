<?php
class Serie extends Video {
    private $episodes = [];
    private $statut;

    public function __construct(string $titre, float $notation, string $statut) {
        parent::__construct($titre, 0, $notation); // Durée initiale à 0
        $this->statut = $statut;
    }

    public function ajouterEpisode(Episode $episode): void {
        $this->episodes[] = $episode;
        $this->duree = $this->getDureeTotale(); // Mise à jour de la durée totale
    }

    public function getDureeTotale(): int {
        $total = 0;
        foreach ($this->episodes as $ep) {
            $total += $ep->getDuree();
        }
        return $total;
    }

    public function getType(): string { return "Série"; }

    public function afficherDetails(): string {
        return "📺 Série : " . $this->titre . " - " . count($this->episodes) . " épisodes (" . $this->formaterDuree() . ") - Statut : " . $this->statut;
    }
}
