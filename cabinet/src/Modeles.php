<?php
declare(strict_types=1);
class Patient {
    public function __construct(public readonly int $id, private string $nom, private string $prenom) {}
    public function nomComplet(): string { return "$this->nom $this->prenom"; }
}
class Praticien {
    public function __construct(public readonly int $id, private string $nom, private ?string $specialite) {}
    public function libelle(): string { return $this->nom . ($this->specialite ? " ($this->specialite)" : ''); }
}
class ChevauchementException extends RuntimeException {}
