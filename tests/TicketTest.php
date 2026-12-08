<?php

// Activité 1 : relations entre objets.

require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/helpers.php';

$user = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');
$ticket = new Ticket(12, 'Connexion impossible', 'Plus de réseau.', 'haute', 'ouvert', $user);

check('1. Le créateur du ticket est bien l\'utilisateur attendu', $ticket->getCreator() === $user);

check('3. Un ticket sans affectation retourne null', $ticket->getAssignedTechnician() === null);

$ticket->assignTo($technician);
check('2. Le technicien affecté est bien celui sélectionné', $ticket->getAssignedTechnician() === $technician);

$ticket->unassign();
check('unassign() retire l\'affectation', $ticket->getAssignedTechnician() === null);

check('Aucun commentaire au départ', $ticket->getCommentCount() === 0 && $ticket->getComments() === []);

$comment1 = new Comment(1, $user, 'Je n\'ai plus de réseau.');
$comment2 = new Comment(2, $technician, 'Je regarde ça.');
$ticket->addComment($comment1);
$ticket->addComment($comment2);

check('4. Deux commentaires peuvent être ajoutés', $ticket->getCommentCount() === 2);
check('5. Le nombre de commentaires est correct', count($ticket->getComments()) === 2);
check('6. Les commentaires récupérés correspondent à ceux ajoutés (ordre conservé)', $ticket->getComments() === [$comment1, $comment2]);
check('Chaque commentaire connaît son ticket', $comment1->getTicket() === $ticket && $comment2->getTicket() === $ticket);

expectException('Ajouter deux fois le même commentaire est refusé', function () use ($ticket, $comment1) {
    $ticket->addComment($comment1);
});

$otherTicket = new Ticket(13, 'Autre ticket', 'Description.', 'basse', 'ouvert', $user);
expectException('Un commentaire déjà rattaché ne peut pas passer à un autre ticket', function () use ($otherTicket, $comment1) {
    $otherTicket->addComment($comment1);
}, LogicException::class);

expectException('Les propriétés privées ne sont pas accessibles directement', function () use ($ticket) {
    echo $ticket->creator;
}, Error::class);

expectException('Une priorité inconnue est refusée', function () use ($ticket) {
    $ticket->changePriority('urgente++');
});
expectException('Un titre vide est refusé', function () use ($ticket) {
    $ticket->changeTitle('   ');
});

summary();
