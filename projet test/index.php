<?php 
include_once('includes/header.inc.php');
require_once('includes/fonctionsBD.inc.php');
$pdo=getPdo();

?>
<section>
<article>
<h1 class='titre'>Tableau des employés</h1>
		<table>
		<tr><th>Matricule</th><th>Nom</th><th>Prénom</th></tr>
        <?php 
        // Requête SQL pour récupérer tous les employés
        $sql = "SELECT Matricule, NomEmpl, PrenomEmpl FROM employe";
        $req = $pdo->query($sql);
        $count = 0;

        // si true affiche le tableau 
        if ($req) {
            while ($res = $req->fetch()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($res['Matricule']) . "</td>";
                echo "<td>" . htmlspecialchars($res['NomEmpl']) . "</td>";
                echo "<td>" . htmlspecialchars($res['PrenomEmpl']) . "</td>";
                echo "</tr>";
                $count++; // Incrémente le compteur pour chaque employé
            }
        } else {
            echo 'Aucun employé dispo';
        }

        ?>
		</table>
		<?php
		// Affichage du total d'employés
		echo '<br><h2> Total : '.$count;
		if ($count > 1) {
			echo ' employés.</h2>';
		} else {
			echo ' employé.</h2>';
		}
		?>

</article>
</section>
<?php include_once('includes/footer.inc.php'); ?>
</body>
</HTML>
