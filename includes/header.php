<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<header class="flex justify-between items-center p-4 md:p-6 bg-black/80 md:bg-black/40 backdrop-blur-xl sticky top-0 z-50 border-b border-white/10">
    <a href="index.php" class="relative z-[60] text-xl md:text-2xl font-black tracking-tighter text-orange-500 uppercase italic hover:scale-105 transition">
        Ondes <span class="text-white">Temporelles</span>
    </a>

    <button id="burger-menu" class="relative z-[60] md:hidden text-white focus:outline-none p-2 -mr-2" aria-label="Menu">
        <svg id="burger-icon" class="w-8 h-8 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        <svg id="close-icon" class="hidden w-8 h-8 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>

    <nav id="nav-content" class="fixed inset-0 w-full h-[100dvh] bg-black/95  flex flex-col items-center justify-center gap-10 text-3xl md:text-xs font-black md:font-bold uppercase tracking-widest transition-all duration-300 opacity-0 pointer-events-none scale-110 md:static md:w-auto md:h-auto md:flex-row md:bg-transparent md:gap-8 z-[55] md:opacity-100 md:pointer-events-auto md:scale-100">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'text-orange-500 md:scale-110' : 'hover:text-orange-500' ?> transition">Accueil</a>
        <a href="concept.php" class="<?= $currentPage === 'concept.php' ? 'text-orange-500 md:scale-110' : 'hover:text-orange-500' ?> transition">Le Concept</a>

        <?php if (isset($_SESSION['id_membre'])): ?>
            <a href="profil.php" class="flex items-center gap-3 bg-white/10 px-8 py-5 md:px-4 md:py-2 mt-4 md:mt-0 rounded-full border border-white/10 active:bg-orange-500 md:hover:bg-orange-500 md:hover:text-black transition <?= $currentPage === 'profil.php' ? 'border-orange-500 text-orange-500 md:text-black md:bg-orange-500' : '' ?>">
                <span class="w-3 h-3 md:w-2 md:h-2 bg-green-500 rounded-full animate-pulse"></span>
                <?= htmlspecialchars($_SESSION['pseudo']); ?>
            </a>
        <?php else: ?>
            <a href="inscription.php" class="<?= $currentPage === 'inscription.php' ? 'text-orange-500' : 'hover:text-orange-500' ?> transition mt-4 md:mt-0">Inscription</a>
            <a href="connexion.php" class="bg-orange-500 text-black px-12 py-5 md:px-6 md:py-2 rounded-full active:scale-95 md:hover:bg-orange-600 transition shadow-lg shadow-orange-500/20 mt-4 md:mt-0">Connexion</a>
        <?php endif; ?>
    </nav>
</header>