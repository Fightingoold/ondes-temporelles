<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once "param.inc.php";
require_once "src/Membres/Administrer.php";

if (!isset($_SESSION['id_membre'])) {
    header("Location: connexion.php");
    exit();
}

$admin = new Membres\Administrer(MYHOST, MYDB, MYUSER, MYPASS);
$message = "";
$id = $_SESSION['id_membre'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouveauPseudo = $_POST['pseudo'];
    $nouveauMail = $_POST['mail'];
    $nomPhotoProfil = $_SESSION['photo_profil'] ?? null;

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
        $dossierCible = "img/avatars/";
        if (!is_dir($dossierCible)) mkdir($dossierCible, 0777, true);
        $extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $nomPhotoProfil = "user_" . $id . "." . $extension;
        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $dossierCible . $nomPhotoProfil)) {
            $_SESSION['photo_profil'] = $nomPhotoProfil;
        }
    }

    try {
        $db = new PDO("mysql:host=" . MYHOST . ";dbname=" . MYDB . ";charset=utf8", MYUSER, MYPASS);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $nouveauMdp = $_POST['nouveau_mdp'] ?? '';
        if (!empty($nouveauMdp)) {
            $erreursMdp = [];
            if (strlen($nouveauMdp) < 8) $erreursMdp[] = "8 caractères minimum";
            if (!preg_match('/[0-9]/', $nouveauMdp)) $erreursMdp[] = "au moins un chiffre";
            if (!preg_match('/[A-Z]/', $nouveauMdp)) $erreursMdp[] = "au moins une majuscule";
            if (!empty($erreursMdp)) {
                $message = "Mot de passe invalide : " . implode(", ", $erreursMdp) . ".";
            } else {
                $hash = password_hash($nouveauMdp, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE USER SET pseudo = ?, mail = ?, photo_profil = ?, mdp = ? WHERE id_utilisateur = ?");
                $stmt->execute([$nouveauPseudo, $nouveauMail, $nomPhotoProfil, $hash, $id]);
                $_SESSION['pseudo'] = $nouveauPseudo;
                $_SESSION['mail'] = $nouveauMail;
                $message = "Profil et mot de passe mis à jour !";
            }
        } else {
            $stmt = $db->prepare("UPDATE USER SET pseudo = ?, mail = ?, photo_profil = ? WHERE id_utilisateur = ?");
            $stmt->execute([$nouveauPseudo, $nouveauMail, $nomPhotoProfil, $id]);
            $_SESSION['pseudo'] = $nouveauPseudo;
            $_SESSION['mail'] = $nouveauMail;
            $message = "Profil mis à jour !";
        }
    } catch (Exception $e) { $message = "Erreur : " . $e->getMessage(); }
}

$pseudo = $_SESSION['pseudo'];
$mail = $_SESSION['mail'];
$photo = $_SESSION['photo_profil'] ?? null;
$initiale = strtoupper(substr($pseudo, 0, 1));
$radiosLikees = $admin->obtenirRadiosLikeesParUser($id);
$commentaires = $admin->obtenirCommentairesParUser($id);

$imageFond = isset($_SESSION['derniere_image_fond']) ? $_SESSION['derniere_image_fond'] : 'default.webp';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php 
    $titlePage = "Mon Profil - Ondes Temporelles";
    require_once 'includes/head.php'; 
    ?>
</head>
<body class="text-white font-radio pb-8 transition-colors duration-700" style="background: linear-gradient(rgba(18, 18, 18, 0.85), rgba(18, 18, 18, 0.95)), url('img/fonds/<?php echo $imageFond; ?>'); background-size: cover; background-position: center; background-attachment: fixed;">

    <?php require_once 'includes/header.php'; ?>

    <main class="w-full max-w-2xl mx-auto px-4 py-6 md:py-10 space-y-6 md:space-y-8">
        <section class="bg-black/60 backdrop-blur-xl border border-white/10 rounded-3xl md:rounded-[2rem] overflow-hidden shadow-2xl">
            <div class="h-24 md:h-28 bg-gradient-to-br from-orange-600 to-orange-900 relative">
                <?php if ($message): ?>
                    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 bg-white text-black px-4 py-2 rounded-full text-xs font-black shadow-xl whitespace-nowrap">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="px-5 md:px-8 pb-6 md:pb-8">
                <div class="relative -mt-10 md:-mt-12 mb-4 md:mb-6 flex justify-start">
                    <div class="w-20 h-20 md:w-24 md:h-24 bg-[#0a0a0a] rounded-[1rem] md:rounded-[1.5rem] border-4 border-[#121212] overflow-hidden shadow-xl flex items-center justify-center">
                        <?php if ($photo && file_exists("img/avatars/" . $photo)): ?>
                            <img src="img/avatars/<?= $photo ?>?t=<?= time() ?>" alt="Votre avatar" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span class="text-3xl md:text-4xl font-black text-orange-500"><?= $initiale ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mb-4">
                    <p class="text-2xl font-black uppercase italic tracking-tighter"><?= htmlspecialchars($pseudo) ?></p>
                    <p class="text-xs text-gray-400 mt-1"><?= htmlspecialchars($mail) ?></p>
                </div>
                <div class="flex gap-8 mb-6">
                    <div>
                        <p class="text-xl md:text-2xl font-black text-orange-500"><?= count($radiosLikees) ?></p>
                        <p class="text-xs uppercase tracking-widest text-gray-500 font-bold">Likes</p>
                    </div>
                    <div>
                        <p class="text-xl md:text-2xl font-black text-orange-500"><?= count($commentaires) ?></p>
                        <p class="text-xs uppercase tracking-widest text-gray-500 font-bold">Commentaires</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 text-xs font-black uppercase tracking-widest">
                    <a href="#modifier" class="flex-1 md:flex-none text-center bg-white/10 hover:bg-orange-500 hover:text-black border border-white/10 px-4 py-3 rounded-xl transition">Modifier Profil</a>
                    <a href="deconnexion.php" class="flex-1 md:flex-none text-center bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white px-4 py-3 rounded-xl transition">Déconnexion</a>
                </div>
            </div>
        </section>

        <section id="modifier" class="bg-black/60 backdrop-blur-xl border border-white/10 rounded-3xl md:rounded-[2rem] overflow-hidden shadow-xl hidden">
            <div class="px-5 md:px-8 py-5 border-b border-white/10">
                <h2 class="text-xs uppercase tracking-[0.3em] font-black text-gray-300">Modifier le profil</h2>
            </div>
            <form action="profil.php" method="POST" enctype="multipart/form-data" class="px-5 md:px-8 py-6 space-y-5">
                
                <div class="flex items-center gap-4 pb-4 border-b border-white/5">
                    <div class="group relative w-16 h-16 md:w-20 md:h-20 bg-black rounded-xl border border-white/20 overflow-hidden flex items-center justify-center">
                        <img id="avatar-preview" src="<?= ($photo && file_exists("img/avatars/" . $photo)) ? "img/avatars/" . $photo . "?t=" . time() : "" ?>" alt="Aperçu du nouvel avatar" class="w-full h-full object-cover <?= ($photo && file_exists("img/avatars/" . $photo)) ? "" : "hidden" ?>">
                        <span id="avatar-placeholder" class="text-2xl font-black text-orange-500 <?= ($photo && file_exists("img/avatars/" . $photo)) ? "hidden" : "" ?>"><?= $initiale ?></span>
                        <label for="avatar-input" class="absolute inset-0 bg-black/70 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 cursor-pointer transition">
                            <svg aria-hidden="true" class="w-5 h-5 text-orange-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </label>
                    </div>
                    <div>
                        <p class="text-xs uppercase font-bold text-gray-300">Photo de profil</p>
                        <p class="text-[10px] text-gray-500">PNG, JPG (Optionnel)</p>
                    </div>
                    <input type="file" id="avatar-input" name="avatar" class="hidden" accept="image/*">
                </div>

                <div>
                    <label for="pseudo" class="block text-xs uppercase font-bold text-gray-400 tracking-[0.2em] mb-2 ml-1">Pseudo</label>
                    <input type="text" name="pseudo" id="pseudo" value="<?= htmlspecialchars($pseudo) ?>" class="w-full bg-black/80 border border-white/10 rounded-xl px-4 py-3.5 focus:border-orange-500 outline-none transition text-sm">
                </div>
                <div>
                    <label for="mail" class="block text-xs uppercase font-bold text-gray-400 tracking-[0.2em] mb-2 ml-1">Email</label>
                    <input type="email" name="mail" id="mail" value="<?= htmlspecialchars($mail) ?>" class="w-full bg-black/80 border border-white/10 rounded-xl px-4 py-3.5 focus:border-orange-500 outline-none transition text-sm">
                </div>
                <div>
                    <label for="nouveau_mdp" class="block text-xs uppercase font-bold text-gray-400 tracking-[0.2em] mb-2 ml-1">Nouveau mot de passe <span class="text-gray-600 normal-case">(vide = garder)</span></label>
                    <div class="relative">
                        <input type="password" name="nouveau_mdp" id="nouveau_mdp" placeholder="••••••••" class="w-full bg-black/80 border border-white/10 rounded-xl px-4 py-3.5 focus:border-orange-500 outline-none transition text-sm pr-16">
                        <button type="button" id="toggle-mdp" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition text-xs font-black uppercase tracking-widest p-2">Voir</button>
                    </div>
                </div>
                <div id="confirm-mdp-wrapper" class="mt-4">
                    <label for="confirm_mdp" class="block text-xs uppercase font-bold text-gray-400 tracking-[0.2em] mb-2 ml-1">Confirmer mot de passe</label>
                    <div class="relative">
                        <input type="password" name="confirm_mdp" id="confirm_mdp" placeholder="••••••••" class="w-full bg-black/80 border border-white/10 rounded-xl px-4 py-3.5 focus:border-orange-500 outline-none transition text-sm pr-16">
                        <button type="button" id="toggle-confirm" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition text-xs font-black uppercase tracking-widest p-2">Voir</button>
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full bg-orange-500 text-black font-black py-4 rounded-xl transition shadow-lg shadow-orange-500/20 uppercase tracking-widest text-xs">Sauvegarder</button>
                    <a href="supprimer_profil.php" id="btn-supprimer-compte" class="block text-center text-red-500 text-xs font-black uppercase tracking-widest transition py-4">Supprimer mon compte</a>
                </div>
            </form>
        </section>

        <section class="bg-black/60 backdrop-blur-xl border border-white/10 rounded-3xl md:rounded-[2rem] overflow-hidden shadow-xl">
            <div class="px-5 md:px-8 py-5 border-b border-white/10 flex items-center justify-between">
                <h2 class="text-xs uppercase tracking-[0.3em] font-black text-gray-300">Radios likées</h2>
                <span class="text-orange-500 font-black text-sm"><?= count($radiosLikees) ?></span>
            </div>
            <?php if (empty($radiosLikees)): ?>
                <div class="px-6 py-10 text-center flex flex-col items-center">
                    <svg aria-hidden="true" class="w-10 h-10 mb-3 text-gray-700" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" /></svg>
                    <p class="text-gray-500 text-xs uppercase tracking-widest font-bold">Aucune radio likée</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4 p-4 md:p-6">
                    <?php foreach ($radiosLikees as $r): ?>
                        <a href="index.php?annee=<?= $r['annee'] ?>" class="lien-jouer-profil group flex items-center gap-4 bg-black/50 rounded-2xl p-3 border border-white/5 hover:border-orange-500/40 transition"
                           data-url="<?= $r['url'] ?>" data-nom="<?= htmlspecialchars($r['nom'], ENT_QUOTES) ?>" data-img="img/radios/<?= $r['image'] ?>">
                            <img src="img/radios/<?= $r['image'] ?>" alt="Logo de la radio <?= htmlspecialchars($r['nom'], ENT_QUOTES) ?>" class="w-12 h-12 md:w-14 md:h-14 rounded-xl object-cover flex-shrink-0">
                            <div class="overflow-hidden">
                                <h4 class="font-bold text-sm md:text-base text-gray-200 group-hover:text-orange-400 transition-colors truncate"><?= htmlspecialchars($r['nom']) ?></h4>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mt-0.5"><?= htmlspecialchars($r['style']) ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="bg-black/60 backdrop-blur-xl border border-white/10 rounded-3xl md:rounded-[2rem] overflow-hidden shadow-xl">
            <div class="px-5 md:px-8 py-5 border-b border-white/10 flex items-center justify-between">
                <h2 class="text-xs uppercase tracking-[0.3em] font-black text-gray-300">Mes commentaires</h2>
                <span class="text-orange-500 font-black text-sm"><?= count($commentaires) ?></span>
            </div>
            <?php if (empty($commentaires)): ?>
                <div class="px-6 py-10 text-center flex flex-col items-center">
                    <svg aria-hidden="true" class="w-10 h-10 mb-3 text-gray-700" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.923 1.785A5.969 5.969 0 0 0 6 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337Z" /></svg>
                    <p class="text-gray-500 text-xs uppercase tracking-widest font-bold">Aucun commentaire posté</p>
                </div>
            <?php else: ?>
                <div class="divide-y divide-white/5">
                    <?php foreach ($commentaires as $c): ?>
                        <div class="flex items-start gap-4 px-5 md:px-8 py-5 hover:bg-white/5 transition">
                            <a href="index.php?annee=<?= $c['annee'] ?>" class="flex-shrink-0" aria-label="Retourner à l'époque de la radio">
                                <img src="img/radios/<?= htmlspecialchars($c['radio_image']) ?>" alt="Logo de la radio <?= htmlspecialchars($c['radio_nom']) ?>" class="w-10 h-10 md:w-12 md:h-12 rounded-lg object-cover">
                            </a>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1 flex-wrap">
                                    <span class="text-xs font-black uppercase text-orange-400 truncate"><?= htmlspecialchars($c['radio_nom']) ?></span>
                                    <span class="text-xs text-gray-500">·</span>
                                    <span class="text-xs text-gray-500"><?= date('d M Y', strtotime($c['date_creation'])) ?></span>
                                </div>
                                <p class="text-xs md:text-sm text-gray-300 leading-snug"><?= htmlspecialchars_decode(htmlspecialchars($c['contenu'], ENT_QUOTES), ENT_QUOTES) ?></p>
                            </div>
                            <form method="POST" action="supprimer_commentaire.php" class="flex-shrink-0 form-delete-com">
                                <input type="hidden" name="id_commentaire" value="<?= $c['id_commentaire'] ?>">
                                <button type="submit" aria-label="Supprimer le commentaire" class="text-gray-500 hover:text-red-400 transition p-2 -mr-2 bg-white/5 rounded-full"><svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>