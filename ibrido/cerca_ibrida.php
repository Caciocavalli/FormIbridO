<?php
// cerca_ibrida.php
require_once 'config.php';
require_once 'Connector.php';

header('Content-Type: application/json');
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $dbConnector = new connector();

    // 1. Controllo anti-duplicato nello scadenziario definitivo
    $checkQuery = "SELECT id_proposta FROM rate_rientro WHERE id_proposta = :id LIMIT 1";
    if ($dbConnector->selectDb($checkQuery, [':id' => $id], 'fetch') !== null) {
        echo json_encode(['status' => 'duplicate']);
        exit;
    }

    // 2. Estraiamo solo il totale e i flag di presenza delle rate speciali
    $query = "SELECT importo_totale, has_inizio, has_fine FROM anagrafica_proposte WHERE id_proposta = :id LIMIT 1";
    $data = $dbConnector->selectDb($query, [':id' => $id], 'fetch');

    if ($data) {
        echo json_encode(['status' => 'found', 'data' => $data]);
    } else {
        echo json_encode(['status' => 'not_found']);
    }
} else {
    echo json_encode(['status' => 'error']);
}
?>