<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once __DIR__ . '/includes/sécuritecode.php';
include 'config/db.php';

if (isset($_GET['type']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $type = $_GET['type'];

    try {
        if ($type == 'patient') {
            $sql = "DELETE FROM patients WHERE id = ?";
            $redirect = "listes_patients.php";
        } 
        elseif ($type == 'medicament') {
            $sql = "DELETE FROM medicaments WHERE id = ?";
            $redirect = "liste_medicaments.php";
        }
        elseif ($type == 'rdv') {
            $sql = "DELETE FROM rendez_vous WHERE id = ?";
            $redirect = "liste_rdv.php";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        header("Location: " . $redirect . "?msg=deleted");
    } catch (PDOException $e) {
        // Erreur si le patient a des consultations liées (intégrité)
        header("Location: " . $redirect . "?error=impossible_car_lie");
    }
}