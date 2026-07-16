<?php
session_start();
require_once "../config/db.php"; // contient $conn

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Vérifier utilisateur
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        // Vérification du mot de passe hashé
        if (password_verify($password, $user['password'])) {

            $username = $user['username'] ?? $user['name'] ?? $user['full_name'] ?? 'Utilisateur';
            $role = strtolower($user['role'] ?? 'client');

            // Création de session compatible avec l’admin et l’espace client
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $username;
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $username,
                'email' => $user['email'],
                'role' => $role
            ];

            // Redirection selon le rôle
            if ($role === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/home.php");
            }
            exit();

        } else {
            $error = "Mot de passe incorrect";
        }

    } else {
        $error = "Email introuvable";
    }
}
?>

<!-- FORMULAIRE HTML -->
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Connexion</h2>

<?php if (!empty($error)) : ?>
    <p style="color:red;">
        <?= $error ?>
    </p>
<?php endif; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="password" name="password" placeholder="Mot de passe" required><br><br>

    <button type="submit" name="login">Se connecter</button>
</form>

</body>
</html>