<?php
// verifica_id.php
require_once 'config.php';
require_once 'Connector.php';

// Impostiamo l'header per rispondere in formato JSON
header('Content-Type: application/json');

$idProposta = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$exists = false;

if ($idProposta > 0) {
    $dbConnector = new connector();

    // Interroghiamo il DB per vedere se l'id esiste già nella tabella unica
    $query = "SELECT id_proposta FROM rate_rientro WHERE id_proposta = :id_proposta LIMIT 1";
    $clause = [':id_proposta' => $idProposta];

    // Sfruttiamo la modalità 'fetch' del connettore aziendale
    $risultato = $dbConnector->selectDb($query, $clause, 'fetch');

    if ($risultato !== null) {
        $exists = true; // L'ID è già presente
    }
}

// Restituisce es. {"exists": true} o {"exists": false}
echo json_encode(['exists' => $exists]);
?>