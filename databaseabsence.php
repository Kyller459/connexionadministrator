<?php
$host='localhost';
$dbname='ecole';
$user='root';
$pass='root';


try{
    $pdo=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user,$pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


 echo "" ;

}catch (PDOException $e){
     die("erreur de connexion:".$e->getMessage()) ;
}
?>