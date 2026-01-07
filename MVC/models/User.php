<?php

class User
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/sqlConnect.php';
        $this->pdo = $pdo;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM Utilisateur WHERE email = ?"
        );
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }


public function create(string $nom, string $prenom, string $email, string $hash): void
{
    $stmt = $this->pdo->prepare(
        "INSERT INTO Utilisateur (nom, prenom, email, mot_de_passe, role)
         VALUES (?, ?, ?, ?, 'utilisateur')"
    );

    $stmt->execute([
        $nom,
        $prenom,
        $email,
        $hash
    ]);
}

}
