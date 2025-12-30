<?php
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

if (isset($_POST['valider'])) {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $date_naissance = $_POST['date_naissance'];
    $sexe = $_POST['sexe'];
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);
    $groupe_sanguin = $_POST['groupe'];
    // Vérifier doublon sur le téléphone
    $check = $pdo->prepare("SELECT id FROM patients WHERE telephone = ?");
    $check->execute([$telephone]);

    try {
        if ($check->rowCount() > 0) {
            // Le numéro existe déjà, on renvoie une erreur dans l'URL
            header("Location: ajouter_patient.php?error=doublon");
            exit();
        }

        // Insérer le patient avec tous les champs
        $sql = "INSERT INTO patients (nom, prenom, date_naissance, sexe, telephone, adresse, groupe_sanguin) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $date_naissance, $sexe, $telephone, $adresse, $groupe_sanguin]);

        header('Location: listes_patients.php?valider=1');
        exit;
    } catch (PDOException $e) {
        $errorMessage = $e->getMessage();
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h2 class="mt-3">Enregistrer un nouveau patient</h2>

    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] == 'doublon'): ?>
        <div style="color: white; background-color: #d9534f; padding: 15px; margin-bottom: 20px; border-radius: 5px;">
            <strong>Erreur :</strong> Ce numéro de téléphone est déjà attribué à un autre patient.
        </div>
    <?php endif; ?>

    <form action="ajouter_patient.php" method="POST" class="mt-3">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Date de naissance</label>
                <input type="date" name="date_naissance" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control" required>
            </div>

            <div class="col-md-8">
                <label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Sexe</label>
                <select name="sexe" class="form-select">
                    <option value="M">Masculin</option>
                    <option value="F">Féminin</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Groupe sanguin</label>
                <select name="groupe" class="form-select">
                    <option value="">-- Groupe Sanguin --</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                </select>
            </div>

            <div class="col-12">
                <button type="submit" name="valider" class="btn btn-success"><i class="fa-solid fa-user-plus me-2"></i>Enregistrer le patient</button>
                <a href="listes_patients.php" class="btn btn-secondary ms-2">Liste des patients</a>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>