<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Progetto 3: Soluzione Ibrida</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 500px; background: #fff; padding: 30px; margin: 0 auto; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #e67e22; font-size: 14px; margin-bottom: 25px; font-weight: bold; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input[type="number"], input[type="date"], select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }

        .lookup-msg { font-size: 13px; margin-top: 5px; font-weight: bold; display: none; }
        .msg-green { color: #28a745; }
        .msg-red { color: #dc3545; }

        /* Evidenziamo in giallo i campi che l'utente deve compilare personalmente */
        .user-editable { border: 1px solid #e67e22 !important; }
        .conditional-field { display: none; background: #fffdf5; padding: 15px; border-left: 4px solid #e67e22; margin-bottom: 10px; border-radius: 4px; }

        button.btn-trigger { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; font-weight: bold; }
        button.btn-trigger:disabled { background: #6c757d; cursor: not-allowed; opacity: 0.6; }

        .hidden-checkboxes { display: none; }

        /* Pop-up Modale */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); z-index: 1000; justify-content: center; align-items: center; }
        .modal-box { background: white; padding: 25px; border-radius: 8px; max-width: 550px; width: 90%; max-height: 85vh; overflow-y: auto; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .modal-title { margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .preview-table { width: 100%; border-collapse: collapse; margin: 15px 0; font-size: 14px; }
        .preview-table th, .preview-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .preview-table th { background-color: #f8f9fa; }
        .badge-error { background: #dc3545; color: white; padding: 10px; border-radius: 4px; font-weight: bold; margin-bottom: 15px; display: none; text-align: center; }
        .badge-success { background: #28a745; color: white; padding: 10px; border-radius: 4px; font-weight: bold; margin-bottom: 15px; display: none; text-align: center; }
        .modal-actions { display: flex; gap: 15px; margin-top: 20px; }
        .btn-confirm { flex: 1; padding: 12px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-cancel { flex: 1; padding: 12px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Nuovo Piano di Rientro</h2>
    <div class="subtitle">Soluzione 3: Vincoli da DB + Importi Manuali</div>

    <form id="formPianoRientro" action="elabora.php" method="POST">

        <div class="form-group">
            <label for="id_proposta">ID SCHEDA (Proposta)(Digita 501, 502 o 503 per i test)</label>
            <input type="number" id="id_proposta" name="id_proposta" required>
            <div id="lookupMessage" class="lookup-msg"></div>
        </div>

        <div class="form-group">
            <label for="importo_totale">Importo Totale da Coprire (€ - Da Database)</label>
            <input type="number" id="importo_totale" name="importo_totale" step="0.01" readonly style="background:#eee;">
        </div>

        <div class="form-group">
            <label for="numero_rate">Numero delle Rate (Scelta Operatore)</label>
            <input type="number" id="numero_rate" name="numero_rate" min="1" class="user-editable" required>
        </div>

        <div class="form-group">
            <label for="importo_rata_standard">Importo Rata Standard (€ - Scelta Operatore)</label>
            <input type="number" id="importo_rata_standard" name="importo_rata_standard" step="0.01" class="user-editable" required>
        </div>

        <div class="hidden-checkboxes">
            <input type="checkbox" id="chk_inizio" name="has_inizio" value="1">
            <input type="checkbox" id="chk_fine" name="has_fine" value="1">
        </div>

        <div id="field_inizio" class="conditional-field">
            <label for="importo_inizio">Rilevata Rata Iniziale Speciale: Inserisci Importo (€)</label>
            <input type="number" id="importo_inizio" name="importo_inizio" step="0.01" class="user-editable" value="0.00">
        </div>

        <div id="field_fine" class="conditional-field">
            <label for="importo_fine">Rilevata Rata Finale Speciale: Inserisci Importo (€)</label>
            <input type="number" id="importo_fine" name="importo_fine" step="0.01" class="user-editable" value="0.00">
        </div>

        <div class="form-group">
            <label for="tipo_pagamento">Tipo di Pagamento</label>
            <select id="tipo_pagamento" name="tipo_pagamento" required>
                <option value="4-BONIFICO">4 - BONIFICO</option>
                <option value="3-BOLLETTINO POSTALE">3 - BOLLETTINO POSTALE</option>
            </select>
        </div>

        <div class="form-group">
            <label for="data_inizio">Data Scadenza Prima Rata</label>
            <input type="date" id="data_inizio" name="data_inizio" required>
        </div>

        <button type="submit" id="btnInviaForm" class="btn-trigger" disabled>Verifica e Visualizza Anteprima</button>
    </form>
</div>

<div id="previewModal" class="modal-overlay">
    <div class="modal-box">
        <h3 class="modal-title">Controllo Coerenza Contabile</h3>
        <div id="errorBadge" class="badge-error"></div>
        <div id="successBadge" class="badge-success">La somma coincide perfettamente con il debito!</div>
        <div id="modalSummary"></div>
        <table class="preview-table">
            <thead>
                <tr><th>Nr. Rata</th><th>Scadenza</th><th>Importo</th></tr>
            </thead>
            <tbody id="previewTableBody"></tbody>
        </table>
        <div class="modal-actions">
            <button type="button" class="btn-cancel" id="btnAnnulla">Torna Indietro</button>
            <button type="button" class="btn-confirm" id="btnConferma">Conferma e Salva nel DB</button>
        </div>
    </div>
</div>

<script>
// CONTROLLO ASINCRONO IBRIDO
document.getElementById('id_proposta').addEventListener('input', function() {
    const idValue = this.value;
    const msgDiv = document.getElementById('lookupMessage');
    const submitBtn = document.getElementById('btnInviaForm');

    if(idValue === '') { msgDiv.style.display = 'none'; submitBtn.disabled = true; return; }

    // Chiamata alla nuova API Ibrida
    fetch('cerca_ibrida.php?id=' + idValue)
        .then(response => response.json())
        .then(res => {
            msgDiv.style.display = 'block';
            if (res.status === 'duplicate') {
                msgDiv.className = 'lookup-msg msg-red'; msgDiv.innerHTML = '⚠️ Errore: Questa scheda è già presente nello scadenziario!';
                submitBtn.disabled = true;
            } else if (res.status === 'not_found') {
                msgDiv.className = 'lookup-msg msg-red'; msgDiv.innerHTML = '❌ Nessuna corrispondenza nei sistemi centrali.';
                submitBtn.disabled = true;
            } else if (res.status === 'found') {
                msgDiv.className = 'lookup-msg msg-green'; msgDiv.innerHTML = '✅ Scheda sbloccata. Configura gli importi pattuiti.';
                submitBtn.disabled = false;

                // Importa l'importo totale blindato
                document.getElementById('importo_totale').value = res.data.importo_totale;

                // Attiva e mostra i campi speciali MA li lascia vuoti ed editabili per l'operatore
                document.getElementById('chk_inizio').checked = res.data.has_inizio == 1;
                document.getElementById('field_inizio').style.display = res.data.has_inizio == 1 ? 'block' : 'none';

                document.getElementById('chk_fine').checked = res.data.has_fine == 1;
                document.getElementById('field_fine').style.display = res.data.has_fine == 1 ? 'block' : 'none';
            }
        });
});

// LOGICA CALCOLO ANTEPRIMA (Identica a prima, valida gli inserimenti manuali dell'operatore)
document.getElementById('formPianoRientro').addEventListener('submit', function(event) {
    event.preventDefault();

    const numeroRate = parseInt(document.getElementById('numero_rate').value);
    const importoTotale = parseFloat(document.getElementById('importo_totale').value);
    const importoRataStandard = parseFloat(document.getElementById('importo_rata_standard').value);
    const dataInizioStr = document.getElementById('data_inizio').value;

    const hasInizio = document.getElementById('chk_inizio').checked;
    const importoInizio = hasInizio ? parseFloat(document.getElementById('importo_inizio').value) : 0;
    const hasFine = document.getElementById('chk_fine').checked;
    const importoFine = hasFine ? parseFloat(document.getElementById('importo_fine').value) : 0;

    let tableBodyHTML = ''; let sommaCalcolata = 0;
    const giornoTarget = new Date(dataInizioStr).getDate();

    for (let i = 0; i < numeroRate; i++) {
        let dataRata = new Date(dataInizioStr);
        if (i > 0) {
            dataRata.setMonth(dataRata.getMonth() + i);
            if (dataRata.getDate() !== giornoTarget && giornoTarget > 28) dataRata.setDate(0);
        }

        let importoVisualizzato = importoRataStandard;
        if (hasInizio && i === 0) importoVisualizzato = importoInizio;
        else if (hasFine && i === numeroRate - 1) importoVisualizzato = importoFine;

        sommaCalcolata += importoVisualizzato;

        tableBodyHTML += `<tr>
            <td>${i + 1}/${numeroRate}</td>
            <td>${dataRata.toLocaleDateString('it-IT')}</td>
            <td>€ ${importoVisualizzato.toFixed(2)}</td>
        </tr>`;
    }

    sommaCalcolata = Math.round(sommaCalcolata * 100) / 100;

    document.getElementById('previewTableBody').innerHTML = tableBodyHTML;
    document.getElementById('modalSummary').innerHTML = `
        <p><strong>Vincolo di Debito (DB):</strong> € ${importoTotale.toFixed(2)}</p>
        <p><strong>Totale Inserito a Mano:</strong> € ${sommaCalcolata.toFixed(2)}</p>
    `;

    const errorBadge = document.getElementById('errorBadge');
    const successBadge = document.getElementById('successBadge');
    const btnConferma = document.getElementById('btnConferma');

    if (sommaCalcolata !== importoTotale) {
        const discrepanza = Math.abs(importoTotale - sommaCalcolata).toFixed(2);
        errorBadge.innerHTML = `❌ BLOCCO: La somma non quadra. Mancano o avanzano € ${discrepanza}. Ricalibra le rate.`;
        errorBadge.style.display = 'block'; successBadge.style.display = 'none';
        btnConferma.disabled = true; btnConferma.style.opacity = '0.4';
    } else {
        errorBadge.style.display = 'none'; successBadge.style.display = 'block';
        btnConferma.disabled = false; btnConferma.style.opacity = '1';
    }

    document.getElementById('previewModal').style.display = 'flex';
});

document.getElementById('btnAnnulla').addEventListener('click', function() { document.getElementById('previewModal').style.display = 'none'; });
document.getElementById('btnConferma').addEventListener('click', function() { document.getElementById('formPianoRientro').submit(); });
</script>
</body>
</html>