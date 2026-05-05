<?php 
include_once('includes/header.inc.php');
require_once('includes/fonctionsBD.inc.php');
$pdo=getPdo();
$sql = "SELECT codeServ,DesiServ FROM service";
$req = $pdo->query($sql);
?>

<section>
<article>
<h1 class='titre'>Choix d'un service</h1>
<form action="redirect.php" method="POST">
<select id="list" name="list" >
<?php		
if ($req) {
            while ($res = $req->fetch()) {
                echo "<option name='service_".$res['codeServ']."' value='".$res['codeServ']."'>".$res['DesiServ']."</option>";
                echo "</option>";

            }
        }
        ?>
</select>


  <button type="submit" name="valider">Afficher les employés</button>
    </form>

</article>
</section>
<?php include_once('includes/footer.inc.php'); ?>
</body>
</HTML>
