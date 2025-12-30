<?php
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

// Gestion de la recherche
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $sql = "SELECT * FROM patients WHERE nom LIKE :s OR prenom LIKE :s ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':s' => "%$search%"]);
} else {
    $sql = "SELECT * FROM patients ORDER BY id DESC";
    $stmt = $pdo->query($sql);
}
$patients = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mt-3">Liste des patients</h2>
        <a href="ajouter_patient.php" class="btn btn-success mt-3"><i class="fa-solid fa-user-plus me-2"></i>Ajouter</a>
    </div>

    <?php if (isset($_GET['valider']) && $_GET['valider'] == 1): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>Le patient a été enregistré avec succès.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Rechercher un nom..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Rechercher</button>
            <a class="btn btn-outline-secondary" href="listes_patients.php"><i class="fa-solid fa-arrows-rotate"></i> Réinitialiser</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>Naissance</th>
                    <th>Sexe</th>
                    <th>Groupe sanguin</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>

                <?php foreach ($patients as $index => $patient): ?>
                    <tr>
                        <td><?= $index ?></td>
                        <td><?= htmlspecialchars($patient['nom']) ?></td>
                        <td><?= htmlspecialchars($patient['prenom']) ?></td>
                        <td><?= htmlspecialchars($patient['telephone']) ?></td>
                        <td><?= htmlspecialchars($patient['adresse']) ?></td>
                        <td><?= htmlspecialchars($patient['date_naissance']) ?></td>
                        <td><?= htmlspecialchars($patient['sexe']) ?></td>
                        <td><?= htmlspecialchars($patient['groupe_sanguin']) ?></td>

                        <td class="text-center">
                            <a href="formulaire_consultation.php?patient_id=<?= $patient['id'] ?>&rdv_id=<?= $patient['id'] ?>" class="btn btn-success">
                                consultation
                            </a>
                            <a href="voir_dossier.php?id=<?= $patient['id'] ?>" class="btn btn-sm btn-outline-secondary me-1" title="Voir dossier"><i class="fa-solid fa-file-medical"></i></a>
                            <a href="modifier_patient.php?id=<?= $patient['id'] ?>" class="btn btn-sm btn-outline-warning me-1" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                            <?php
                            $stmtFacture = $pdo->prepare("SELECT id FROM consultations WHERE patient_id = ? ORDER BY id DESC LIMIT 1");
                            $stmtFacture->execute([$patient['id']]);
                            $derniere_cons = $stmtFacture->fetch();
                            if ($derniere_cons): ?>
                                <a href="generer_facture.php?id_cons=<?= $derniere_cons['id'] ?>" class="btn btn-sm btn-outline-success" title="Facturer"><i class="fa-solid fa-money-bill-wave"></i></a>
                            <?php endif; ?>
                            <a href="supprimer.php?type=patient&id=<?= $patient['id'] ?>"
                                class="btn btn-danger btn-sm ms-1"
                                onclick="return confirm('Attention : cela supprimera aussi tout l\'historique de ce patient. Continuer ?');">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>