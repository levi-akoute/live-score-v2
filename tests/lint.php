
<?php
// Vérifie la syntaxe de tous les fichiers PHP du projet.

$racine = dirname(__DIR__);
$erreurs = 0;
$compte = 0;

foreach (['src', 'public', 'tests'] as $dossier) {

    $chemin = "$racine/$dossier";

    // Vérifie que le dossier existe.
    if (!is_dir($chemin)) {
        echo "[IGNORÉ] Dossier absent : $dossier\n";
        continue;
    }

    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(
            $chemin,
            FilesystemIterator::SKIP_DOTS
        )
    );

    foreach ($it as $fichier) {

        if ($fichier->getExtension() !== 'php') {
            continue;
        }

        $compte++;
        $sortie = [];

        exec(
            escapeshellarg(PHP_BINARY) . ' -l ' .
            escapeshellarg($fichier->getPathname()) . ' 2>&1',
            $sortie,
            $code
        );

        $nom = ltrim(
            str_replace([$racine, '\\'], ['', '/'], $fichier->getPathname()),
            '/'
        );

        if ($code === 0) {
            echo "[ OK ] $nom\n";
        } else {
            $erreurs++;
            echo "[ECHEC] $nom\n    | " .
                implode("\n    | ", $sortie) . "\n";
        }
    }
}

echo "----\n";
echo "$compte fichier(s) vérifié(s), $erreurs erreur(s)\n";

exit($erreurs > 0 ? 1 : 0);
