<?php 
include_once('includes/header.inc.php');
require_once('includes/fonctionsBD.inc.php');
$pdo = getPdo();
$sql = "SELECT codeServ, DesiServ FROM service";
$req = $pdo->query($sql);
?>

<html>
<head>
    <title>Ajout Service</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <section>
        <article>
    <table class='table'>
        <tr><th>Code Service</th>
        <th>Désignation Service</th></tr>
        <?php
        if ($req) {
            while ($res = $req->fetch()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($res['codeServ']) . "</td>";
                echo "<td>" . htmlspecialchars($res['DesiServ']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo 'Aucun service disponible';
        }
        ?>
    </table>
    </article>

<article>
    <h1 class='titre'>Ajout d'un service<br><br></h1>
    <form action="formAjoutService.php" method="POST">
        <label for="codeServ">Code Service :</label>
        <input type="text" id="codeServ" name="codeServ" pattern="s[0-9]{2}" placeholder="exemple : s01" required><br><br>

        <label for="desiServ">Désignation Service :</label>
        <input type="text" id="desiServ" name="desiServ" placeholder="exemple : administration" required><br><br>

        <button type="submit">Ajouter le service</button>
        </form>
        </article>

</section>
</body>



<?php

if(empty($_POST['codeServ']) || empty($_POST['desiServ'])){
    echo "Veuillez remplir tous les champs.";
} else {
    $codeServ = $_POST['codeServ'];
    $desiServ = $_POST['desiServ'];
        
        $sqlCheck = "SELECT * FROM service WHERE codeServ = :codeServ";
        $stmtCheck = $pdo->prepare($sqlCheck);
        $stmtCheck->bindParam(':codeServ', $codeServ, PDO::PARAM_STR);
        $stmtCheck->execute();
    
        if ($stmtCheck->rowCount() > 0) {
            echo "Le service existe déjà.";
        } else {
            $sqlInsert = "INSERT INTO service (codeServ, DesiServ) VALUES (:codeServ, :desiServ)";
            $stmtInsert = $pdo->prepare($sqlInsert);
            $stmtInsert->bindParam(':codeServ', $codeServ, PDO::PARAM_STR);
            $stmtInsert->bindParam(':desiServ', $desiServ, PDO::PARAM_STR);
            $stmtInsert->execute();
    
            if ($stmtInsert) {
                echo "Service ajouté avec succès.";
            } else {
                echo "Erreur lors de l'ajout du service.";
            }
        }
    }

?>
    <footer>
    <?php include_once('includes/footer.inc.php'); ?>
    </footer>
    </html>

















