<?php

class Favori
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/sqlConnect.php';
        $this->pdo = $pdo;
    }

    public function add(int $userId, string $type, int $ressourceId): void
    {
        if (!in_array($type, ['film', 'livre'])) {
            throw new InvalidArgumentException("Type invalide");
        }

        $sql = "INSERT IGNORE INTO Favoris (id_utilisateur, type_ressource, id_ressource)
                VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId, $type, $ressourceId]);
    }

    public function remove(int $userId, string $type, int $ressourceId): void
    {
        $sql = "DELETE FROM Favoris
                WHERE id_utilisateur = ?
                  AND type_ressource = ?
                  AND id_ressource = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId, $type, $ressourceId]);
    }

    public function getUserFavoris(int $userId): array
    {
        $sql = "
            SELECT 
                fav.type_ressource,
                fav.id_ressource AS id,
                fav.date_ajout,

                -- Films
                f.titre AS film_titre,
                f.image_affiche AS film_image,

                -- Livres
                l.titre AS livre_titre,
                l.image_couverture AS livre_image

            FROM Favoris fav

            LEFT JOIN Film f
                ON fav.type_ressource = 'film'
            AND fav.id_ressource = f.id_film

            LEFT JOIN Livre l
                ON fav.type_ressource = 'livre'
            AND fav.id_ressource = l.id_livre

            WHERE fav.id_utilisateur = ?
            ORDER BY fav.date_ajout DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


}
