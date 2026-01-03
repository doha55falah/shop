<?php
try{
    $access = new PDO(
        "mysql:host=localhost;dbname=shop;charset=utf8","root","");
    $access->setAttribute(PDO::ATTR_ERRMODE ,PDO::ERRMODE_EXCEPTION);
}catch(Exception $e){
    echo "Erreur : " . $e->getMessage();
    exit;
}
?>