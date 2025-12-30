<?php
// login.php
// Page de connexion utilisateur
session_start();
include 'config/db.php';

if (isset($_POST['connexion'])) {
    $identifiant = $_POST['identifiant'];
    $mdp = $_POST['mdp'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE identifiant = ?");
    $stmt->execute([$identifiant]);
    $user = $stmt->fetch();

    if ($user && $mdp == $user["mot_de_passe"]) {
        // Initialisation de la session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nom'] = $user['nom_complet'];
        header('Location: index.php');
        exit;
    } else {
        $erreur = "Identifiant ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Clinique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            background: linear-gradient(135deg, #eef2f7 0%, #d6e2ef 100%);
            background-image: url('assets/img/stethoscope.svg'), linear-gradient(135deg, #eef2f7 0%, #d6e2ef 100%);
            background-repeat: no-repeat;
            background-position: right 5% bottom 10%, center;
            background-size: 40% auto, cover;
        }

        .login-card {
            width: 100%;
            max-width: 540px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(20, 40, 60, 0.12);
            overflow: hidden;
        }

        .login-card .card-body {
            padding: 2.2rem;
        }

        .login-header {
            text-align: center;
            margin-bottom: 1rem;
        }

        .login-logo {
            width: 60px;
            height: 60px;
            display: inline-block;
            margin-bottom: 0.5rem;
        }

        .muted-small {
            color: #6b7280;
            font-size: 0.95rem;
        }

        @media (max-width: 576px) {
            body { background-position: center 80%, center; background-size: 60% auto, cover; }
            .login-card { margin: 1rem; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper w-100">
        <div class="d-flex align-items-center justify-content-center w-100" style="min-height:70vh;">
            <div class="card login-card">
                <div class="card-body">
                    <div class="login-header">
                        <img src="assets/img/cross.svg" alt="Logo clinique" class="login-logo">
                        <h4 class="mb-0">Connexion</h4>
                        <div class="muted-small">Accès réservé au personnel de la clinique</div>
                    </div>
                    <?php if(isset($erreur)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Identifiant</label>
                            <input type="text" name="identifiant" class="form-control form-control-lg" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="mdp" class="form-control form-control-lg" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" name="connexion" class="btn btn-primary btn-lg">Se connecter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>