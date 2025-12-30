<?php
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

// On récupère l'ID envoyé par l'URL
$id_du_patient = isset($_GET['patient_id']) ? $_GET['patient_id'] : null;

if ($id_du_patient) {
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
    $stmt->execute([$id_du_patient]);
    $patient = $stmt->fetch();
}

if (!$patient) {
    die("Erreur : Patient introuvable.");
}
?>



<?php include 'includes/header.php'; ?>

<div class="container">
    <h2 class="mt-3">Consultation pour : <?= htmlspecialchars($patient['nom'] . ' ' . $patient['prenom']) ?></h2>

    <form action="enregistrer_consultation.php" method="POST" class="mt-4">

        <input type="hidden" name="patient_id" value="<?= $id_du_patient; ?>">

        <input type="hidden" name="rdv_id" value="<?php echo isset($_GET['rdv_id']) ? $_GET['rdv_id'] : ''; ?>">

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tension Artérielle</label>
                <input type="text" name="tension" class="form-control" placeholder="ex: 12/8">
            </div>

            <div class="col-md-6">
                <label class="form-label">Poids (kg)</label>
                <input type="number" step="0.1" name="poids" class="form-control" required>
            </div>

            <div class="col-12">
                <label class="form-label">Diagnostic</label>
                <textarea name="diagnostic" rows="4" class="form-control" required></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Ordonnance</label>
                <textarea name="ordonnance" rows="4" class="form-control" required></textarea>
            </div>

            <div class="col-12">
                <button type="submit" name="valider_consultation" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer la consultation</button>
                <a href="listes_patients.php" class="btn btn-secondary ms-2">Retour</a>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>