<?php
    include_once 'databaseinfo.php';
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $id=htmlspecialchars(trim($_POST['id']));
        $filiere=htmlspecialchars(trim($_POST['filiere']));
          $niveau=htmlspecialchars(trim($_POST['niveau']));

        $sql="INSERT INTO classes (id,filiere,niveau) VALUES(:id,:filiere,:niveau)";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
            ':id'=>$id,
            ':filiere'=>$filiere ,
            ':niveau'=>$niveau
        ]);
        echo"Vos donnees sont enregistrees avec succes.";
    }else{
        echo"Aucune donnee recue.";
    }

