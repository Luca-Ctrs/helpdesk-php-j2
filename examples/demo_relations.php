<?php



require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';


$user = new Client(1, 'Alice Martin', 'alice@example.com');


$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');


$ticket = new Ticket(12, 'Connexion impossible', 'Impossible de se connecter au réseau de l\'entreprise.', 'haute', 'ouvert', $user);

echo '=== Ticket sans technicien ===' . PHP_EOL;
$ticket->display();
echo PHP_EOL;


$ticket->assignTo($technician);


$comment1 = new Comment(1, $user, 'Je ne peux plus accéder au réseau depuis ce matin.');
$comment2 = new Comment(2, $technician, 'Je prends le ticket en charge, je vérifie la configuration.');


$ticket->addComment($comment1);
$ticket->addComment($comment2);


echo '=== Ticket après affectation et commentaires ===' . PHP_EOL;
$ticket->display();
