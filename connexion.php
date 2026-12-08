<?php
session_start();
require_once "param.inc.php";
require_once "src/Membres/Administrer.php";

$erreur = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mail = $_POST['mail'] ?? '';
    $mdp = $_POST['mdp'] ?? '';

    if (!empty($mail) && !empty($mdp)) {
        try {
            $admin = new Membres\Administrer(MYHOST, MYDB, MYUSER, MYPASS);
            $user = $admin->connecter($mail, $mdp);
            if ($user) {
                $_SESSION['id_membre'] = $user['id_utilisateur'];
                $_SESSION['pseudo'] = $user['pseudo'];
                $_SESSION['mail'] = $user['mail'];
                header("Location: index.php");
                exit();
            }
        } catch (Exception $e) { $erreur = "Identifiants incorrects."; }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
$imageFond = isset($_SESSION['derniere_image_fond']) ? $_SESSION['derniere_image_fond'] : 'default.webp';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php 
    $titlePage = "Connexion - Ondes Temporelles";
    require_once 'includes/head.php'; 
    ?>
</head>
<body class="text-white font-radio pb-40 transition-colors duration-700" style="background: linear-gradient(rgba(18, 18, 18, 0.85), rgba(18, 18, 18, 0.95)), url('img/fonds/<?php echo $imageFond; ?>'); background-size: cover; background-position: center; background-attachment: fixed;">
    
    <?php require_once 'includes/header.php'; ?>

    <main class="w-full max-w-md mx-auto mt-10 md:mt-20 px-4 md:px-0">
        <form action="connexion.php" method="POST" class="bg-black/60 backdrop-blur-xl p-6 md:p-8 rounded-3xl md:rounded-[2.5rem] shadow-2xl border border-white/10 relative z-10">
            <div class="text-center mb-8 md:mb-10">
                <h2 class="text-2xl md:text-3xl font-black italic text-orange-500 uppercase tracking-tighter">Ondes Temporelles</h2>
                <p class="text-gray-400 text-xs uppercase tracking-[0.3em] font-bold mt-2">Accès au voyageur</p>
            </div>
            
            <?php if(!empty($erreur)): ?>
                <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-xl text-xs mb-6 text-center">
                    <?php echo $erreur; ?>
                </div>
            <?php endif; ?>

            <div class="space-y-4">
                <div>
                    <label for="mail" class="text-xs uppercase font-bold text-gray-400 ml-2 mb-1 block">Adresse Email</label>
                    <input type="email" name="mail" id="mail" placeholder="nom@exemple.com" required class="w-full p-4 bg-black/80 rounded-xl border border-white/10 focus:border-orange-500 outline-none transition text-sm">
                </div>
                <div>
                    <label for="mdp" class="text-xs uppercase font-bold text-gray-400 ml-2 mb-1 block">Mot de passe</label>
                    <input type="password" name="mdp" id="mdp" placeholder="••••••••" required class="w-full p-4 bg-black/80 rounded-xl border border-white/10 focus:border-orange-500 outline-none transition text-sm">
                </div>
            </div>
            
            <button type="submit" class="w-full mt-8 bg-orange-500 py-4 rounded-xl font-black text-black active:scale-95 transition shadow-lg uppercase tracking-[0.2em] text-xs">
                Se connecter
            </button>
            
            <div class="mt-8 pt-6 border-t border-white/10 text-center">
                <p class="text-xs text-gray-400 uppercase font-bold tracking-widest">
                    Pas encore de compte ? <a href="inscription.php" class="text-orange-500">S'inscrire</a>
                </p>
            </div>
        </form>
    </main>
</body>
</html>