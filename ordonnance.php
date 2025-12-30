<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include 'config/db.php';

$id_cons = isset($_GET['id']) ? intval($_GET['id']) : 0;
$patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;
$data = [];

// Récupération des données (Consultation + patient depuis la consultation)
if ($patient_id) {
    $sql = "SELECT c.*, p.nom, p.prenom, p.sexe, p.date_naissance 
            FROM consultations c 
            JOIN patients p ON c.patient_id = p.id 
            WHERE c.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_cons]);
    $data = $stmt->fetch() ?: [];
}

// Si un patient_id est fourni explicitement, récupérer ses infos et les prioriser
if ($patient_id) {
    $stmtP = $pdo->prepare("SELECT nom, prenom, sexe, date_naissance FROM patients WHERE id = ?");
    $stmtP->execute([$patient_id]);
    $p = $stmtP->fetch();
    if ($p) {
        $data['nom'] = $p['nom'];
        $data['prenom'] = $p['prenom'];
        $data['sexe'] = $p['sexe'];
        $data['date_naissance'] = $p['date_naissance'];
        $data['patient_id'] = $patient_id;
    }

    // if($c){
    //     $data['diagnostic'] = $p['diagnostic'];
    // }
}

if ($id_cons) {
    $stmtC = $pdo->prepare("SELECT diagnostic,ordonnance FROM consultations WHERE patient_id = ? ORDER BY date_consultation DESC");
    $stmtC->execute([$id_cons]);
    $consultations = $stmtC->fetch();

    if ($consultations) {
        $data['diagnostic'] = $consultations['diagnostic'];
        $data['ordonnance'] = $consultations['ordonnance'];
    }
}

// Si la consultation est trouvée mais ne contient pas les infos patient (join manquant), tenter de récupérer le patient via patient_id depuis la consultation
// if (!empty($data) && empty($data['nom']) && !empty($data['patient_id'])) {
//     $stmtP2 = $pdo->prepare("SELECT nom, prenom, sexe, date_naissance FROM patients WHERE id = ?");
//     $stmtP2->execute([$data['patient_id']]);
//     $p2 = $stmtP2->fetch();
//     if ($p2) {
//         $data['nom'] = $p2['nom'];
//         $data['prenom'] = $p2['prenom'];
//         $data['sexe'] = $p2['sexe'];
//         $data['date_naissance'] = $p2['date_naissance'];
//         $data['diagnostic'] = $p2['diagnostic'];
//     }
// }

// // Dernier recours : si aucune info patient et qu'un id_cons est fourni, tenter d'extraire patient_id depuis la table consultations puis récupérer le patient
// if (empty($data['nom']) && $id_cons) {
//     $stmtCid = $pdo->prepare("SELECT patient_id FROM consultations WHERE id = ? LIMIT 1");
//     $stmtCid->execute([$id_cons]);
//     $rowCid = $stmtCid->fetch();
//     if ($rowCid && !empty($rowCid['patient_id'])) {
//         $stmtP3 = $pdo->prepare("SELECT nom, prenom, sexe, date_naissance FROM patients WHERE id = ?");
//         $stmtP3->execute([$rowCid['patient_id']]);
//         $p3 = $stmtP3->fetch();
//         if ($p3) {
//             $data['nom'] = $p3['nom'];
//             $data['prenom'] = $p3['prenom'];
//             $data['sexe'] = $p3['sexe'];
//             $data['date_naissance'] = $p3['date_naissance'];
//         }
//     }
// }
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Impression ordonnance de <?= htmlspecialchars($data['nom'] ?? '') ?></title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            padding: 50px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .info-patient {
            margin-bottom: 40px;
        }

        .prescription {
            min-height: 300px;
            font-size: 1.2em;
            line-height: 1.8;
        }

        .footer {
            margin-top: 50px;
            text-align: right;
        }

        .btn-print {
            background: #27ae60;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        /* Cacher le bouton à l'impression */
        @media print {
            .btn-print {
                display: none;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>CLINIQUE NOVISSI</h1>
        <p>Lomé, Togo | Tél: +228 00 00 00 00</p>
        <p>Service de Médecine Générale</p>
    </div>

    <div style="text-align: right;">
        Lomé, le <?= isset($data['date_consultation']) ? date('d/m/Y', strtotime($data['date_consultation'])) : date('d/m/Y') ?>
    </div>

    <div class="info-patient">
        <p><strong>PATIENT :</strong> <?= strtoupper(htmlspecialchars($data['nom'] ?? '')) ?> <?= htmlspecialchars($data['prenom'] ?? '') ?></p>
        <p><strong>ÂGE :</strong> <?= !empty($data['date_naissance']) ? (date('Y') - date('Y', strtotime($data['date_naissance']))) : '' ?> ans</p>
        <p><strong>SEXE :</strong> <?= htmlspecialchars($data['sexe'] ?? '') ?></p>
    </div>

    <h2 style="text-decoration: underline; text-align: center;">ORDONNANCE</h2>


    <div class="prescription">
        <p><strong>Diagnostic :</strong><br> <?= nl2br(htmlspecialchars($data['diagnostic'])) ?></p>
        <p><strong>Traitement prescrit :</strong><br> <?= nl2br(htmlspecialchars($data['ordonnance'])) ?></p>
    </div>

    <div class="footer">
        <p><em>Le Médecin traitant,</em></p>
        <br><br>
        <p><strong>Signature et Cachet</strong></p>
    </div>

    <center>
        <a href="#" onclick="window.print();" class="btn-print">🖨️ Imprimer l'ordonnance</a>
    </center>

</body>

</html>