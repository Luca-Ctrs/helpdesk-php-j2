<?php

// Petit outil de test sans framework : affiche [OK] ou [ECHEC] pour chaque contrôle.

function check(string $label, bool $condition): void
{
    echo ($condition ? '[OK]     ' : '[ECHEC]  ') . $label . PHP_EOL;

    if (!$condition) {
        $GLOBALS['helpdesk_failures'] = ($GLOBALS['helpdesk_failures'] ?? 0) + 1;
    }
}

function expectException(string $label, callable $callback, string $class = InvalidArgumentException::class): void
{
    try {
        $callback();
        check($label, false);
    } catch (Throwable $e) {
        check($label . ' (' . get_class($e) . ')', $e instanceof $class);
    }
}

function summary(): void
{
    $failures = $GLOBALS['helpdesk_failures'] ?? 0;

    echo PHP_EOL;
    if ($failures === 0) {
        echo 'Résultat : tous les contrôles sont OK.' . PHP_EOL;
        return;
    }

    echo 'Résultat : ' . $failures . ' contrôle(s) en échec.' . PHP_EOL;
    exit(1);
}
