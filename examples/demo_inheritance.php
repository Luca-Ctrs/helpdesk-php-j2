<?php

// Activité 2 : héritage et classe abstraite.
// Utilisation : php examples/demo_inheritance.php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

echo '--- Méthodes héritées de User ---' . PHP_EOL;
foreach ([$client, $technician] as $user) {
    echo '#' . $user->getId() . ' ' . $user->getName() . ' <' . $user->getEmail() . '>' . PHP_EOL;
    echo '  Nom affiché : ' . $user->getDisplayName() . PHP_EOL;
}

echo PHP_EOL . '--- Comportements spécifiques (getRole redéfinie) ---' . PHP_EOL;
echo 'Rôle du client      : ' . $client->getRole() . PHP_EOL;
echo 'Rôle du technicien  : ' . $technician->getRole() . PHP_EOL;
echo 'Spécialité          : ' . $technician->getSpeciality() . PHP_EOL;

echo PHP_EOL . '--- Compatibilité avec le type User ---' . PHP_EOL;
echo 'Client est un User ? ' . ($client instanceof User ? 'oui' : 'non') . PHP_EOL;
echo 'Technician est un User ? ' . ($technician instanceof User ? 'oui' : 'non') . PHP_EOL;

echo PHP_EOL . '--- User est abstraite ---' . PHP_EOL;
$class = User::class;
try {
    new $class(3, 'Test', 'test@example.com');
} catch (Error $e) {
    echo 'Instanciation refusée : ' . $e->getMessage() . PHP_EOL;
}
