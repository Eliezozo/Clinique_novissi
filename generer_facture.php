<?php
// generer_facture.php
// Page de génération et d'enregistrement d'une facture pour une consultation
session_start();
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

$id_consultation = isset($_GET['id_cons']) ? intval($_GET['id_cons']) : 0;

// Récupération des informations de la consultation et du patient
// $sql = "SELECT c.*, p.nom, p.prenom FROM consultations c 
//         JOIN patients p ON c.patient_id = p.id 
//         WHERE c.id = ?";
// $stmt = $pdo->prepare($sql);
// $stmt->execute([$id_consultation]);
// $cons = $stmt->fetch();

// Assure-toi de bien sélectionner patient_id
// // Cette requête marche TOUJOURS, même sans médicaments
// $sql_cons = "SELECT c.*, p.nom, p.prenom 
//              FROM consultations c 
//              JOIN patients p ON c.patient_id = p.id 
//              WHERE c.id = :id_cons";
// $stmt = $pdo->prepare($sql_cons);
// $stmt->execute([':id_cons' => $_GET['id_cons']]);
// $consultation = $stmt->fetch();

// // On cherche les médicaments associés à cette consultation
// $sql_meds = "SELECT m.nom, df.prix_unitaire, df.quantite 
//              FROM details_facture df
//              JOIN medicaments m ON df.medicament_id = m.id
//              WHERE df.consultation_id = :id_cons";
// $stmt_meds = $pdo->prepare($sql_meds);
// $stmt_meds->execute([':id_cons' => $_GET['id_cons']]);
// $liste_medicaments = $stmt_meds->fetchAll();

$sql = "SELECT c.id, c.patient_id, p.nom, p.prenom 
        FROM consultations c 
        JOIN patients p ON c.patient_id = p.id 
        WHERE c.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_GET['id_cons']]);
$cons = $stmt->fetch();

// Prix (pour l'exemple on garde une valeur fixe)
$prix_consultation = 5000; // Exemple : 5000 FCFA

// Traitement du paiement
if (isset($_POST['valider_paiement'])) {
    $total = $_POST['total'];
    $sql_facture = "INSERT INTO factures (patient_id, consultation_id, montant_total, statut) VALUES (?, ?, ?, 'Payée')";
    $pdo->prepare($sql_facture)->execute([$cons['patient_id'], $id_consultation, $total]);
    header("Location: listes_patients.php?msg=Payé");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <!-- En-tête de la facture -->
    <div class="row mt-3">
        <div class="col-md-8">
            <h3>Reçu de paiement</h3>
            <p>Patient : <?= htmlspecialchars($cons['nom'] . ' ' . $cons['prenom']) ?></p>
            <p>Date : <?= date('d/m/Y') ?></p>
        </div>
    </div>

    <!-- Détails des lignes de facturation -->
    <!-- <div class="row mt-3">
        <div class="col-md-6">
            <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between">Frais de consultation <span><?= number_format($prix_consultation, 0, ',', ' ') ?> FCFA</span></li>
                <li class="list-group-item d-flex justify-content-between fw-bold">TOTAL À PAYER <span><?= number_format($prix_consultation, 0, ',', ' ') ?> FCFA</span></li>
            </ul>
        </div>
    </div> -->

    <!-- Formulaire de validation du paiement -->
    <form action="valider_paiement.php" method="POST" class="p-4 border rounded bg-light">
        <h4>Détails du règlement</h4>

        <input type="hidden" name="patient_id" value="<?= $cons['patient_id'] ?>">
        <input type="hidden" name="consultation_id" value="<?= $cons['id'] ?>">

        <div class="mb-3">
            <label>Frais de consultation : <strong>5000 FCFA</strong></label>
        </div>

        <div class="mb-3">
            <label class="form-label">Ajouter un médicament vendu :</label>
            <select name="medicament_id" class="form-select">
                <option value="">-- Choisir le médicament --</option>
                <?php
                $liste = $pdo->query("SELECT * FROM medicaments WHERE quantite_stock > 0")->fetchAll();
                foreach ($liste as $m): ?>
                    <option value="<?= $m['id'] ?>">
                        <?= $m['nom_medicament'] ?> (<?= $m['prix_unitaire'] ?> F | Stock: <?= $m['quantite_stock'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantité :</label>
            <input type="number" name="quantite" value="1" min="0" class="form-control">
        </div>

        <!-- <h1>Facture N° <?= $consultation['id'] ?></h1>
        <p>Patient : <?= $consultation['nom'] ?></p>

        <table class="table">
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th>Prix</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Frais de consultation</td>
                    <td>5000 FCFA</td>
                </tr>

                <?php foreach ($liste_medicaments as $m): ?>
                    <tr>
                        <td><?= $m['nom'] ?></td>
                        <td><?= $m['prix_unitaire'] ?> FCFA</td>
                    </tr>
                <?php endforeach; ?>
            </tbody> -->
        </table>

        <button type="submit" name="valider_facture" class="btn btn-primary w-100">
            Encaisser et mettre à jour le stock
        </button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>