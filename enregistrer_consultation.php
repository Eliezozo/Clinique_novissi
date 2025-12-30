<?php
// enregistrer_consultation.php
// Traitement de l'enregistrement d'une consultation
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

if (isset($_POST['valider_consultation'])) {
    $patient_id = $_POST['patient_id'];
    $poids = $_POST['poids'];
    $tension = $_POST['tension'];
    $diagnostic = $_POST['diagnostic'];
    $ordonnance = $_POST['ordonnance'];

    try {
        $pdo->beginTransaction(); // Sécurité : Tout passe ou rien ne passe

        // 1. Insertion de la consultation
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
        $last_cons_id = $pdo->lastInsertId();

        // 2. CRÉATION DE LA FACTURE (Obligatoire pour ta contrainte SQL)
        // On suppose que ta table factures a au moins 'patient_id' ou 'date_facture'
        $sql_facture = "INSERT INTO factures (patient_id, date_facture, montant_total) VALUES (?, NOW(), 0)";
        $stmt_f = $pdo->prepare($sql_facture);
        $stmt_f->execute([$patient_id]);
        $last_facture_id = $pdo->lastInsertId();

        // 3. Insertion dans details_facture
        if (!empty($_POST['med_id'])) {
            // Ici, j'utilise SEULEMENT les colonnes que tu as (id, consultation_id, medicament_id, facture_id, quantite)
            $sql_details = "INSERT INTO details_facture (consultation_id, medicament_id, facture_id, quantite) VALUES (?, ?, ?, ?)";
            $stmt_details = $pdo->prepare($sql_details);

            foreach ($_POST['med_id'] as $key => $med_id) {
                if (!empty($med_id)) {
                    $qte_demandee = $_POST['qte'][$key];

                    // Insertion simple
                    $stmt_details->execute([
                        $last_cons_id, 
                        $med_id, 
                        $last_facture_id, 
                        $qte_demandee
                    ]);

                    // Mise à jour du stock
                    $update_stock = $pdo->prepare("UPDATE medicaments SET quantite_stock = quantite_stock - ? WHERE id = ?");
                    $update_stock->execute([$qte_demandee, $med_id]);
                }
            }
        }

        // 4. Mise à jour du rendez-vous
        if (!empty($_POST['rdv_id'])) {
            $update = $pdo->prepare("UPDATE rendez_vous SET statut = 'Effectué' WHERE id = ?");
            $update->execute([$_POST['rdv_id']]);
        }

        $pdo->commit(); // On valide tout
        $success = true;

    } catch (PDOException $e) {
        $pdo->rollBack(); // En cas d'erreur, on annule tout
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