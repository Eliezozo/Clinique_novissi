<?php
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

// 1. On récupère l'ID de la consultation depuis l'URL
$id_cons = isset($_GET['id_cons']) ? $_GET['id_cons'] : (isset($_GET['id']) ? $_GET['id'] : null);

if (!$id_cons) {
    die("Erreur : ID de consultation manquant.");
}

try {
    // 2. Requête avec JOIN pour récupérer le NOM et le PRIX depuis la table medicaments
    // On utilise 'nom' et 'prix' car ce sont les noms vus dans ton formulaire_consultation.php
    $query = "SELECT 
                df.quantite, 
                m.nom_medicament, 
                m.prix_unitaire 
              FROM details_facture df
              JOIN medicaments m ON df.medicament_id = m.id
              WHERE df.consultation_id = ?";

    $stmt = $pdo->prepare($query);
    $stmt->execute([$id_cons]);
    $lignes = $stmt->fetchAll();

    // 3. Récupérer aussi les infos du patient pour l'entête
    $stmt_p = $pdo->prepare("SELECT p.* FROM patients p 
                             JOIN consultations c ON c.patient_id = p.id 
                             WHERE c.id = ?");
    $stmt_p->execute([$id_cons]);
    $patient = $stmt_p->fetch();
} catch (PDOException $e) {
    // Si la requête JOIN échoue, on affiche l'erreur SQL précise
    die("Erreur SQL détaillée : " . $e->getMessage());
}

include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white text-center">
            <h3>FACTURE DE CONSULTATION</h3>
        </div>
        <div class="card-body">
            <h5>Patient : <?= htmlspecialchars($patient['nom'] . ' ' . $patient['prenom']) ?></h5>
            <hr>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Désignation (Médicament)</th>
                        <th>Quantité</th>
                        <th>Prix Unitaire</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $frais_consultation = 5000; // Change le montant ici
                    $total_general = $frais_consultation;
                    ?>
                    <tr>
                        <td>Frais de consultation / Acte médical</td>
                        <td class="text-center">1</td>
                        <td class="text-end"><?= number_format($frais_consultation, 0, ',', ' ') ?> FCFA</td>
                        <td class="text-end"><?= number_format($frais_consultation, 0, ',', ' ') ?> FCFA</td>
                    </tr>

                    <?php foreach ($lignes as $l):
                        $total_ligne = $l['quantite'] * $l['prix_unitaire'];
                        $total_general += $total_ligne;
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($l['nom_medicament']) ?></td>
                            <td class="text-center"><?= $l['quantite'] ?></td>
                            <td class="text-end"><?= number_format($l['prix_unitaire'], 0, ',', ' ') ?> FCFA</td>
                            <td class="text-end"><?= number_format($total_ligne, 0, ',', ' ') ?> FCFA</td>
                        </tr>
                        <tr>
                            <td></td>
                        </tr>
                        <tr>
                            <td><strong>Prix total à payer</strong></td>
                            <td></td>
                            <td></td>
                            <td class="text-end"><strong><?= number_format($total_ligne + $frais_consultation, 0, ',', ' ') ?> FCFA</strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer text-center">
            <button onclick="window.print()" class="btn btn-success">Imprimer la facture</button>
            <a href="listes_patients.php" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>