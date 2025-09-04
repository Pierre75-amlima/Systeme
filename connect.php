<?php
define('DSN', 'mysql:host=localhost;dbname=etudiant');
define('USER', 'root');
define('MDP', '');

try{
    $connDB = new pdo(DSN, USER,MDP);
}catch(exception $erreur){
    echo "erreur de connexion : " . $erreur->getMessage();
    exit();
}

?>