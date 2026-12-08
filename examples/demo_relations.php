<?php

// Activité 1 : relations entre objets (ticket, créateur, technicien, commentaires).
// Utilisation : php examples/demo_relations.php

require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

// 1. un utilisateur
$user = new Client(1, 'Alice Martin', 'alice@example.com');

// 2. un technicien
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

// 3. un ticket appartenant à l'utilisateur
$ticket = new Ticket(12, 'Connexion impossible', 'Impossible de se connecter au réseau de l\'entreprise.', 'haute', 'ouvert', $user);

echo '=== Ticket sans technicien ===' . PHP_EOL;
$ticket->display();
echo PHP_EOL;

// 4. affectation au technicien
$ticket->assignTo($technician);

// 5. deux commentaires
$comment1 = new Comment(1, $user, 'Je ne peux plus accéder au réseau depuis ce matin.');
$comment2 = new Comment(2, $technician, 'Je prends le ticket en charge, je vérifie la configuration.');

// 6. association des commentaires au ticket
$ticket->addComment($comment1);
$ticket->addComment($comment2);

// 7. affichage des informations du ticket
echo '=== Ticket après affectation et commentaires ===' . PHP_EOL;
$ticket->display();
