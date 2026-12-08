<?php
// installerBaseDeDonnees.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/param.inc.php");
require_once(__DIR__ . "/src/Membres/Administrer.php");

$administrerMembres = new Membres\Administrer(MYHOST, MYDB, MYUSER, MYPASS);

header("Content-type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php
    $titlePage = "Installation de la Base de Données";
    require_once __DIR__ . '/includes/head.php';
    ?>
</head>

<body class="bg-gray-900 text-white font-sans flex items-center justify-center min-h-screen">

    <div class="max-w-xl w-full bg-gray-800 p-8 rounded-2xl shadow-2xl border border-gray-700">
        <h1 class="text-2xl font-bold mb-6 text-orange-500 flex items-center gap-2">
            <span>⚙️</span> Installation du Système
        </h1>

        <div class="space-y-4">
            <?php
            $resultat = $administrerMembres->installerBaseDeDonnees();
            ?>

            <?php if ($resultat): ?>
                <div class="bg-green-900/30 border border-green-500 text-green-400 p-4 rounded-lg">
                    <p class="font-bold">✅ Succès !</p>
                    <p class="text-sm mt-1">
                        Les tables ont été créées et peuplées avec les données de <strong>database/schema.sql</strong>.
                    </p>
                </div>

                <ul class="text-sm text-gray-400 space-y-2 mt-4 bg-black/20 p-4 rounded-lg">
                    <li>• Base de données : <code class="text-orange-300"><?php echo MYDB; ?></code></li>
                    <li>• Structure : <span class="text-white">Multi-époques (Relation N:N)</span></li>
                    <li>• Statut : <span class="text-white">Prêt pour l'utilisation</span></li>
                </ul>

                <div class="mt-8">
                    <a href="index.php" class="block text-center bg-orange-500 hover:bg-orange-600 text-black font-bold py-3 rounded-xl transition">
                        Aller sur le site →
                    </a>
                </div>
            <?php else: ?>
                <div class="bg-red-900/30 border border-red-500 text-red-400 p-4 rounded-lg">
                    <p class="font-bold">❌ Erreur lors de l'installation</p>
                    <p class="text-sm mt-1">
                        Vérifiez que la base <strong><?php echo MYDB; ?></strong> existe et que le fichier <strong>database/schema.sql</strong> est présent.
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <p class="text-center text-gray-500 text-xs mt-8 uppercase tracking-widest">
            Ondes Temporelles • SAÉ MMI
        </p>
    </div>

</body>

</html>