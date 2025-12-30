<?php
require_once __DIR__ . '/includes/sécuritecode.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include "config/db.php";

$countP = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$countC = $pdo->query("SELECT COUNT(*) FROM consultations WHERE DATE(date_consultation) = CURDATE()")->fetchColumn();
// $revenu_jour = $pdo->query("SELECT SUM(montant_total) FROM factures WHERE DATE(date_facture) = CURDATE()")->fetchColumn();
// $revenu_jour = $revenu_jour ? $revenu_jour : 0;
?>

<?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="row">
            <div class="col-12 mt-3 d-flex justify-content-between align-items-center">
                <h1>Tableau de bord</h1>
                <div class="fs-2">Bienvenue, <strong><?= htmlspecialchars($_SESSION['nom'] ?? '') ?></strong></div>
            </div>
        </div>

        <div class="row mt-4 g-3">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="card-subtitle mb-2 text-muted">Total Patients</h6>
                        <h3 class="card-title"><?= $countP ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="card-subtitle mb-2 text-muted">Consultations du jour</h6>
                        <h3 class="card-title"><?= $countC ?></h3>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="card-subtitle mb-2 text-muted">Revenus du jour</h6>
                        <h3 class="card-title text-warning"><?= number_format($revenu_jour, 0, ',', ' ') ?> FCFA</h3>
                        <a href="journal_caisse.php" class="small"><i class="fa-solid fa-money-bill-wave me-2"></i>Voir le détail</a>
                    </div>
                </div>
            </div> -->
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <h4>Raccourcis rapides</h4>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="ajouter_patient.php" class="btn btn-outline-primary"><i class="fa-solid fa-user-plus me-2"></i>Ajouter un patient</a>
                    <a href="listes_patients.php" class="btn btn-outline-secondary"><i class="fa-solid fa-users me-2"></i>Liste des patients</a>
                    <a href="liste_rdv.php" class="btn btn-outline-secondary"><i class="fa-solid fa-calendar-check me-2"></i>Rendez-vous</a>
                </div>
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>