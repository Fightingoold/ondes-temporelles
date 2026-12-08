<?php
session_start();
require_once "param.inc.php";
require_once "src/Membres/Administrer.php";
require(__DIR__ . "/src/Exception.php");
require(__DIR__ . "/src/PHPMailer.php");
require(__DIR__ . "/src/SMTP.php");
use PHPMailer\PHPMailer\PHPMailer;

$administrerMembres = new Membres\Administrer(MYHOST, MYDB, MYUSER, MYPASS);
$erreur = null; $success = null;

if (isset($_POST['forminscription'])) {
    if (!empty($_POST['pseudo']) && !empty($_POST['mail']) && !empty($_POST['mdp']) && isset($_POST['rgpd'])) {
        try {
            $administrerMembres->inscrire($_POST['pseudo'], $_POST['mail'], $_POST['mdp']);
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP(); $mail->Host = 'smtp.gmail.com'; $mail->SMTPAuth = true;
                $mail->Username = 'votre-email@gmail.com'; $mail->Password = 'votre-code'; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; $mail->Port = 587; $mail->CharSet = 'UTF-8';
                $mail->setFrom('contact@ondestemporelles.fr', 'Ondes Temporelles'); $mail->addAddress($_POST['mail']);
                $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
                $siteUrl = $protocol . "://$_SERVER[HTTP_HOST]" . dirname($_SERVER['PHP_SELF']);
                $mail->isHTML(true); $mail->Subject = 'Bienvenue 📻 - Ondes Temporelles';
                $pseudoHtml = htmlspecialchars($_POST['pseudo']);
                $mail->Body = '<div style="background:#0a0a0a;padding:40px 20px;text-align:center;color:#fff;"><h1 style="color:#f97316;">Ondes Temporelles</h1><p>Bonjour '.$pseudoHtml.'</p><a href="'.$siteUrl.'/index.php" style="background:#f97316;color:#000;padding:15px;text-decoration:none;">Aller écouter</a></div>';
                $mail->send();
            } catch (\Exception $e) {}

            $user = $administrerMembres->connecter($_POST['mail'], $_POST['mdp']);
            if ($user) {
                $_SESSION['id_membre'] = $user['id_utilisateur']; $_SESSION['pseudo'] = $user['pseudo']; $_SESSION['mail'] = $user['mail'];
            }
            $success = "Inscription réussie ! Connexion...";
            header("Refresh: 2; url=index.php");
        } catch (\Exception $e) { $erreur = $e->getMessage(); }
    } else { $erreur = "Tous les champs sont obligatoires."; }
}
$imageFond = isset($_SESSION['derniere_image_fond']) ? $_SESSION['derniere_image_fond'] : 'default.webp';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php 
    $titlePage = "Inscription - Ondes Temporelles";
    require_once 'includes/head.php'; 
    ?>
</head>
<body class="text-white font-radio pb-20 transition-colors duration-700" style="background: linear-gradient(rgba(18, 18, 18, 0.85), rgba(18, 18, 18, 0.95)), url('img/fonds/<?php echo $imageFond; ?>'); background-size: cover; background-position: center; background-attachment: fixed;">

    <?php require_once 'includes/header.php'; ?>

    <main class="w-full max-w-md mx-auto mt-8 md:mt-16 px-4 md:px-0">
        <form action="" method="POST" class="bg-black/60 backdrop-blur-xl p-6 md:p-8 rounded-3xl md:rounded-[2.5rem] shadow-2xl border border-white/10 relative z-10">
            <div class="text-center mb-8 md:mb-10">
                <h2 class="text-2xl md:text-3xl font-black italic text-orange-500 uppercase tracking-tighter">Ondes Temporelles</h2>
                <p class="text-gray-400 text-xs uppercase tracking-[0.3em] font-bold mt-2">Inscription</p>
            </div>

            <?php if($erreur): ?>
                <div class="flex items-center gap-3 bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-2xl text-xs mb-6">
                    <svg aria-hidden="true" class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <p class="font-bold leading-tight"><?= $erreur ?></p>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="bg-green-500/10 border border-green-500/50 text-green-400 p-4 rounded-2xl text-xs mb-6 text-center">
                    <?= $success ?>
                </div>
            <?php endif; ?>

            <div class="space-y-4">
                <div>
                    <label for="pseudo" class="text-xs uppercase font-bold text-gray-400 ml-2 mb-1 block">Pseudo</label>
                    <input type="text" name="pseudo" id="pseudo" value="<?= isset($_POST['pseudo']) ? htmlspecialchars($_POST['pseudo']) : '' ?>" placeholder="Pseudo" required class="w-full p-4 bg-black/80 rounded-xl border border-white/10 focus:border-orange-500 outline-none transition text-sm">
                </div>
                <div>
                    <label for="mail" class="text-xs uppercase font-bold text-gray-400 ml-2 mb-1 block">Adresse Email</label>
                    <input type="email" name="mail" id="mail" value="<?= isset($_POST['mail']) ? htmlspecialchars($_POST['mail']) : '' ?>" placeholder="nom@exemple.com" required class="w-full p-4 bg-black/80 rounded-xl border border-white/10 focus:border-orange-500 outline-none transition text-sm">
                </div>
                <div>
                    <label for="mdp" class="text-xs uppercase font-bold text-gray-400 ml-2 mb-1 block">Mot de passe</label>
                    <div class="relative">
                        <input type="password" name="mdp" id="mdp" placeholder="••••••••" required class="w-full p-4 bg-black/80 rounded-xl border border-white/10 focus:border-orange-500 outline-none transition text-sm pr-16">
                        <button type="button" id="toggle-mdp" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white p-2 text-xs font-black uppercase tracking-widest transition">Voir</button>
                    </div>
                    <ul id="password-check" class="mt-2 ml-1 space-y-1 text-xs uppercase font-bold tracking-widest">
                        <li id="length" class="text-gray-500">○ Minimum 8 caractères</li>
                        <li id="number" class="text-gray-500">○ Au moins un chiffre</li>
                        <li id="upper" class="text-gray-500">○ Au moins une majuscule</li>
                    </ul>
                </div>
                <div id="confirm-wrapper">
                    <label for="confirm_mdp" class="text-xs uppercase font-bold text-gray-400 ml-2 mb-1 block">Confirmer</label>
                    <div class="relative">
                        <input type="password" name="confirm_mdp" id="confirm_mdp" placeholder="••••••••" class="w-full p-4 bg-black/80 rounded-xl border border-white/10 focus:border-orange-500 outline-none transition text-sm pr-16">
                        <button type="button" id="toggle-confirm" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white p-2 text-xs font-black uppercase tracking-widest transition">Voir</button>
                    </div>
                </div>
            </div>

            <div class="flex items-start my-6 bg-white/10 p-4 rounded-xl border border-white/5">
                <input type="checkbox" name="rgpd" id="rgpd" class="mt-1 mr-3 accent-orange-500 w-4 h-4" required>
                <label for="rgpd" class="text-xs text-gray-300 leading-tight uppercase font-bold">J'accepte que mes données (pseudo, email) soient traitées pour gérer mon compte. En savoir plus dans notre <a href="politique.php" class="text-orange-500 underline">Politique de confidentialité</a>.</label>
            </div>

            <button type="submit" name="forminscription" class="w-full bg-orange-500 py-4 rounded-xl font-black text-black active:scale-95 transition shadow-lg uppercase tracking-[0.2em] text-xs">Valider</button>

            <div class="mt-8 pt-6 border-t border-white/10 text-center">
                <p class="text-xs text-gray-400 uppercase font-bold tracking-widest">Déjà inscrit ? <a href="connexion.php" class="text-orange-500">Se connecter</a></p>
            </div>
        </form>
    </main>

</body>
</html>