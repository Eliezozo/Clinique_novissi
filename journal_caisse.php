<?php
session_start();
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

$date_filtre = isset($_GET['date_journal']) ? $_GET['date_journal'] : date('Y-m-d');

$sql = "SELECT f.*, p.nom, p.prenom 
        FROM factures f 
        JOIN patients p ON f.patient_id = p.id 
        WHERE DATE(f.date_facture) = ? 
        ORDER BY f.date_facture DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$date_filtre]);
$recettes = $stmt->fetchAll();

$total_jour = 0;
foreach($recettes as $r) {
    $total_jour += $r['montant_total'];
}
?>

<?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mt-3">
            <h2>Journal de Caisse</h2>
            <form method="GET" class="d-flex align-items-center">
                <label class="me-2">Date</label>
                <input type="date" name="date_journal" value="<?= htmlspecialchars($date_filtre) ?>" class="form-control me-2">
                <button type="submit" class="btn btn-primary"><i class=" me-2"></i>Afficher</button>
            </form>
        </div>

        <div class="mt-3">
            <div class="bg-success text-white p-3 rounded">Total Encaissé : <?= number_format($total_jour, 0, ',', ' ') ?> FCFA</div>
        </div>

        <div class="table-responsive mt-3">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Heure</th>
                        <th>Patient</th>
                        <th>Montant</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($recettes)): ?>
                        <tr><td colspan="4" class="text-center">Aucune recette pour cette date.</td></tr>
                    <?php else: ?>
                        <?php foreach($recettes as $r): ?>
                        <tr>
                            <td><?= date('H:i', strtotime($r['date_facture'])) ?></td>
                            <td><?= htmlspecialchars($r['nom'] . ' ' . $r['prenom']) ?></td>
                            <td><?= number_format($r['montant_total'], 0, ',', ' ') ?> FCFA</td>
                            <td><span class="text-success">Payé </span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <a href="index.php" class="btn btn-outline-secondary">Retour au Dashboard</a>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>