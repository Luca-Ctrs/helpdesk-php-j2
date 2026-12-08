<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Comment implements NotifiableInterface
{
    private int $id;
    private User $author;
    private string $content;
    private DateTimeImmutable $createdAt;
    private ?Ticket $ticket = null;

    public function __construct(int $id, User $author, string $content)
    {
        $content = trim($content);

        if ($content === '') {
            throw new InvalidArgumentException('Commentaire invalide : le contenu ne doit pas etre vide.');
        }

        $this->id = $id;
        $this->author = $author;
        $this->content = $content;
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getFormattedCreationDate(): string
    {
        return $this->createdAt->format('d/m/Y H:i');
    }

    public function getTicket(): ?Ticket
    {
        return $this->ticket;
    }

    // Appelée par Ticket::addComment() pour rattacher le commentaire à son ticket.
    public function attachToTicket(Ticket $ticket): void
    {
        if ($this->ticket !== null && $this->ticket !== $ticket) {
            throw new LogicException('Ce commentaire est deja rattache a un autre ticket.');
        }

        $this->ticket = $ticket;
    }

    public function getNotificationMessage(): string
    {
        if ($this->ticket === null) {
            return 'Un commentaire a ete redige par ' . $this->author->getName() . ' (non rattache a un ticket).';
        }

        return 'Un nouveau commentaire a ete ajoute au ticket #' . $this->ticket->getId() . '.';
    }
}
