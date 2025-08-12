<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="c.css">
    
</head>
<body>
  </form>
    <h1>Gestion des fiches d'appels scolaire</h1>
    <section>
        <h2>Ajouter un etudiant</h2>
        <form action="info.php" method="post">
                <input type="text" name="id" placeholder="id etudiant" required>
            <select>
                <option value="">Veuillez choisir votre filiere</option>
                <optgroup label="INFORMATIQUE">
                    <option>GL</option>
                    <option>RSI</option>
                    <option>IWD</option>
                </optgroup>
                <optgroup label="COMMERCIALLE">
                    <option>CGE</option>
                    <option>SI</option>
                    <option>ACCOUNTNG</option>
                </optgroup>
                <optgroup label="TECHNIQUE">
                    <option>BAT</option>
                    <option>GT</option>
                    <option>MECA</option>
                </optgroup>
            </select>
                <input type="text" name="niveau" placeholder="niveau" required>
               <button type="submit">Ajouter</button>
       
        </form>
    </section>

    <section>
        <h2>Marquer une absence</h2>
        <form action="absence.php" method="POST">
                <input type="text" name="Nom" placeholder="Nom de l'etudiant" required>
                 <input type="text" name="Niveau" placeholder="Niveau de l'etudiant" required>
                <input type="text" name="Filiere" placeholder="Filiere de l'etudiant" required>
                <input type="number" name="heure" placeholder="Heures d'absence" required>
            <button type="submit">Enregistrer</button>
        </form>
    </section>
    <section>
        <h2>Rechercher un etudiant</h2>
                <input type="text" id="RechercheNiveau" placeholder="Entrer le Niveau">
                <input type="text" id="RechercheFiliere" placeholder="Entrer la filiere">
                <input type="text" id="RechercheNom" placeholder="Entrer le Nom">
                <button onclick="rechercher()">Rechercher</button>
                <div id="resultat"></div>
        </form>
    </section>
    <script src="j.js"></script>
</body>
</html>