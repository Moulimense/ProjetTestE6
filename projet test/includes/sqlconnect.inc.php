
<?php
try
{
    // Connexion avec le charset utf8mb4
    $conbd = new PDO('mysql:host=localhost;dbname=tpsql;port=3306;charset=utf8', 'root', '', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
    
}
catch (Exception $e)
{
    die('Erreur : ' . $e->getMessage());
}
?>
