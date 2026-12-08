<?php
require_once "param.inc.php";
require_once "src/Membres/Administrer.php";
session_start();

if (!isset($_SESSION['id_membre'])) {
    header("Location: connexion.php");
    exit;
}

$admin = new Membres\Administrer(MYHOST, MYDB, MYUSER, MYPASS);

$id = intval($_SESSION['id_membre']);

try {
    $admin->supprimerProfil($id);
    session_destroy();
    header("Location: index.php?msg=compte_supprime");
    exit;
} catch (Exception $e) {
    echo "Erreur lors de la suppression : " . $e->getMessage();
}