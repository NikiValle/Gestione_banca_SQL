<?php
require "db.php";
try {
    /*
        DATI NUOVO CORRENTISTA
    */
    $idCorrentista = 3;
    $nome = "Mario Verdi";
    $codiceFiscale = "VRDMRA85A01F205X";
    $email = "mario@email.com";
    /*
        DATI NUOVO CONTO
    */
    $idConto = 103;
    $saldoIniziale = 0;
    /*
        INIZIO TRANSAZIONE
    */
    $pdo->beginTransaction();
    /*
        INSERIMENTO CORRENTISTA
    */
    $sql = "
    INSERT INTO Correntisti(
        id_correntista,
        nome,
        codice_fiscale,
        email
    )
    VALUES (?, ?, ?, ?)
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $idCorrentista,
        $nome,
        $codiceFiscale,
        $email
    ]);
    /*
        INSERIMENTO CONTO CORRENTE
    */
    $sql = "
    INSERT INTO ContiCorrenti(
        id_conto,
        id_correntista,
        saldo
    )
    VALUES (?, ?, ?)
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $idConto,
        $idCorrentista,
        $saldoIniziale
    ]);
    /*
        CONFERMA OPERAZIONI
    */
    $pdo->commit();
    echo "Nuovo correntista e conto creati con successo";
} catch(Exception $e) {

    /*
        ANNULLA TUTTO IN CASO DI ERRORE
    */
    $pdo->rollBack();
    echo "Errore: " . $e->getMessage();
}
?>