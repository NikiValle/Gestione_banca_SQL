<?php
require "db.php";
$idConto = 101;
/*
    Controllo saldo
*/
$sql = "
SELECT saldo
FROM ContiCorrenti
WHERE id_conto = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$idConto]);
$conto = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$conto) {
    die("Conto inesistente");
}
if($conto['saldo'] != 0) {
    die("Impossibile chiudere il conto: saldo non nullo");
}
/*
    Eliminazione conto
*/
$sql = "
DELETE FROM ContiCorrenti
WHERE id_conto = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$idConto]);
echo "Conto chiuso";