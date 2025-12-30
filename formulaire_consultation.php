<?php
// Suppression du var_dump pour éviter les problèmes d'affichage
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

// 1. Initialisation des variables pour éviter les erreurs "Undefined variable"
$id_du_patient = isset($_GET['patient_id']) ? $_GET['patient_id'] : null;
$rdv_id = isset($_GET['rdv_id']) ? $_GET['rdv_id'] : '';
$patient = null;
$liste_meds = [];

// 2. Vérification et récupération du patient
if ($id_du_patient) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
        $stmt->execute([$id_du_patient]);
        $patient = $stmt->fetch();
    } catch (PDOException $e) {
        die("Erreur SQL Patient : " . $e->getMessage());
    }
}

// 3. Si le patient n'existe pas, on arrête proprement au lieu de planter
if (!$patient) {
    die("Erreur : Patient introuvable ou ID non spécifié.");
}

// 4. Récupération des médicaments APRES s'être assuré que la DB est là
try {
    $medicaments = $pdo->query("SELECT * FROM medicaments");
    $liste_meds = $medicaments->fetchAll();
} catch (PDOException $e) {
    // On ne bloque pas tout le formulaire si c'est juste la pharmacie qui a un souci
    $liste_meds = [];
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h2 class="mt-3">Consultation pour : <?= htmlspecialchars($patient['nom'] . ' ' . $patient['prenom']) ?></h2>

    <form action="enregistrer_consultation.php" method="POST" class="mt-4">
        <input type="hidden" name="patient_id" value="<?= htmlspecialchars($id_du_patient); ?>">
        <input type="hidden" name="rdv_id" value="<?= htmlspecialchars($rdv_id); ?>">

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
                <label class="form-label">Ordonnance (Détails libres)</label>
                <textarea name="ordonnance" rows="2" class="form-control"></textarea>
            </div>

            <div class="col-12">
                <div class="card mt-3 border-info">
                    <div class="card-header bg-info text-white">Prescription & Facturation (Stock)</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-5">
                                <label class="form-label">Médicament</label>
                                <select name="med_id[]" class="form-select">
                                    <option value="">-- Choisir un médicament --</option>
                                    <?php foreach ($liste_meds as $m): ?>
                                        <option value="<?= $m['id'] ?>">
                                            <?= htmlspecialchars($m['nom_medicament']) ?> (<?= $m['prix_unitaire'] ?> FCFA - Stock: <?= $m['quantite_stock'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Quantité</label>
                                <input type="number" name="qte[]" class="form-control" value="1" min="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Posologie</label>
                                <input type="text" name="posologie[]" class="form-control" placeholder="ex: 1 mat / 1 soir">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-4">
                <button type="submit" name="valider_consultation" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer la consultation
                </button>
                <a href="listes_patients.php" class="btn btn-secondary ms-2">Retour</a>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>