<?php
// enregistrer_consultation.php
// Traitement de l'enregistrement d'une consultation
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

if (isset($_POST['valider_consultation'])) {
    // Récupération des données envoyées par le formulaire
    $patient_id = $_POST['patient_id'];
    $poids = $_POST['poids'];
    $tension = $_POST['tension'];
    $diagnostic = $_POST['diagnostic'];
    $ordonnance = $_POST['ordonnance'];

    try {
        // Préparation et insertion de la consultation
        $sql = "INSERT INTO consultations (patient_id, poids, tension, diagnostic, ordonnance) 
                VALUES (:p_id, :poids, :tension, :diag, :ord)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':p_id'    => $patient_id,
            ':poids'   => $poids,
            ':tension' => $tension,
            ':diag'    => $diagnostic,
            ':ord'     => $ordonnance
        ]);

        // Mise à jour d'un RDV en "Effectué" si présent
        // $updateRdv = $pdo->prepare("UPDATE rendez_vous SET statut = 'Effectué' WHERE patient_id = ? AND statut = 'En attente' LIMIT 1");
        // $updateRdv->execute([$patient_id]);

        // Mettre à jour le rendez-vous correspondant
        if (!empty($_POST['rdv_id'])) {
            $rdv_id = $_POST['rdv_id'];
            $update = $pdo->prepare("UPDATE rendez_vous SET statut = 'Effectué' WHERE id = ?");
            $update->execute([$rdv_id]);
        }

        // Affichage d'un message de confirmation via une page stylée
        $success = true;
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}

?>

<?php include 'includes/header.php'; ?>

<div class="container mt-4">
    <?php if (!empty($success)): ?>
        <div class="alert alert-success">Consultation enregistrée avec succès</div>
        <a href="listes_patients.php" class="btn btn-primary"><i class="fa-solid fa-users me-2"></i>Retour à la liste des patients</a>
    <?php elseif (!empty($error)): ?>
        <div class="alert alert-danger">Erreur lors de l'enregistrement : <?= htmlspecialchars($error) ?></div>
        <a href="javascript:history.back()" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Retour</a>
    <?php else: ?>
        <div class="alert alert-warning">Aucune donnée reçue.</div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>