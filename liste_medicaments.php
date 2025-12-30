<?php
session_start();
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

$medicaments = $pdo->query("SELECT * FROM medicaments")->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mt-3">
        <h2>Gestion de la Pharmacie</h2>
        <a href="gestion_stock.php" class="btn btn-outline-primary"><i class="fa-solid fa-boxes me-2"></i>Gérer le stock</a>
    </div>

    <div class="table-responsive mt-3">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>Médicament</th>
                    <th>Stock restant</th>
                    <th>Prix (FCFA)</th>
                    <th>État</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($medicaments as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['nom_medicament']) ?></td>
                        <td><?= htmlspecialchars($m['quantite_stock']) ?></td>
                        <td><?= htmlspecialchars($m['prix_unitaire']) ?></td>
                        <td>
                            <?php if ($m['quantite_stock'] < 5): ?>
                                <span class="text-danger">Stock Critique</span>
                            <?php else: ?>
                                <span class="text-success">Disponible</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="supprimer.php?type=medicament&id=<?= $m['id'] ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Supprimer ce médicament du stock ?');">
                                <i class="fa fa-trash"></i>
                            </a>
                            <a href="supprimer.php?type=medicament&id=<?= $m['id'] ?>" class="btn btn-danger">
                                Supprimer sans confirmation
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>