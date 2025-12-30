<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';


if (isset($_POST['valider_facture'])) {
    $patient_id = $_POST['patient_id'];
    $cons_id = $_POST['consultation_id'];
    $frais_consultation = 5000; // Ton tarif de base
    
    // 1. Récupérer les infos du médicament sélectionné
    $med_id = $_POST['medicament_id'];
    $quantite_vendue = $_POST['quantite'];

    // On récupère le prix du médicament pour le calcul total
    $stmt = $pdo->prepare("SELECT prix_unitaire, quantite_stock FROM medicaments WHERE id = ?");
    $stmt->execute([$med_id]);
    $med = $stmt->fetch();

    if ($med && $med['quantite_stock'] >= $quantite_vendue) {
        $montant_med = $med['prix_unitaire'] * $quantite_vendue;
        $total_final = $frais_consultation + $montant_med;

        // 2. ENREGISTRER LA FACTURE
        $sql_facture = "INSERT INTO factures (patient_id, consultation_id, montant_total, statut) VALUES (?, ?, ?, 'Payée')";
        $pdo->prepare($sql_facture)->execute([$patient_id, $cons_id, $total_final]);
        $facture_id = $pdo->lastInsertId();

        // 3. SOUSTRAIRE DU STOCK (Le point crucial !)
        $sql_stock = "UPDATE medicaments SET quantite_stock = quantite_stock - ? WHERE id = ?";
        $pdo->prepare($sql_stock)->execute([$quantite_vendue, $med_id]);

        // 4. (Optionnel) Garder une trace du détail
        $sql_detail = "INSERT INTO details_facture (facture_id, medicament_id, quantite) VALUES (?, ?, ?)";
        $pdo->prepare($sql_detail)->execute([$facture_id, $med_id, $quantite_vendue]);

        header("Location: journal_caisse.php?msg=success");
    } else {
        echo "Erreur : Stock insuffisant !";
    }


}
?>