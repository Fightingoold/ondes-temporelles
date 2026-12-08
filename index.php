<?php
require_once "param.inc.php";
require_once "src/Membres/Administrer.php";
session_start();
$admin = new Membres\Administrer(MYHOST, MYDB, MYUSER, MYPASS);

$idUser = isset($_SESSION['id_membre']) ? (int) $_SESSION['id_membre'] : 0;

if (isset($_GET['annee'])) {
    $anneeSelectionnee = intval($_GET['annee']);
    $_SESSION['derniere_annee'] = $anneeSelectionnee;
} else {
    $anneeSelectionnee = isset($_SESSION['derniere_annee']) ? $_SESSION['derniere_annee'] : 1920;
}

$epoques = $admin->obtenirToutesLesEpoques();
$epoqueActuelle = $epoques[0];
foreach ($epoques as $e) {
    if (intval($e['epoque']) === $anneeSelectionnee) {
        $epoqueActuelle = $e;
        break;
    }
}

$radios = $admin->obtenirRadiosParEpoque($epoqueActuelle['id_epoque']);
$imageFond = !empty($epoqueActuelle['image']) ? $epoqueActuelle['image'] : 'default.webp';

$_SESSION['derniere_image_fond'] = $imageFond;

for ($i = 0; $i < count($radios); $i++) {
    $radios[$i]['is_liked'] = $idUser > 0 ? $admin->aLike($idUser, $radios[$i]['id_radio']) : false;
    $radios[$i]['likes_count'] = $admin->compterLikes($radios[$i]['id_radio']);
}

usort($radios, function($a, $b) {
    if ($a['is_liked'] == $b['is_liked']) return strcmp($a['nom'], $b['nom']); 
    return $a['is_liked'] ? -1 : 1; 
});

if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    for ($i = 0; $i < count($radios); $i++) {
        $radios[$i]['epoque_nom'] = $epoqueActuelle['nom'];
        $radios[$i]['epoque_annee'] = $epoqueActuelle['epoque'];
    }
    echo json_encode([
        'nom' => $epoqueActuelle['nom'] ?? '',
        'description' => $epoqueActuelle['description'] ?? '',
        'image' => $imageFond,
        'radios' => $radios,
    ]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php 
    $titlePage = "Ondes Temporelles - " . ($epoqueActuelle['nom'] ?? 'Accueil');
    require_once 'includes/head.php'; 
    ?>
</head>
<body class="text-white font-radio transition-colors duration-700" style="background: linear-gradient(rgba(18, 18, 18, 0.75), rgba(18, 18, 18, 0.9)), url('img/fonds/<?php echo $imageFond; ?>'); background-size: cover; background-position: center; background-attachment: fixed;" data-pseudo="<?php echo isset($_SESSION['pseudo']) ? htmlspecialchars($_SESSION['pseudo']) : ''; ?>">

    <dialog id="welcome-popup" aria-labelledby="welcome-title" class="bg-[#111] text-white border-t md:border border-white/10 rounded-t-[2rem] md:rounded-[2rem] shadow-2xl p-0 w-full max-w-lg m-auto mt-auto md:mt-auto backdrop:bg-black/80 backdrop:backdrop-blur-sm">
        <div class="h-1.5 w-full bg-gradient-to-r from-orange-600 via-orange-400 to-orange-600"></div>
        <div class="p-6 md:p-10">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 bg-orange-500 rounded-2xl flex items-center justify-center text-black">
                    <svg aria-hidden="true" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" /></svg>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.4em] text-orange-500 font-bold mb-0.5">Bienvenue</p>
                    <h2 id="welcome-title" class="text-2xl font-black uppercase italic tracking-tighter leading-none">Ondes Temporelles</h2>
                </div>
            </div>
            <p class="text-gray-300 text-sm md:text-base leading-relaxed mb-6">Partez en voyage sonore à travers les décennies. Faites glisser le curseur temporel pour choisir une époque.</p>
            <div class="flex flex-col gap-3">
                <button id="popup-close" class="w-full bg-orange-500 text-black font-black py-4 rounded-xl uppercase tracking-widest text-xs transition">Commencer le voyage</button>
                <a href="concept.php" class="block w-full text-center border border-white/10 text-gray-400 font-bold py-4 rounded-xl uppercase tracking-widest text-xs transition">En savoir plus</a>
            </div>
        </div>
    </dialog>

    <?php require_once 'includes/header.php'; ?>

    <main class="w-full max-w-7xl mx-auto px-4 sm:px-6 py-8 md:py-12">
        <section class="mb-12 md:mb-20 text-center">
            <h2 class="text-xs md:text-sm uppercase tracking-[0.4em] mb-8 text-gray-400 font-bold">Voyage Temporel</h2>
            <div class="relative max-w-4xl mx-auto px-4 md:px-0" id="slider-wrapper">
                <input type="range" id="epoch-slider" aria-label="Curseur temporel des décennies" min="1920" max="2020" step="10" value="<?php echo $epoqueActuelle['epoque']; ?>" aria-valuetext="Années <?php echo $epoqueActuelle['epoque']; ?>" class="w-full cursor-pointer relative z-10">
                <div id="epoch-labels" class="relative mt-6" style="height:2.5rem;">
                    <?php foreach ($epoques as $epoque): ?>
                        <div class="absolute flex flex-col items-center -translate-x-1/2" data-annee="<?php echo $epoque['epoque']; ?>">
                            <span class="mb-2 w-0.5 h-2 <?php echo ($epoque['epoque'] == $anneeSelectionnee) ? 'bg-orange-500 scale-y-150' : 'bg-gray-600'; ?> transition-transform"></span>
                            <span class="text-xs md:text-sm text-gray-400 font-mono uppercase tracking-tighter whitespace-nowrap transform -rotate-45 md:rotate-0 mt-1 md:mt-0"><?php echo $epoque['epoque']; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="mb-8 md:mb-10 bg-white/5 p-4 md:p-6 rounded-2xl md:rounded-3xl border border-white/5">
            <div class="relative max-w-2xl mx-auto">
                <svg aria-hidden="true" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" id="search-input" aria-label="Rechercher un style de musique" placeholder="Rechercher un style..." autocomplete="off" class="w-full bg-black/40 border border-white/10 rounded-xl md:rounded-2xl pl-12 pr-5 py-3 md:py-4 text-sm font-bold outline-none focus:border-orange-500 transition shadow-inner">
                <ul id="search-suggestions" class="hidden absolute left-0 right-0 top-full mt-1 bg-[#1a1a1a] border border-white/10 rounded-xl md:rounded-2xl overflow-y-auto max-h-60 z-30 shadow-2xl"></ul>
            </div>
            <div id="style-filters" class="flex flex-wrap justify-center gap-2 mt-4 md:mt-6"></div>
        </section>

        <div id="no-results" class="hidden text-center py-8 md:py-12">
            <svg aria-hidden="true" class="w-12 h-12 md:w-16 md:h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636a9 9 0 0 1 0 12.728m0 0l-2.829-2.829m2.829 2.829L21 21M15.536 8.464a5 5 0 0 1 0 7.072m0 0l-2.829-2.829m-4.243 2.829a4.978 4.978 0 0 1-1.414-2.83m-1.414 5.658a9 9 0 0 1-2.167-9.238m7.824 2.167a1 1 0 1 1 1.414 1.414M5.636 5.636a9 9 0 0 1 12.728 0"></path></svg>
            <h3 class="text-lg md:text-xl font-bold uppercase tracking-wider text-gray-400">Brouillage temporel</h3>
            <p class="text-gray-500 text-sm mt-2">Aucune radio trouvée pour cette époque.</p>
        </div>

        <section class="mb-8 md:mb-12 max-w-3xl text-center md:text-left">
            <h3 id="titre-epoque" class="text-5xl sm:text-6xl md:text-7xl font-black uppercase tracking-tighter italic mb-4"><?php echo htmlspecialchars($epoqueActuelle['nom']); ?></h3>
            <p id="desc-epoque" class="text-gray-300 text-sm md:text-lg leading-relaxed md:border-l-4 border-orange-500 md:pl-6 md:py-2 bg-white/5 p-4 md:bg-transparent md:p-0 rounded-xl md:rounded-none md:rounded-r-xl">
                <?php echo htmlspecialchars($epoqueActuelle['description']); ?>
            </p>
        </section>

        <section class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-8">
            <?php foreach ($radios as $radio): 
                $isLiked = $radio['is_liked'];
                $likeCount = $radio['likes_count'];
                $likeColorClass = $isLiked ? 'text-red-500' : 'text-gray-400';
                $likeFill = $isLiked ? 'currentColor' : 'none';
            ?>
                <article class="group bg-white/5 rounded-2xl md:rounded-3xl overflow-hidden border border-white/5 transition-all duration-300" data-style="<?php echo htmlspecialchars($radio['style']); ?>" data-nom="<?php echo htmlspecialchars($radio['nom'], ENT_QUOTES); ?>">
                    <div class="relative aspect-square overflow-hidden bg-black">
                        <img src="img/radios/<?php echo $radio['image']; ?>" alt="Logo de la radio <?php echo htmlspecialchars($radio['nom']); ?>" class="w-full h-full object-cover md:opacity-70 md:group-hover:opacity-100 md:group-hover:scale-105 transition duration-700"> 
                        <button class="btn-jouer absolute bottom-3 right-3 flex items-center justify-center bg-orange-500 text-black w-12 h-12 md:w-16 md:h-16 rounded-full shadow-2xl active:scale-90 transition-transform z-10"
                            data-id="<?php echo $radio['id_radio']; ?>" data-url="<?php echo $radio['url']; ?>" data-nom="<?php echo $radio['nom']; ?>" data-img="img/radios/<?php echo $radio['image']; ?>" aria-label="Jouer <?php echo htmlspecialchars($radio['nom']); ?>">
                            <svg aria-hidden="true" class="w-6 h-6 md:w-8 md:h-8 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </button>
                    </div>
                    <div class="p-4 flex flex-col justify-between gap-3">
                        <div class="truncate">
                            <h4 class="font-bold text-sm md:text-base truncate mb-0.5"><?php echo htmlspecialchars($radio['nom']); ?></h4>
                            <p class="text-orange-500 text-xs uppercase tracking-widest font-bold truncate"><?php echo htmlspecialchars($radio['style']); ?></p>
                        </div>
                        <div class="flex items-center gap-4 pt-3 border-t border-white/5">
                            <button class="btn-like flex items-center gap-1.5 text-gray-400 active:scale-90 transition text-xs font-bold" data-id="<?php echo $radio['id_radio']; ?>" aria-label="Aimer la radio">
                                <svg aria-hidden="true" class="like-icon w-5 h-5 transition-colors duration-300 <?php echo $likeColorClass; ?>" fill="<?php echo $likeFill; ?>" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                <span class="like-count"><?php echo $likeCount; ?></span>
                            </button>
                            <button class="btn-details text-gray-400 hover:text-white active:scale-90 transition" data-id="<?php echo $radio['id_radio']; ?>" data-nom="<?php echo htmlspecialchars($radio['nom'], ENT_QUOTES); ?>" data-img="img/radios/<?php echo $radio['image']; ?>" data-style="<?php echo htmlspecialchars($radio['style'], ENT_QUOTES); ?>" aria-label="Ouvrir les commentaires">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <footer class="fixed bottom-0 left-0 right-0 bg-[#0a0a0a]/95 backdrop-blur-xl border-t border-white/10 p-3 md:p-5 z-40">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-3 md:gap-4">
            <div class="flex items-center gap-3 w-1/2 md:w-1/3">
                <div id="player-img-container" class="w-10 h-10 md:w-16 md:h-16 bg-gray-900 rounded-lg md:rounded-xl overflow-hidden flex-shrink-0">
                    <img id="player-mini-img" src="" alt="Pochette de la radio en cours" class="w-full h-full object-cover hidden">
                    <div id="player-placeholder" class="w-full h-full flex items-center justify-center">
                        <svg aria-hidden="true" class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" /></svg>
                    </div>
                </div>
                <div class="truncate">
                    <div id="current-radio-name" class="text-xs md:text-base font-black truncate text-white uppercase italic">En attente</div>
                    <div class="text-[10px] text-orange-500 font-bold uppercase tracking-widest mt-0.5">Live Radio</div>
                </div>
            </div>
            <div class="flex items-center justify-end md:justify-center flex-1 md:flex-none">
                <audio id="main-audio-player" class="hidden"></audio>
                <button id="master-play-pause" class="bg-orange-500 md:bg-white text-black w-12 h-12 md:w-14 md:h-14 rounded-full flex items-center justify-center active:scale-90 transition shadow-lg" aria-label="Play ou Pause">
                    <span id="play-icon" aria-hidden="true" class="text-xl md:text-2xl ml-1">▶</span>
                </button>
            </div>
            <div class="hidden lg:flex items-center gap-4 w-1/3 justify-end text-gray-500">
                <span class="text-xs font-bold" aria-hidden="true">VOL</span>
                <input type="range" id="volume-slider" aria-label="Contrôle du volume" min="0" max="1" step="0.01" value="0.8" class="w-24">
            </div>
        </div>
    </footer>

    <dialog id="comments-popup" aria-labelledby="cp-nom" class="bg-[#151515] text-white border-t sm:border border-white/10 sm:rounded-[2rem] rounded-t-[2rem] shadow-2xl p-0 w-full sm:max-w-lg m-auto mt-auto sm:mt-auto backdrop:bg-black/80 backdrop:backdrop-blur-sm">
        <div class="w-12 h-1 bg-white/20 rounded-full mx-auto mt-3 mb-1 sm:hidden"></div>
        <div class="flex items-center gap-4 p-4 sm:p-5 border-b border-white/5">
            <img id="cp-img" src="" alt="Logo radio commentaires" class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl object-cover border border-white/5">
            <div class="flex-1 truncate">
                <p id="cp-nom" class="font-black uppercase italic truncate text-sm"></p>
                <p id="cp-style" class="text-orange-500 text-xs uppercase tracking-widest font-bold"></p>
            </div>
            <button id="comments-close" aria-label="Fermer les commentaires" class="text-gray-500 p-2 bg-white/5 rounded-full"><svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <div id="cp-list" class="overflow-y-auto p-4 sm:p-5 space-y-3 h-[40vh] sm:h-64"></div>
        <div class="p-3 sm:p-4 border-t border-white/5 bg-[#111]">
            <div class="flex gap-2">
                <input id="cp-input" type="text" aria-label="Saisir un commentaire" maxlength="500" placeholder="Votre message…" class="flex-1 bg-black border border-white/10 rounded-xl px-4 py-3 text-sm outline-none focus:border-orange-500 transition">
                <button id="cp-submit" aria-label="Envoyer le commentaire" class="bg-orange-500 text-black font-black px-5 rounded-xl active:scale-95 transition flex items-center justify-center">
                    <svg aria-hidden="true" class="w-5 h-5 rotate-90 ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path></svg>
                </button>
            </div>
        </div>
    </dialog>

</body>
</html>