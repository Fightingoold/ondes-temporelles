<?php
session_start();
require_once "param.inc.php";
require_once "src/Membres/Administrer.php";

header('Content-Type: application/json');

$idUser = isset($_SESSION['id_membre']) ? (int) $_SESSION['id_membre'] : 0;
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$idRadio = isset($_POST['id_radio']) ? (int) $_POST['id_radio'] : (isset($_GET['id_radio']) ? (int) $_GET['id_radio'] : 0);

$admin = new Membres\Administrer(MYHOST, MYDB, MYUSER, MYPASS);

try {
    switch ($action) {
        case 'get_data':
            echo json_encode([
                'commentaires' => $admin->obtenirCommentaires($idRadio),
                'total_likes' => $admin->compterLikes($idRadio),
                'a_like' => $idUser > 0 ? $admin->aLike($idUser, $idRadio) : false,
            ]);
            break;

        case 'toggle_like':
            if ($idUser === 0) {
                http_response_code(401);
                echo json_encode(['error' => 'Vous devez être connecté pour aimer une radio.']);
                exit;
            }
            $result = $admin->toggleLike($idUser, $idRadio);
            $result['total'] = $admin->compterLikes($idRadio);
            echo json_encode($result);
            break;

        case 'ajouter_commentaire':
            if ($idUser === 0) {
                http_response_code(401);
                echo json_encode(['error' => 'Vous devez être connecté pour commenter.']);
                exit;
            }
            $contenu = $_POST['contenu'] ?? '';
            $id = $admin->ajouterCommentaire($idUser, $idRadio, $contenu);
            echo json_encode([
                'success' => true,
                'id_commentaire' => $id,
                'pseudo' => htmlspecialchars($_SESSION['pseudo']),
                'photo_profil' => $_SESSION['photo_profil'] ?? null, // CORRECTION PHOTO DE PROFIL
                'contenu' => htmlspecialchars(trim($contenu)),
                'date_creation' => date('Y-m-d H:i:s'),
            ]);
            break;

        case 'supprimer_commentaire':
            if ($idUser === 0) {
                http_response_code(401);
                echo json_encode(['error' => 'Action non autorisée.']);
                exit;
            }
            $idCom = (int) ($_POST['id_commentaire'] ?? 0);
            $admin->supprimerCommentaire($idCom, $idUser);
            echo json_encode(['success' => true]);
            break;

        case 'search_styles':
            echo json_encode($admin->obtenirTousLesStylesEtEpoques());
            break;

        default:
            http_response_code(400);
            echo json_encode(['error' => 'Action inconnue.']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}