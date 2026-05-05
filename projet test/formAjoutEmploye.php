<?php 
include_once('includes/header.inc.php');
require_once('includes/fonctionsBD.inc.php');
$pdo = getPdo();
$sql = "SELECT codeServ, DesiServ FROM service";
$req = $pdo->query($sql);
?>

<html>
    <head>
        <title>Ajout Employé</title>
        <link rel="stylesheet" type="text/css" href="style.css">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>

<body>
    <section>
        <article>
        <h1 class='titre'>Ajout d'un employé<br><br></h1>
        <form action="formAjoutEmploye.php" method="POST">
            <label for="matricule">Matricule :</label><br>
            <input type="text" id="matricule" name="matricule" required><br><br>
            <label for="nom">Nom :</label><br>
            <input type="text" id="nom" name="nom" required><br><br>
            <label for="prenom">Prénom :</label><br>
            <input type="text" id="prenom" name="prenom" required><br><br>
            <label for="cadre">Cadre</label>
            <input type="checkbox" id="cadre" name="cadre"value="Cadre" ><br><br>
            <label for="service">Service :</label><br>
            <select id="list" name="list" >
<?php		
if ($req) {
            while ($res = $req->fetch()) {
                echo "<option name='service_".$res['codeServ']."' value='".$res['codeServ']."'>".$res['DesiServ']."</option>";
                echo "</option>";

            }
        }
        ?>
            </select><br><br>
            <button type="submit">Ajouter l'employé</button>
        </form>
</select>
    </article>
    </section>
    </body>


<?php

if(empty($_POST['matricule']) || empty($_POST['nom']) || empty($_POST['prenom'])){
    echo "Veuillez remplir tous les champs.";
} else {
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $cadre = isset($_POST['cadre']);
    $codeServ = $_POST['list'];

    if ($cadre) {
        $cadre = "o";
    } else {
        $cadre = "n";
    }

    $sqlInsert = "INSERT INTO employe (Matricule, NomEmpl, PrenomEmpl, CodeCadre, ServEmpl) VALUES (:matricule, :nom, :prenom, :cadre, :codeServ)";
    $stmtInsert = $pdo->prepare($sqlInsert);
    $stmtInsert->bindParam(':matricule', $matricule);
    $stmtInsert->bindParam(':nom', $nom);
    $stmtInsert->bindParam(':prenom', $prenom);
    $stmtInsert->bindParam(':cadre', $cadre, PDO::PARAM_STR);
    $stmtInsert->bindParam(':codeServ', $codeServ);
    $stmtInsert->execute();

    if ($stmtInsert) {
        echo "Employé ajouté avec succès !";
    } else {
        echo "Erreur lors de l'ajout de l'employé.";
    }
}
?>

<footer>
<?php include_once('includes/footer.inc.php'); ?>
</footer>
</html>