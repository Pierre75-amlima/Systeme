<?php include 'connect.php'; 

if(isset($_GET['id'])){
    $id= $_GET['id'];
    $sql= "DELETE FROM perso WHERE id= $id";
    $connDB->exec($sql);

}
header("location:index.php");
exit;
?>
