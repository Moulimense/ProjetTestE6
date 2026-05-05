<?php 
include_once('includes/header.inc.php');  
require_once('includes/fonctionsBD.inc.php');  

$pdo = getPdo(); 
//var_dump($_POST); 
if (isset($_POST['list']) && !empty($_POST['list'])) {
    $codeServ = $_POST['list'];

    // Récupération des informations du service
    $desiServ = getInfosService($codeServ);
    //var_dump($desiServ); // Pour le débogage, à retirer en production

    // Préparation de la requête pour récupérer les employés
    $sqlEmpl = "SELECT NomEmpl, PrenomEmpl, ServEmpl FROM employe WHERE ServEmpl = :codeServ";
    $stmt = $pdo->prepare($sqlEmpl); 
    $stmt->bindParam(':codeServ', $codeServ, PDO::PARAM_STR);
    $stmt->execute();
} else {
    $stmt = null; 
}

?>

<section>
<article>
<h1 class='titre'>Affichage des employés du service</h1>
<table>
<?php
if (isset($stmt) && $stmt->rowCount() > 0) {
    while ($row = $stmt->fetch()) {
        echo "<tr>";
        echo "<td>" . " Nom : " . htmlspecialchars($row['NomEmpl']) . "</td>";
        echo "<td>" . " Prénom : " . htmlspecialchars($row['PrenomEmpl']) . "</td>";
        echo "<td>" . " Poste : " . htmlspecialchars($row['ServEmpl']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>Aucun employé trouvé pour ce service.</td></tr>";
}
?>
</table>
</article>
</section>

<?php include_once('includes/footer.inc.php'); ?>
</body>
</HTML>
