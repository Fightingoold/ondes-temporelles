<?php
namespace Membres;

use PDO;
use Exception;

class Administrer
{
    private $myHost;
    private $myDb;
    private $myUser;
    private $myPass;
    private $debug;

    public function __construct($myHost = null, $myDb = null, $myUser = null, $myPass = null)
    {
        $this->myHost = $myHost;
        $this->myDb = $myDb;
        $this->myUser = $myUser;
        $this->myPass = $myPass;
        $this->debug = true;
    }

    private function getConnexion()
    {
        $pdo = new PDO("mysql:host=" . $this->myHost . ";dbname=" . $this->myDb, $this->myUser, $this->myPass);
        $pdo->query("SET NAMES utf8mb4");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }

    public function installerBaseDeDonnees()
    {
        try {
            $pdo = $this->getConnexion();
            $fichierSql = __DIR__ . "/../../donnees.sql";
            if (file_exists($fichierSql)) {
                $sql = file_get_contents($fichierSql);
                $pdo->exec($sql);
                return true;
            }
            return false;
        } catch (\Exception $e) { return false; }
    }

    public function obtenirRadiosParEpoque($idEpoque)
    {
        try {
            $pdo = $this->getConnexion();
            $sql = "SELECT R.* FROM RADIO R INNER JOIN APPARTENIR A ON R.id_radio = A.id_radio WHERE A.id_epoque = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idEpoque]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) { return []; }
    }

    public function obtenirToutesLesEpoques()
    {
        $pdo = $this->getConnexion();
        return $pdo->query("SELECT * FROM EPOQUE ORDER BY epoque ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function inscrire($pseudo, $mail, $mdp) {
        $erreursMdp = [];
        if (strlen($mdp) < 8)             $erreursMdp[] = "8 caractères minimum";
        if (!preg_match('/[0-9]/', $mdp)) $erreursMdp[] = "au moins un chiffre";
        if (!preg_match('/[A-Z]/', $mdp)) $erreursMdp[] = "au moins une majuscule";

        if (!empty($erreursMdp)) {
            throw new \Exception("Mot de passe invalide : " . implode(", ", $erreursMdp) . ".");
        }

        $pdo = $this->getConnexion();

        $stmtCheck = $pdo->prepare("SELECT 1 FROM USER WHERE mail = ?");
        $stmtCheck->execute([$mail]);
        if ($stmtCheck->fetch()) {
            throw new \Exception("Cette adresse email est déjà associée à un compte. Veuillez vous connecter.");
        }

        $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);
        $dateNow = date("Y-m-d H:i:s");

        try {
            $stmt = $pdo->prepare("INSERT INTO USER (pseudo, mail, mdp, date_consentement) VALUES (?, ?, ?, ?)");
            $stmt->execute([htmlspecialchars($pseudo), htmlspecialchars($mail), $mdpHash, $dateNow]);
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new \Exception("Cette adresse email ou ce pseudo est déjà utilisé.");
            }
            throw new \Exception("Une erreur inattendue est survenue lors de l'inscription.");
        }
    }

    public function connecter($mail, $mdp)
    {
        $pdo = $this->getConnexion();
        $stmt = $pdo->prepare("SELECT * FROM USER WHERE mail = ?");
        $stmt->execute([$mail]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($mdp, $user['mdp'])) {
            return $user;
        } else {
            throw new \Exception("Identifiants incorrects !");
        }
    }

    public function toggleLike($idUser, $idRadio)
    {
        $pdo = $this->getConnexion();
        $stmt = $pdo->prepare("SELECT 1 FROM LIKE_RADIO WHERE id_utilisateur = ? AND id_radio = ?");
        $stmt->execute([$idUser, $idRadio]);
        if ($stmt->fetch()) {
            $pdo->prepare("DELETE FROM LIKE_RADIO WHERE id_utilisateur = ? AND id_radio = ?")->execute([$idUser, $idRadio]);
            return ['liked' => false];
        } else {
            $pdo->prepare("INSERT INTO LIKE_RADIO (id_utilisateur, id_radio) VALUES (?, ?)")->execute([$idUser, $idRadio]);
            return ['liked' => true];
        }
    }

    public function compterLikes($idRadio)
    {
        $pdo  = $this->getConnexion();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM LIKE_RADIO WHERE id_radio = ?");
        $stmt->execute([$idRadio]);
        return (int) $stmt->fetchColumn();
    }

    public function aLike($idUser, $idRadio)
    {
        $pdo  = $this->getConnexion();
        $stmt = $pdo->prepare("SELECT 1 FROM LIKE_RADIO WHERE id_utilisateur = ? AND id_radio = ?");
        $stmt->execute([$idUser, $idRadio]);
        return (bool) $stmt->fetch();
    }

    public function ajouterCommentaire($idUser, $idRadio, $contenu)
    {
        $contenu = trim($contenu);
        if (empty($contenu)) throw new \Exception("Le commentaire ne peut pas être vide.");
        if (mb_strlen($contenu) > 500) throw new \Exception("Commentaire trop long (500 caractères max).");

        $pdo  = $this->getConnexion();
        $stmt = $pdo->prepare("INSERT INTO COMMENTAIRE (id_utilisateur, id_radio, contenu) VALUES (?, ?, ?)");
        $stmt->execute([$idUser, $idRadio, htmlspecialchars($contenu)]);
        return (int) $pdo->lastInsertId();
    }

    public function obtenirCommentaires($idRadio)
    {
        $pdo  = $this->getConnexion();
        // CORRECTION PHOTO DE PROFIL : U.photo_profil sélectionnée
        $stmt = $pdo->prepare("SELECT C.id_commentaire, C.contenu, C.date_creation, U.pseudo, U.photo_profil FROM COMMENTAIRE C JOIN USER U ON C.id_utilisateur = U.id_utilisateur WHERE C.id_radio = ? ORDER BY C.date_creation DESC");
        $stmt->execute([$idRadio]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function obtenirRadiosLikeesParUser($idUser)
    {
        $pdo  = $this->getConnexion();
        $stmt = $pdo->prepare("SELECT R.*, E.id_epoque, E.epoque as annee FROM RADIO R JOIN LIKE_RADIO L ON R.id_radio = L.id_radio JOIN APPARTENIR A ON R.id_radio = A.id_radio JOIN EPOQUE E ON A.id_epoque = E.id_epoque WHERE L.id_utilisateur = ? GROUP BY R.id_radio ORDER BY R.nom ASC");
        $stmt->execute([$idUser]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function obtenirCommentairesParUser($idUser)
    {
        $pdo  = $this->getConnexion();
        $stmt = $pdo->prepare("SELECT C.id_commentaire, C.contenu, C.date_creation, R.nom as radio_nom, R.image as radio_image, R.style as radio_style, E.id_epoque, E.epoque as annee FROM COMMENTAIRE C JOIN RADIO R ON C.id_radio = R.id_radio JOIN APPARTENIR A ON R.id_radio = A.id_radio JOIN EPOQUE E ON A.id_epoque = E.id_epoque WHERE C.id_utilisateur = ? GROUP BY C.id_commentaire ORDER BY C.date_creation DESC");
        $stmt->execute([$idUser]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function supprimerCommentaire($idCommentaire, $idUser)
    {
        $pdo  = $this->getConnexion();
        $stmt = $pdo->prepare("DELETE FROM COMMENTAIRE WHERE id_commentaire = ? AND id_utilisateur = ?");
        $stmt->execute([$idCommentaire, $idUser]);
    }

    public function supprimerProfil($id)
    {
        $pdo = $this->getConnexion();
        $stmt = $pdo->prepare("DELETE FROM USER WHERE id_utilisateur = ?");
        $stmt->execute([$id]);
    }

    public function obtenirTousLesStylesEtEpoques()
    {
        $pdo = $this->getConnexion();
        $sql = "SELECT DISTINCT R.style, E.id_epoque, E.nom as epoque_nom, E.epoque as annee
                FROM RADIO R
                JOIN APPARTENIR A ON R.id_radio = A.id_radio
                JOIN EPOQUE E ON A.id_epoque = E.id_epoque
                ORDER BY R.style ASC, E.epoque ASC";
        return $pdo->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }
}