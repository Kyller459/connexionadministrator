function rechercher() {
    let nom = document.getElementById("rechercheNom").value;
    fetch("rechercher.php?nom=" + nom)
        .then(response => response.text())
        .then(data => {
            document.getElementById("resultat").innerHTML = data;
        });
}

