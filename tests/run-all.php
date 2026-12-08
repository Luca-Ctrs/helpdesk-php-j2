<?php

// Lance tous les fichiers tests/test-*.php et tests/*Test.php et résume le résultat.
// Utilisation : php tests/run-all.php

$files = array_merge(glob(__DIR__ . '/test-*.php'), glob(__DIR__ . '/*Test.php'));
sort($files);

$failed = 0;

foreach ($files as $file) {
    echo PHP_EOL . '=== ' . basename($file) . ' ===' . PHP_EOL;
    passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($file), $code);

    if ($code !== 0) {
        $failed++;
    }
}

echo PHP_EOL . '=====================================' . PHP_EOL;
echo $failed === 0
    ? 'Tous les fichiers de test sont passés.' . PHP_EOL
    : $failed . ' fichier(s) de test en échec.' . PHP_EOL;

exit($failed === 0 ? 0 : 1);
