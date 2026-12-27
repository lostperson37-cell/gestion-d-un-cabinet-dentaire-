<?php
declare(strict_types=1);
// Seule classe qui contient le SQL des patients
class PatientRepository
{
    public function __construct(private PDO $pdo) {}

    public function rechercher(string $nom): array {
        $st = $this->pdo->prepare('SELECT * FROM patients WHERE nom LIKE :q OR prenom LIKE :r ORDER BY nom, prenom');
        $st->execute(['q' => "%$nom%", 'r' => "%$nom%"]);
        return $st->fetchAll();
    }
    public function trouver(int $id): ?array {
        $st = $this->pdo->prepare('SELECT * FROM patients WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
    // Ajout si $id vaut 0, sinon modification
    public function enregistrer(array $p, int $id = 0): void {
        $sql = $id === 0
            ? 'INSERT INTO patients (nom, prenom, date_naissance, telephone, email) VALUES (:nom, :prenom, :date_naissance, :telephone, :email)'
            : 'UPDATE patients SET nom=:nom, prenom=:prenom, date_naissance=:date_naissance, telephone=:telephone, email=:email WHERE id=:id';
        $this->pdo->prepare($sql)->execute($id === 0 ? $p : $p + ['id' => $id]);
    }
    public function supprimer(int $id): void {
        $this->pdo->prepare('DELETE FROM patients WHERE id = ?')->execute([$id]);
    }
}
