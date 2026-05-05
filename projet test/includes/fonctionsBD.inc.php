<?php

function getPdo() {
    $host = 'localhost';
    $dbname = 'tpsql'; 
    $username = 'root'; 
    $password = ''; 

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
}

function getInfosService($codeServ){
    $pdo=getPdo();
    $sql="SELECT DesiServ FROM service where codeServ = :codeServ";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':codeServ', $codeServ, PDO::PARAM_STR);
    $stmt->execute();

    
    if ($stmt) {
        $res = $stmt->fetch();
        if ($res) {
            echo "Voici le service : {$res['DesiServ']}";
        } else {
            echo "Service non trouvé";
        }
    }
}

?>
