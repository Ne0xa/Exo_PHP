<!DOCTYPE html>
<html>
<head>
    <title>Exercice 2 - Formulaire de connexion</title>
</head>
<body>

<h1>Connexion</h1>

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
        // Vérifier si l'utilisateur existe
        $req = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $req->execute(["email" => $email]);
        $utilisateur = $req->fetch(PDO::FETCH_ASSOC);

        if (
            $utilisateur &&
            password_verify($password, $utilisateur["mot_de_passe"])
        ) {
            echo "<p style='color:green;'>Connexion réussie ! Bienvenue " .
                $utilisateur["email"] .
                "</p>";
        } else {
            echo "<p style='color:red;'>Email ou mot de passe incorrect.</p>";
        }
    } else {
        echo "<p style='color:red;'>Veuillez renseigner tous les champs.</p>";
    }
}
?>

<!-- Formulaire de connexion -->
<form method="POST" action="">
    <label>Email :</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Se connecter</button>
</form>

<br>
<p><a href="inscription.php">S'inscrire</a></p>

</body>
</html>
