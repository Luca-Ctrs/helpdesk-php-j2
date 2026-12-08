<?php

// Activité 3 : interface et polymorphisme.

require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Service/notifications.php';
require_once __DIR__ . '/helpers.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');
$ticket = new Ticket(12, 'Connexion impossible', 'Plus de réseau.', 'haute', 'ouvert', $client);
$comment = new Comment(1, $technician, 'Je prends le ticket en charge.');
$ticket->addComment($comment);

check('1. Ticket implémente NotifiableInterface', $ticket instanceof NotifiableInterface);
check('2. Comment implémente NotifiableInterface', $comment instanceof NotifiableInterface);

$ticketMessage = $ticket->getNotificationMessage();
$commentMessage = $comment->getNotificationMessage();
check('3. Les deux classes retournent un message (chaîne non vide)', is_string($ticketMessage) && $ticketMessage !== '' && is_string($commentMessage) && $commentMessage !== '');

check('Le message du ticket contient l\'identifiant, le titre et l\'état', str_contains($ticketMessage, '#12') && str_contains($ticketMessage, 'Connexion impossible') && str_contains($ticketMessage, 'ouvert'));
check('Le message du commentaire cite le ticket', str_contains($commentMessage, '#12'));

$ticket->changeStatus('en_cours');
check('Le message du ticket suit son état', str_contains($ticket->getNotificationMessage(), 'en cours'));

// 4 et 5 : appel de la fonction polymorphe
ob_start();
displayNotification($ticket);
$output = ob_get_clean();
check('4. displayNotification() fonctionne avec un ticket', str_contains($output, 'Le ticket #12'));

ob_start();
displayNotification($comment);
$output = ob_get_clean();
check('5. displayNotification() fonctionne avec un commentaire', str_contains($output, 'nouveau commentaire'));

// 6 : collection d'objets notifiables
$extra = new class implements NotifiableInterface {
    public function getNotificationMessage(): string
    {
        return 'Message de la classe ajoutée.';
    }
};

$items = [$ticket, $comment, $extra];
ob_start();
foreach ($items as $item) {
    displayNotification($item);
}
$output = ob_get_clean();
check('6. Une collection de plusieurs objets notifiables est parcourue', substr_count($output, PHP_EOL) === 3);
check('Une nouvelle classe respectant le contrat fonctionne sans modifier la fonction', str_contains($output, 'Message de la classe ajoutée.'));

$type = (new ReflectionFunction('displayNotification'))->getParameters()[0]->getType();
check('Le paramètre de la fonction est typé avec l\'interface', $type instanceof ReflectionNamedType && $type->getName() === NotifiableInterface::class);

summary();
