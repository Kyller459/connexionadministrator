<?php
    include_once 'databaseabsence.php';
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $nom=htmlspecialchars(trim($_POST['Nom']));
         $niveau=htmlspecialchars(trim($_POST['Niveau']));
        $filiere=htmlspecialchars(trim($_POST['Filiere']));
          $heure=htmlspecialchars(trim($_POST['heure']));

        $sql="INSERT INTO gestionabsence (nom,niveau,filiere,heure) VALUES(:nom,:niveau,:filiere,:heure)";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
            ':nom'=>$nom,
            ':niveau'=>$niveau,
           ':filiere'=>$filiere,
            ':heure'=>$heure
        ]);
        echo"Vos donnees enregistrees avec succes.";
    }else{
        echo"Aucune donnee recue.";
    }

