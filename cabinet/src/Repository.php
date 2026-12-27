<?php
declare(strict_types=1);
// CRUD commun aux praticiens et aux soins. Table et colonnes viennent du code, jamais de l'utilisateur.
class Repository {
    public function __construct(private PDO $pdo, private string $table, private array $colonnes) {}
    public function tous(): array { return $this->pdo->query("SELECT * FROM $this->table ORDER BY {$this->colonnes[0]}")->fetchAll(); }
    public function enregistrer(array $d, int $id = 0): void {
        if ($id) {
            $set = implode(', ', array_map(fn($c) => "$c = :$c", $this->colonnes));
            $sql = "UPDATE $this->table SET $set WHERE id = :id";
            $d['id'] = $id;
        } else {
            $sql = "INSERT INTO $this->table (" . implode(',', $this->colonnes) . ') VALUES (:' . implode(',:', $this->colonnes) . ')';
        }
        $this->pdo->prepare($sql)->execute($d);
    }
    public function supprimer(int $id): void { $this->pdo->prepare("DELETE FROM $this->table WHERE id = ?")->execute([$id]); }
}
