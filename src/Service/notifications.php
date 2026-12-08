<?php

require_once __DIR__ . '/../Contract/NotifiableInterface.php';

// Fonction polymorphe : elle accepte n'importe quel objet qui respecte le contrat,
// sans connaître sa classe concrète (pas de instanceof).
function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}
