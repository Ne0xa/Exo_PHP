<!DOCTYPE html>
<html>
<head>
    <title>Inscription</title>
</head>
<body>

<h1>Inscription</h1>

<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=exo_login", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (!empty($email) && !empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $requete = $pdo->prepare(
            "INSERT INTO utilisateurs (email, mot_de_passe) VALUES (:email, :mot_de_passe)",
        );
        $requete->execute([
            "email" => $email,
            "mot_de_passe" => $hashedPassword,
        ]);
        echo "<p style='color:green;'>Inscription réussie !</p>";
    } else {
        echo "<p style='color:red;'>Veuillez renseigner tous les champs.</p>";
    }
}
?>

<form method="POST" action="">
    <label>Email :</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">S'inscrire</button>
</form>

<br>
<p><a href="exercice2_connexion.php">Se connecter</a></p>

</body>
</html>
