<?php

// Activité 2 : héritage et classe abstraite.

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/helpers.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

check('1. User est une classe abstraite', (new ReflectionClass(User::class))->isAbstract());

$abstractClass = User::class;
expectException('1. Instancier directement User est impossible', function () use ($abstractClass) {
    new $abstractClass(3, 'Test', 'test@example.com');
}, Error::class);

check('2. Le client possède un nom et un e-mail', $client->getName() === 'Alice Martin' && $client->getEmail() === 'alice@example.com');
check('3. Le technicien possède un nom et un e-mail', $technician->getName() === 'Karim Dupont' && $technician->getEmail() === 'karim@example.com');
check('Les identifiants hérités sont corrects', $client->getId() === 1 && $technician->getId() === 2);
check('4. Le rôle du client est « Client »', $client->getRole() === 'Client');
check('5. Le rôle du technicien est « Technicien »', $technician->getRole() === 'Technicien');
check('6. La spécialité du technicien est retournée', $technician->getSpeciality() === 'Réseau');
check('7. Les deux objets sont compatibles avec le type User', $client instanceof User && $technician instanceof User);
check('Client et Technician héritent de User', get_parent_class($client) === User::class && get_parent_class($technician) === User::class);
check('getDisplayName() utilise le rôle propre à chaque classe', $client->getDisplayName() === 'Alice Martin (Client)' && $technician->getDisplayName() === 'Karim Dupont (Technicien)');

expectException('Un e-mail invalide est refusé', function () {
    new Client(4, 'Paul', 'pas-un-email');
});
expectException('Un nom vide est refusé', function () {
    new Client(5, '   ', 'paul@example.com');
});
expectException('Une spécialité vide est refusée', function () {
    new Technician(6, 'Léa', 'lea@example.com', '');
});

summary();
