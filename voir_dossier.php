<?php
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

$id_patient = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmtP = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmtP->execute([$id_patient]);
$patient = $stmtP->fetch();

$stmtC = $pdo->prepare("SELECT * FROM consultations WHERE patient_id = ? ORDER BY date_consultation DESC");
$stmtC->execute([$id_patient]);
$consultations = $stmtC->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mt-3">
        <h2>Dossier Médical : <?= htmlspecialchars($patient['nom'] . ' ' . $patient['prenom']) ?></h2>
        <a href="listes_patients.php" class="btn btn-outline-secondary">Retour à la liste</a>
    </div>

    <hr>

    <?php if (empty($consultations)): ?>
        <div class="alert alert-info mt-3">Aucune consultation enregistrée pour ce patient.</div>
    <?php else: ?>
        <div class="mt-3">
            <?php foreach ($consultations as $c): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Date : <?= htmlspecialchars($c['date_consultation']) ?></h6>
                        <p><strong>Constantes :</strong> <?= htmlspecialchars($c['poids']) ?> kg | Tension : <?= htmlspecialchars($c['tension']) ?></p>
                        <p><strong>Diagnostic :</strong><br> <?= nl2br(htmlspecialchars($c['diagnostic'])) ?></p>
                        <p><strong>Ordonnance :</strong><br> <?= nl2br(htmlspecialchars($c['ordonnance'])) ?></p>
                    </div>

                    <a href="ordonnance.php?id=<?= $c['id'] ?>&patient_id=<?= $id_patient ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="fa fa-print"></i> Imprimer Ordonnance
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>