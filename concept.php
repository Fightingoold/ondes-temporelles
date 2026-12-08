<?php
session_start();
require_once "param.inc.php";

// NOUVEAU : On récupère l'image de la dernière époque visitée pour garder l'immersion !
$imageFond = isset($_SESSION['derniere_image_fond']) ? $_SESSION['derniere_image_fond'] : 'default.webp';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php 
    $titlePage = "Le Concept - Ondes Temporelles";
    require_once 'includes/head.php'; 
    ?>
</head>
<body class="text-white font-radio transition-colors duration-700" style="background: linear-gradient(rgba(18, 18, 18, 0.85), rgba(18, 18, 18, 0.95)), url('img/fonds/<?php echo $imageFond; ?>'); background-size: cover; background-position: center; background-attachment: fixed;">

    <?php require_once 'includes/header.php'; ?>

    <main class="w-full max-w-4xl mx-auto px-5 sm:px-6 py-10 md:py-16">
        <section class="mb-16 md:mb-20 text-center md:text-left">
            <h2 class="text-xs md:text-sm uppercase tracking-[0.5em] text-orange-500 font-bold mb-4 md:mb-6">Ce qu'on a voulu faire</h2>
            <h3 class="text-4xl sm:text-5xl md:text-7xl font-black uppercase tracking-tighter italic leading-none mb-6 md:mb-8">
                Remonter le temps <br class="hidden sm:block"> par la <span class="text-orange-500 text-glow">radio</span>.
            </h3>
            <p class="text-base sm:text-lg md:text-xl text-gray-300 leading-relaxed italic md:border-l-4 border-white/20 md:pl-6">
                Ondes Temporelles, c'est une idée simple : et si on pouvait écouter la radio comme si on était dans une autre époque ? Des années 20 à aujourd'hui, on a rassemblé des stations qui sonnent vraiment comme leur décennie. Pas de playlist générée, juste de vraies radios qui diffusent en direct.
            </p>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-12 mb-16 md:mb-24">
            <article class="space-y-4 md:space-y-6 bg-black/40 backdrop-blur-md p-6 rounded-3xl border border-white/10 md:bg-transparent md:backdrop-blur-none md:p-0 md:border-0">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-orange-500 rounded-xl md:rounded-2xl flex items-center justify-center text-black shadow-lg shadow-orange-500/20">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" /></svg>
                </div>
                <h4 class="text-xl md:text-2xl font-bold uppercase italic">De vraies radios</h4>
                <p class="text-gray-400 text-sm md:text-base leading-relaxed">On a sélectionné à la main des stations qui diffusent exclusivement la musique de leur époque.</p>
            </article>

            <article class="space-y-4 md:space-y-6 bg-black/40 backdrop-blur-md p-6 rounded-3xl border border-white/10 md:bg-transparent md:backdrop-blur-none md:p-0 md:border-0">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-orange-500 rounded-xl md:rounded-2xl flex items-center justify-center text-black shadow-lg shadow-orange-500/20">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
                <h4 class="text-xl md:text-2xl font-bold uppercase italic">Un curseur dans le temps</h4>
                <p class="text-gray-400 text-sm md:text-base leading-relaxed">Faites glisser le curseur et l'ambiance change : les radios, les visuels, tout s'adapte à l'époque choisie.</p>
            </article>

            <article class="space-y-4 md:space-y-6 sm:col-span-2 lg:col-span-1 bg-black/40 backdrop-blur-md p-6 rounded-3xl border border-white/10 md:bg-transparent md:backdrop-blur-none md:p-0 md:border-0">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-orange-500 rounded-xl md:rounded-2xl flex items-center justify-center text-black shadow-lg shadow-orange-500/20">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                </div>
                <h4 class="text-xl md:text-2xl font-bold uppercase italic">Qui on est</h4>
                <p class="text-gray-400 text-sm md:text-base leading-relaxed">On est Simon Vialelle et Alexis Bagot, étudiants en première année de <strong class="text-white">BUT MMI à Laval</strong>.</p>
            </article>
        </section>

        <section class="bg-black/40 backdrop-blur-xl rounded-[2rem] md:rounded-[3rem] border border-white/10 p-6 sm:p-10 md:p-16">
            <h4 class="text-xs uppercase tracking-[0.4em] text-gray-500 font-bold mb-8 md:mb-12 text-center">Comment ça marche ?</h4>
            <div class="space-y-8 md:space-y-12">
                <div class="flex flex-col sm:flex-row gap-4 sm:gap-8 items-start">
                    <div class="text-orange-500 font-mono text-3xl md:text-4xl bg-orange-500/10 px-4 py-2 rounded-2xl border border-orange-500/20">01</div>
                    <div>
                        <h5 class="text-base md:text-lg font-bold uppercase mb-1 md:mb-2">Choisissez votre époque</h5>
                        <p class="text-gray-400 text-xs md:text-sm leading-relaxed">Faites glisser le curseur de 1920 à aujourd'hui.</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 sm:gap-8 items-start">
                    <div class="text-orange-500 font-mono text-3xl md:text-4xl bg-orange-500/10 px-4 py-2 rounded-2xl border border-orange-500/20">02</div>
                    <div>
                        <h5 class="text-base md:text-lg font-bold uppercase mb-1 md:mb-2">Changez d'époque sans coupure</h5>
                        <p class="text-gray-400 text-xs md:text-sm leading-relaxed">Naviguez dans le temps pendant que la radio joue.</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 sm:gap-8 items-start">
                    <div class="text-orange-500 font-mono text-3xl md:text-4xl bg-orange-500/10 px-4 py-2 rounded-2xl border border-orange-500/20">03</div>
                    <div>
                        <h5 class="text-base md:text-lg font-bold uppercase mb-1 md:mb-2">Likez et commentez</h5>
                        <p class="text-gray-400 text-xs md:text-sm leading-relaxed">Créez un compte pour mettre de côté vos radios coup de cœur.</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="mt-12 md:mt-20 text-center">
            <a href="index.php" class="inline-block w-full sm:w-auto bg-orange-500 active:scale-95 text-black px-8 py-5 rounded-2xl sm:rounded-full font-black uppercase tracking-widest transition shadow-xl shadow-orange-500/20 text-sm">Commencer le voyage</a>
        </div>
    </main>

</body>
</html>