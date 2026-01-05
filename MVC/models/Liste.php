<?php

class Liste
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/sqlConnect.php';
        $this->pdo = $pdo;
    }

    public function add(int $userId, int $filmId): void
    {
        $sql = "INSERT IGNORE INTO ListeAVoir (id_utilisateur, id_film)
                VALUES (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId, $filmId]);
    }

    public function remove(int $userId, int $filmId): void
    {
        $sql = "DELETE FROM ListeAVoir
                WHERE id_utilisateur = ?
                  AND id_film = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId, $filmId]);
    }

    public function getUserListe(int $userId): array
    {
        $sql = "
            SELECT 
                f.id_film,
                f.titre,
                f.image_affiche,
                f.annee_production,
                f.duree,
                lav.date_ajout
            FROM ListeAVoir lav
            JOIN Film f ON lav.id_film = f.id_film
            WHERE lav.id_utilisateur = ?
            ORDER BY lav.date_ajout DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
