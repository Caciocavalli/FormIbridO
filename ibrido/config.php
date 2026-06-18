<?php
// config.php

// 1. Configurazione Database per l'ambiente locale (HeidiSQL)
define('DB_HOST', 'localhost');       // Identifica il tuo PC locale
define('DB_NAME', 'prova');
define('DB_CHARSET', 'utf8mb4');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');            // Vuota, specifica di root su HeidiSQL di default

// 2. Disattivazione Debug Mode
define('DEBUG_MODE', false);          // Impostato a false: elimina i dump e i messaggi di debug a schermo

// 3. Fallback per la classe Log (mantiene il codice del collega funzionante in locale)
class log {
    public static function logErroreDettaglio($e) {
        error_log($e->getMessage()); // Scrive l'errore nel log di sistema silenziosamente
    }

    public static function logErroreMysql($e) {
        error_log($e->getMessage()); // Scrive l'errore nel log di sistema silenziosamente
    }
}
?>