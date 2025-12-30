<?php
// ajouter_rdv.php
// Formulaire pour créer un nouveau rendez-vous
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

// Récupération des patients pour la liste déroulante
$patients = $pdo->query("SELECT id, nom, prenom FROM patients ORDER BY nom")->fetchAll();

// Traitement du formulaire
if (isset($_POST['reserver'])) {
    $sql = "INSERT INTO rendez_vous (patient_id, date_rdv, heure_rdv, motif) VALUES (?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([
        $_POST['patient_id'], $_POST['date_rdv'], $_POST['heure_rdv'], $_POST['motif']
    ]);
    header("Location: liste_rdv.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

    <div class="container">
        <h2 class="mt-3">Prendre un nouveau rendez-vous</h2>

        <!-- Formulaire RDV en grille simple -->
        <form method="POST" class="mt-3">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <select name="patient_id" class="form-select" required>
                        <?php foreach($patients as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date_rdv" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Heure</label>
                    <input type="time" name="heure_rdv" class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Motif</label>
                    <textarea name="motif" class="form-control" placeholder="Ex: Consultation de suivi, Fièvre..."></textarea>
                </div>

                <div class="col-12">
                    <button type="submit" name="reserver" class="btn btn-success"><i class="fa-solid fa-calendar-plus me-2"></i>Enregistrer le RDV</button>
                    <a href="liste_rdv.php" class="btn btn-secondary ms-2"><i class="fa-solid fa-arrow-left me-2"></i>Annuler</a>
                </div>
            </div>
        </form>
    </div>

<?php include 'includes/footer.php'; ?>