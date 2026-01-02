<?php

// Configuration de l'application
class Config {
    
    public static function getBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $scriptName = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
        
        return $protocol . '://' . $host . $scriptName;
    }
    
    public static function getBasePath() {
        return str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
    }
    
    public static function asset($path) {
        return self::getBasePath() . '/assets/' . ltrim($path, '/');
    }
}
?>