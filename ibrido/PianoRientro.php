<?php
// PianoRientro.php

class PianoRientro {
    private $idProposta;
    private $numeroRate;
    private $importoRataStandard;
    private $tipoPagamento;
    private $dataInizio;

    // Nuove proprietà per la gestione flessibile delle checkbox
    private $hasInizio;
    private $importoInizio;
    private $hasFine;
    private $importoFine;

    public function __construct($idProposta, $numeroRate, $importoRataStandard, $tipoPagamento, $dataInizio, $hasInizio, $importoInizio, $hasFine, $importoFine) {
        $this->idProposta = (int)$idProposta;
        $this->numeroRate = (int)$numeroRate;
        $this->importoRataStandard = (float)$importoRataStandard;
        $this->tipoPagamento = $tipoPagamento;
        $this->dataInizio = $dataInizio;

        $this->hasInizio = (bool)$hasInizio;
        $this->importoInizio = $hasInizio ? (float)$importoInizio : 0.0;
        $this->hasFine = (bool)$hasFine;
        $this->importoFine = $hasFine ? (float)$importoFine : 0.0;
    }

    /**
     * Genera il piano e calcola la somma totale reale inserita
     */
    public function generaPiano() {
        $piano = [];
        $dataOggettoInizio = new DateTime($this->dataInizio);
        $giornoTarget = (int)$dataOggettoInizio->format('d');
        $sommaTotaleRate = 0.0;

        for ($i = 0; $i < $this->numeroRate; $i++) {
            // Gestione date anti-scavallamento mensile
            $dataCorrente = clone $dataOggettoInizio;
            if ($i > 0) {
                $dataCorrente->modify("+$i month");
                if ((int)$dataCorrente->format('d') !== $giornoTarget && $giornoTarget > 28) {
                    $dataCorrente->modify("last day of previous month");
                }
            }

            // APPLICAZIONE DEGLI IMPORTI UTENTE
            if ($this->hasInizio && $i === 0) {
                // Se c'è la rata iniziale personalizzata ed è la prima rata
                $importoRata = $this->importoInizio;
            } elseif ($this->hasFine && $i === $this->numeroRate - 1) {
                // Se c'è la rata finale personalizzata ed è l'ultima rata
                $importoRata = $this->importoFine;
            } else {
                // In tutti gli altri casi si applica la rata standard identica
                $importoRata = $this->importoRataStandard;
            }

            $importoRata = round($importoRata, 2);
            $sommaTotaleRate += $importoRata;

            $piano[] = [
                'id_proposta'    => $this->idProposta,
                'nr_rata'        => ($i + 1) . '/' . $this->numeroRate,
                'data_pagamento' => $dataCorrente->format('Y-m-d'),
                'tipo_pagamento' => $this->tipoPagamento,
                'importo'        => $importoRata
            ];
        }

        // Ritorniamo sia il piano di rate sia la somma totale calcolata
        return [
            'scadenziario' => $piano,
            'somma_reale'  => round($sommaTotaleRate, 2)
        ];
    }
}
?>