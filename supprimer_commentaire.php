<?php
session_start();
require_once "param.inc.php";
require_once "src/Membres/Administrer.php";

if (!isset($_SESSION['id_membre'])) {
    header("Location: connexion.php");
    exit;
}

$idCom  = isset($_POST['id_commentaire']) ? (int) $_POST['id_commentaire'] : 0;
$idUser = (int) $_SESSION['id_membre'];

if ($idCom > 0) {
    $admin = new Membres\Administrer(MYHOST, MYDB, MYUSER, MYPASS);
    $admin->supprimerCommentaire($idCom, $idUser);
}

header("Location: profil.php");
exit;