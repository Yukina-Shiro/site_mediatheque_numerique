<?php

class Auth
{
    public static function check(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit;
        }
    }

    public static function role(string|array $roles): void
    {
        self::check();

        $roles = (array) $roles;

        if (!in_array($_SESSION['user']['role'], $roles)) {
            header('Location: index.php');
            exit;
        }
    }
}

?>