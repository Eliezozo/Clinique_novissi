<?php
// modifier_patient.php
// Page de modification d'un patient existant
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

// Si le formulaire est soumis, on met à jour la fiche
if (isset($_POST['modifier'])) {
    $sql = "UPDATE patients SET nom=?, prenom=?, date_naissance=?, sexe=?, groupe_sanguin=? WHERE id=?";
    $pdo->prepare($sql)->execute([
        $_POST['nom'], $_POST['prenom'], $_POST['dob'], $_POST['sexe'], $_POST['groupe'], $id
    ]);
    header("Location: listes_patients.php?msg=Modifié");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

    <div class="container">
        <h2 class="mt-3">Modifier le patient : <?= htmlspecialchars($p['nom']) ?></h2>

        <!-- Formulaire de modification en grille 2 colonnes -->
        <form method="POST" class="mt-3">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($p['nom']) ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" value="<?= htmlspecialchars($p['prenom']) ?>" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date de naissance</label>
                    <input type="date" name="dob" value="<?= htmlspecialchars($p['date_naissance']) ?>" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sexe</label>
                    <select name="sexe" class="form-select">
                        <option value="M" <?= $p['sexe'] == 'M' ? 'selected' : '' ?>>Masculin</option>
                        <option value="F" <?= $p['sexe'] == 'F' ? 'selected' : '' ?>>Féminin</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Groupe sanguin</label>
                    <select name="groupe" class="form-select">
                        <option value="">-- Groupe Sanguin --</option>
                        <option value="A+">A+</option><option value="A-">A-</option>
                        <option value="B+">B+</option><option value="B-">B-</option>
                        <option value="AB+">AB+</option><option value="AB-">AB-</option>
                        <option value="O+">O+</option><option value="O-">O-</option>
                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" name="modifier" class="btn btn-primary"><i class="fa-solid fa-pen me-2"></i>Enregistrer les modifications</button>
                    <a href="listes_patients.php" class="btn btn-secondary ms-2"><i class="fa-solid fa-arrow-left me-2"></i>Annuler</a>
                </div>
            </div>
        </form>
    </div>

<?php include 'includes/footer.php'; ?>