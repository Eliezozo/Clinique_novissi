<?php
session_start();
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

// On récupère les RDV avec les noms des patients grâce à une JOINTURE (JOIN)
// $sql = "SELECT r.*, p.nom, p.prenom 
//         FROM rendez_vous r 
//         JOIN patients p ON r.patient_id = p.id 
//         ORDER BY r.date_rdv ASC, r.heure_rdv ASC";
// $rdvs = $pdo->query($sql)->fetchAll();

$sql = "SELECT r.id AS rdv_id, r.date_rdv, r.heure_rdv, r.motif, r.statut, p.id AS patient_id, p.nom, p.prenom 
        FROM rendez_vous r 
        JOIN patients p ON r.patient_id = p.id 
        ORDER BY r.date_rdv DESC";
$rdvs = $pdo->query($sql)->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mt-3">
        <h2>Planning des Rendez-vous</h2>
        <a href="ajouter_rdv.php" class="btn btn-success"><i class="fa-solid fa-calendar-plus me-2"></i>Nouveau RDV</a>
    </div>

    <div class="table-responsive mt-3">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date & Heure</th>
                    <th>Patient</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
            <tbody>
                <?php foreach ($rdvs as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['date_rdv']) ?> à <?= htmlspecialchars($r['heure_rdv']) ?></td>
                        <td><?= htmlspecialchars($r['nom'] . ' ' . $r['prenom']) ?></td>
                        <td><?= htmlspecialchars($r['motif']) ?></td>
                        <td><strong class="text-warning"><?= htmlspecialchars($r['statut']) ?></strong></td>
                        <td>
                            <a href="formulaire_consultation.php?patient_id=<?= $r['patient_id'] ?>&rdv_id=<?= $r['rdv_id'] ?>" class="btn btn-success">
                                <i class="fa-solid fa-stethoscope me-1"></i> Consulter
                            </a>
                        </td>
                        <td>
                            <a href="supprimer.php?type=rdv&id=<?= $r['rdv_id'] ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Voulez-vous vraiment supprimer ce rendez-vous ?');">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>