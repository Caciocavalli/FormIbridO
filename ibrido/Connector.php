<?php
// Connector.php

// Fondamentale per dire a PHP dove si trova la classe "database" da estendere
require_once 'Database.php';

class connector extends database {

    private $debug_mode;
    private $last_insert_id;

    function __construct() {
        $this->debug_mode = DEBUG_MODE;
    }

    public function checkConnection(){
        return $this->getPDO();
    }

    // Select con clause string
    public function selectDb($query, $clause, $mode) {
        try {
            $stmt = $this->getPDO()->prepare($query);
            $stmt->execute($clause);

            if($this->debug_mode) $this->printDebugValues($stmt);

            switch($mode){
                case 'fetchPositional':
                    if($result = $stmt->fetchAll(PDO::FETCH_NUM)) return $result;
                    return null;
                case 'fetchAll':
                    if($result = $stmt->fetchAll(PDO::FETCH_ASSOC)) return $result;
                    return null;
                case 'fetch':
                    if($result = $stmt->fetch(PDO::FETCH_ASSOC)) return $result;
                    return null;
                default:
                    return null;
            }
        } catch (PDOException $e) {
            log::logErroreMysql($e);
            return null;
        }
    }

    // Insert con clause string
    public function insertDb($query, $clause) {
        try {
            $db = $this->getPDO();
            $stmt = $db->prepare($query);

            if($stmt->execute($clause)) {
                $this->last_insert_id = $db->lastInsertId();
                return true;
            }

            if($this->debug_mode) $this->printDebugValues($stmt);
            return true;

        } catch (PDOException $e) {
            log::logErroreMysql($e);
            return false;
        }
    }

    // Update con clause string
    public function updateDb($query, $clause) {
        try {
            $stmt = $this->getPDO()->prepare($query);
            if($stmt->execute($clause)) return true;

            if($this->debug_mode) $this->printDebugValues($stmt);
            return true;

        } catch (PDOException $e) {
            log::logErroreMysql($e);
            return false;
        }
    }

    // Delete con clause string
    public function deleteDb($query, $clause) {
        try {
            $stmt = $this->getPDO()->prepare($query);
            if($stmt->execute($clause)) return true;

            if($this->debug_mode) $this->printDebugValues($stmt);
            return true;

        } catch (PDOException $e) {
            log::logErroreMysql($e);
            return false;
        }
    }

    public function getLastInsertID(){
        return $this->last_insert_id;
    }

    private function printDebugValues($stmt){
        $stmt->debugDumpParams();
        print_r($stmt->errorInfo());
    }
}
?>