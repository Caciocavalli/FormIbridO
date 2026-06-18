<?php
// elabora.php
require_once 'config.php';
require_once 'Connector.php';   
require_once 'PianoRientro.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Raccolta dati completi dal form
    $idProposta          = $_POST['id_proposta'];
    $numeroRate          = $_POST['numero_rate'];
    $importoTotale       = (float)$_POST['importo_totale'];
    $importoRataStandard = (float)$_POST['importo_rata_standard'];
    $tipoPagamento       = $_POST['tipo_pagamento'];
    $dataInizio          = $_POST['data_inizio'];

    // Lettura delle checkbox (se non inviate, valgono false di default)
    $hasInizio           = isset($_POST['has_inizio']) ? true : false;
    $importoInizio       = isset($_POST['importo_inizio']) ? (float)$_POST['importo_inizio'] : 0.0;
    $hasFine             = isset($_POST['has_fine']) ? true : false;
    $importoFine         = isset($_POST['importo_fine']) ? (float)$_POST['importo_fine'] : 0.0;

    // 2. Istanza del connettore aziendale
    $dbConnector = new connector();

    // BARRIERA DI CONTROLLO BACKEND 1: Controllo ID duplicato di sicurezza
    $queryVerificaId = "SELECT id_proposta FROM rate_rientro WHERE id_proposta = :id_proposta LIMIT 1";
    $clauseVerificaId = [':id_proposta' => $idProposta];
    $idEsistenteBackend = $dbConnector->selectDb($queryVerificaId, $clauseVerificaId, 'fetch');

    if ($idEsistenteBackend !== null) {
        die("<div style='padding:20px; background:#dc3545; color:white; font-family:Arial; font-weight:bold; border-radius:4px;'>
                [ERRORE DI INTEGRITÀ]: L'ID SCHEDA N° $idProposta esiste già nel database contabile.<br>
                Non è possibile sovrascrivere piani di rientro esistenti.
                <br><br><a href='index.php' style='color:white; text-decoration:underline;'>Torna al form e inserisci un ID differente</a>
             </div>");
    }

    // 3. Elaborazione dello scadenziario tramite la classe
    $pianoRientro = new PianoRientro($idProposta, $numeroRate, $importoRataStandard, $tipoPagamento, $dataInizio, $hasInizio, $importoInizio, $hasFine, $importoFine);
    
    $risultatoClass = $pianoRientro->generaPiano();
    $rateGenerate   = $risultatoClass['scadenziario'];
    $sommaReale     = $risultatoClass['somma_reale'];

    // BARRIERA DI CONTROLLO BACKEND 2: Verifica Quadratura Matematica
    if (abs($importoTotale - $sommaReale) > 0.001) {
        die("<div style='padding:20px; background:#dc3545; color:white; font-family:Arial; font-weight:bold; border-radius:4px;'>
                [ERRORE DI VALIDAZIONE]: L'inserimento è stato bloccato.<br>
                La somma delle rate inserite (€" . number_format($sommaReale, 2, ',', '.') . ") 
                non corrisponde all'importo totale del debito richiesto (€" . number_format($importoTotale, 2, ',', '.') . ").
                <br><br><a href='index.php' style='color:white; text-decoration:underline;'>Torna indietro e correggi</a>
             </div>");
    }

    // 4. Se tutti i controlli sono superati, procediamo al salvataggio su HeidiSQL
    $successoTotale = true;
    $queryInserimento = "INSERT INTO rate_rientro (id_proposta, nr_rata, data_pagamento, tipo_pagamento, importo) 
                         VALUES (:id_proposta, :nr_rata, :data_pagamento, :tipo_pagamento, :importo)";

    foreach ($rateGenerate as $rata) {
        $clause = [
            ':id_proposta'    => $rata['id_proposta'],
            ':nr_rata'        => $rata['nr_rata'],
            ':data_pagamento' => $rata['data_pagamento'],
            ':tipo_pagamento' => $rata['tipo_pagamento'],
            ':importo'        => $rata['importo']
        ];

        $risultato = $dbConnector->insertDb($queryInserimento, $clause);
        if (!$risultato) {
            $successoTotale = false;
        }
    }

    $messaggioStato = $successoTotale 
        ? "Piano di rientro validato e salvato con successo nel database!" 
        : "Si sono verificati problemi nell'esecuzione delle query.";

} else {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Esito Inserimento</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; padding: 20px; }
        .table-container { max-width: 800px; background: #fff; padding: 20px; margin: 0 auto; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #28a745; color: white; }
        .alert { padding: 15px; background-color: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; font-weight: bold; }
        .btn-back { display: inline-block; margin-top: 20px; padding: 10px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>

<div class="table-container">
    <div class="alert">
        <?php echo $messaggioStato; ?>
    </div>

    <h3>Scadenziario Archiviato (ID Scheda: <?php echo htmlspecialchars($idProposta); ?>)</h3>
    <p>Verifica quadratura: Richiesto €<?php echo number_format($importoTotale, 2, ',', '.'); ?> | Calcolato €<?php echo number_format($sommaReale, 2, ',', '.'); ?></p>
    
    <table>
        <thead>
            <tr>
                <th>Nr. Rata</th>
                <th>Data Scadenza</th>
                <th>Metodo</th>
                <th>Importo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rateGenerate as $r): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['nr_rata']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($r['data_pagamento'])); ?></td>
                    <td><?php echo htmlspecialchars($r['tipo_pagamento']); ?></td>
                    <td>€ <?php echo number_format($r['importo'], 2, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn-back">Nuovo Inserimento</a>
</div>

</body>
</html>