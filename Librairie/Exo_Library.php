<!DOCTYPE html>
<html>
<head>
    <title>Exercice 1 - Catalogue de livres</title>
</head>
<body>

<h1>Exercice 1 - Catalogue de livres</h1>

<?php

try {
    // Connexion
    $pdo = new PDO('mysql:host=localhost;dbname=librairie', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connexion réussie !<br><br>";

    // Afficher tous les livres
    $query = $pdo->query("SELECT * FROM livres");
    $livres = $query->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Tous les livres :</h2>";
    echo "<ul>";
    foreach ($livres as $livre) {
        echo "<li>";
        echo $livre['titre'] . ' - ' . $livre['auteur'] . ' (' . $livre['annee_publication'] . ')';
        echo "</li>";
    }
    echo "</ul>";

    // Livres publiés après 2000
    $req = $pdo->prepare("SELECT * FROM livres WHERE annee_publication > :annee ORDER BY titre ASC");
    $req->execute(['annee' => 2000]);
    $livresRecents = $req->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Livres publiés après 2000 (triés par titre) :</h2>";
    echo "<ul>";
    foreach ($livresRecents as $livre) {
        echo "<li>";
        echo $livre['titre'] . ' - ' . $livre['auteur'] . ' (' . $livre['annee_publication'] . ')';
        echo "</li>";
    }
    echo "</ul>";

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>

</body>
</html>