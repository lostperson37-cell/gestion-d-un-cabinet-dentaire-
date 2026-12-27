<?php
declare(strict_types=1);
class RendezVousRepository {
    public const DUREE = 30; // minutes par rendez-vous
    public function __construct(private PDO $pdo) {}
    private function requete(string $sql, array $p = []): PDOStatement {
        $st = $this->pdo->prepare($sql); $st->execute($p); return $st;
    }
    public function liste(string $condition = '1=1'): array {
        return $this->requete("SELECT r.*, CONCAT(p.nom,' ',p.prenom) patient, m.nom praticien,
            (SELECT COALESCE(SUM(s.tarif),0) FROM rendez_vous_soins x JOIN soins s ON s.id=x.soin_id WHERE x.rdv_id=r.id) total
            FROM rendez_vous r JOIN patients p ON p.id=r.patient_id JOIN praticiens m ON m.id=r.praticien_id
            WHERE $condition ORDER BY r.date_rdv")->fetchAll();
    }
    public function soinsDe(int $id): array { return $this->requete('SELECT soin_id FROM rendez_vous_soins WHERE rdv_id=?', [$id])->fetchAll(PDO::FETCH_COLUMN); }
    public function supprimer(int $id): void {
        $this->pdo->beginTransaction();
        try {
            $this->requete('DELETE FROM rendez_vous_soins WHERE rdv_id=?', [$id]);
            $this->requete('DELETE FROM rendez_vous WHERE id=?', [$id]);
            $this->pdo->commit();
        } catch (Throwable $e) { $this->pdo->rollBack(); throw $e; }
    }
    public function enregistrer(array $d, array $soins, int $id = 0): void {
        $this->pdo->beginTransaction();
        try {
            // Verrou sur le praticien : deux réservations simultanées passent l'une après l'autre
            $this->requete('SELECT id FROM praticiens WHERE id=? FOR UPDATE', [$d['praticien_id']]);
            if ($d['statut'] !== 'annule') {
                $st = $this->requete("SELECT id FROM rendez_vous WHERE praticien_id=? AND id<>? AND statut<>'annule'
                    AND ABS(TIMESTAMPDIFF(MINUTE, date_rdv, ?)) < " . self::DUREE . ' FOR UPDATE', [$d['praticien_id'], $id, $d['date_rdv']]);
                if ($st->fetch()) throw new ChevauchementException('Ce praticien a déjà un rendez-vous sur ce créneau.');
            }
            if ($id) {
                $this->requete('UPDATE rendez_vous SET patient_id=:patient_id, praticien_id=:praticien_id, date_rdv=:date_rdv, motif=:motif, statut=:statut WHERE id=:id', $d + ['id' => $id]);
            } else {
                $this->requete('INSERT INTO rendez_vous (patient_id,praticien_id,date_rdv,motif,statut) VALUES (:patient_id,:praticien_id,:date_rdv,:motif,:statut)', $d);
                $id = (int)$this->pdo->lastInsertId();
            }
            $this->requete('DELETE FROM rendez_vous_soins WHERE rdv_id=?', [$id]);
            foreach ($soins as $s) $this->requete('INSERT INTO rendez_vous_soins VALUES (?,?)', [$id, (int)$s]);
            $this->pdo->commit();
        } catch (Throwable $e) { $this->pdo->rollBack(); throw $e; }
    }
    public function detailSoins(int $id): array {
        return $this->requete('SELECT s.libelle, s.tarif FROM rendez_vous_soins x JOIN soins s ON s.id=x.soin_id WHERE x.rdv_id=?', [$id])->fetchAll();
    }
    public function parStatut(): array { return $this->requete('SELECT statut, COUNT(*) FROM rendez_vous GROUP BY statut')->fetchAll(PDO::FETCH_KEY_PAIR); }
    public function revenuDuMois(): float {
        return (float)$this->requete("SELECT COALESCE(SUM(s.tarif),0) FROM rendez_vous r JOIN rendez_vous_soins x ON x.rdv_id=r.id JOIN soins s ON s.id=x.soin_id
            WHERE r.statut='realise' AND DATE_FORMAT(r.date_rdv,'%Y-%m')=?", [date('Y-m')])->fetchColumn();
    }
    public function patientsFrequents(): array {
        return $this->requete("SELECT CONCAT(p.nom,' ',p.prenom) patient, COUNT(*) visites FROM rendez_vous r JOIN patients p ON p.id=r.patient_id
            WHERE r.statut='realise' GROUP BY p.id, p.nom, p.prenom ORDER BY visites DESC LIMIT 5")->fetchAll();
    }
}
