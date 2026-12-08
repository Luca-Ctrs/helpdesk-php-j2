<?php

// Activité 3 : interface et polymorphisme.
// Utilisation : php examples/demo_polymorphism.php

require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Service/notifications.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

$ticket = new Ticket(12, 'Connexion impossible', 'Impossible de se connecter.', 'haute', 'ouvert', $client);
$comment = new Comment(1, $technician, 'Je prends le ticket en charge.');
$ticket->addComment($comment);

echo '--- Appels individuels ---' . PHP_EOL;
displayNotification($ticket);
displayNotification($comment);

echo PHP_EOL . '--- Parcours d\'une collection d\'objets notifiables ---' . PHP_EOL;
$items = [$ticket, $comment];
foreach ($items as $item) {
    displayNotification($item);
}

// Une nouvelle classe qui respecte le contrat fonctionne sans modifier displayNotification().
$extra = new class implements NotifiableInterface {
    public function getNotificationMessage(): string
    {
        return 'Notification d\'une nouvelle classe, sans modifier la fonction.';
    }
};

echo PHP_EOL . '--- Nouvelle classe notifiable ---' . PHP_EOL;
displayNotification($extra);
