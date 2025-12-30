<?php
// gestion_stock.php
// Page d'entrée de stock et création de nouveaux produits
session_start();
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

// Traitement du formulaire de stock
if (isset($_POST['valider'])) {
    $id_med = $_POST['id_medicament']; // 'nouveau' pour création
    $quantite = (int) $_POST['quantite'];

    if ($id_med == 'nouveau') {
        // Création d'un nouveau médicament
        $sql = "INSERT INTO medicaments (nom_medicament, quantite_stock, prix_unitaire) VALUES (?, ?, ?)";
        $pdo->prepare($sql)->execute([$_POST['nom'], $quantite, $_POST['prix']]);
    } else {
        // Ajout de quantité au stock existant
        $sql = "UPDATE medicaments SET quantite_stock = quantite_stock + ? WHERE id = ?";
        $pdo->prepare($sql)->execute([$quantite, $id_med]);
    }
    header("Location: liste_medicaments.php");
    exit;
}

$meds = $pdo->query("SELECT * FROM medicaments")->fetchAll();
?>

<?php include 'includes/header.php'; ?>

    <div class="container">
        <h2 class="mt-3">Entrée de stock / Nouveau produit</h2>

        <!-- JS pour basculer l'affichage des champs "nouveau" -->
        <script>
            function checkMed() {
                var select = document.getElementById('id_med');
                var champsNouveau = document.getElementById('champs_nouveau');
                champsNouveau.style.display = (select.value == 'nouveau') ? 'block' : 'none';
            }
        </script>

        <form method="POST" class="mt-3">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Médicament</label>
                    <select name="id_medicament" id="id_med" onchange="checkMed()" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <option value="nouveau">+ NOUVEAU MÉDICAMENT</option>
                        <?php foreach($meds as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nom_medicament']) ?> (Stock: <?= $m['quantite_stock'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6" id="champs_nouveau" style="display:none;">
                    <label class="form-label">Nom du nouveau produit</label>
                    <input type="text" name="nom" class="form-control" placeholder="Nom du nouveau produit">
                    <label class="form-label mt-2">Prix de vente</label>
                    <input type="number" step="0.01" name="prix" class="form-control" placeholder="Prix de vente">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Quantité reçue</label>
                    <input type="number" name="quantite" min="1" class="form-control" required>
                </div>

                <div class="col-12">
                    <button type="submit" name="valider" class="btn btn-success"><i class="fa-solid fa-upload me-2"></i>Enregistrer l'entrée</button>
                    <a href="liste_medicaments.php" class="btn btn-secondary ms-2"><i class="fa-solid fa-arrow-left me-2"></i>Retour</a>
                </div>
            </div>
        </form>
    </div>

<?php include 'includes/footer.php'; ?>