<?php
require "db.php";
$idCorrentista = 1;
$sql = "
SELECT id_conto, saldo
FROM ContiCorrenti
WHERE id_correntista = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$idCorrentista]);
$conti = $stmt->fetchAll(PDO::FETCH_ASSOC);
if(!$conti) {
    die("Nessun conto trovato");
}
$totale = 0;
echo "<h2>Conti del correntista</h2>";
foreach($conti as $conto) {

    echo "Conto: " . $conto['id_conto'] . "<br>";
    echo "Saldo: € " . $conto['saldo'] . "<br><br>";

    $totale += $conto['saldo'];
}
echo "<h3>Totale saldi: € $totale</h3>";