<?php
// Database.php

class database {
    private $pdo;

    // Metodo connessione pdo privato
    protected function getPDO() {
        // Controllo per istanziare solo una volta
        if ($this->pdo === null) {
            // Dettagli conn db (Presi da config.php)
            $host = DB_HOST;
            $db = DB_NAME;
            $charset = DB_CHARSET;
            $user = DB_USERNAME;
            $pass = DB_PASSWORD;

            // Dsn e opzioni
            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
            ];

            try {
                $this->pdo = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                log::logErroreDettaglio($e);
            }
        }

        return $this->pdo;
    }
}
?>