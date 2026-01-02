<?php

class Media {

    public function generalSearch(string $term): array
    {
        require_once __DIR__ . '/sqlConnect.php';

        $sql = "
            SELECT 
                'livre' AS type,
                l.id_livre AS id,
                l.titre,
                l.image_couverture AS image,
                NULL AS duree,
                NULL AS age_requis,
                l.annee_publication AS annee,
                MIN(CONCAT(a.prenom, ' ', a.nom)) AS createur,
                ROUND(AVG(e.note), 1) AS etoiles
            FROM Livre l
            LEFT JOIN LivreAuteur la ON la.id_livre = l.id_livre
            LEFT JOIN Auteur a ON a.id_auteur = la.id_auteur
            LEFT JOIN Evaluation e
                ON e.id_ressource = l.id_livre
                AND e.type_ressource = 'livre'
            WHERE l.titre LIKE :recherche
            GROUP BY l.id_livre

            UNION ALL

            SELECT 
                'film' AS type,
                f.id_film AS id,
                f.titre,
                f.image_affiche AS image,
                f.duree,
                f.age_requis,
                f.annee_production AS annee,
                MIN(CONCAT(r.prenom, ' ', r.nom)) AS createur,
                ROUND(AVG(e.note), 1) AS etoiles
            FROM Film f
            LEFT JOIN FilmRealisateur fr ON fr.id_film = f.id_film
            LEFT JOIN Realisateur r ON r.id_realisateur = fr.id_realisateur
            LEFT JOIN Evaluation e
                ON e.id_ressource = f.id_film
                AND e.type_ressource = 'film'
            WHERE f.titre LIKE :recherche
            GROUP BY f.id_film
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':recherche' => '%' . $term . '%'
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
