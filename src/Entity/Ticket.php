<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Technician.php';
require_once __DIR__ . '/Comment.php';
require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Ticket implements NotifiableInterface
{
    public const PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    public const STATUSES = ['ouvert', 'en_cours', 'ferme'];

    private readonly int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    // Relations avec d'autres objets
    private User $creator;
    private ?Technician $assignedTechnician = null;
    /** @var Comment[] */
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        $this->id = $id;
        $this->title = self::validateTitle($title);
        $this->description = $description;
        $this->priority = self::validatePriority($priority);
        $this->status = self::validateStatus($status);
        $this->creator = $creator;
    }

    // ---------- Lecture ----------

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    // ---------- Relations ----------

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        if (in_array($comment, $this->comments, true)) {
            throw new InvalidArgumentException('Ce commentaire a deja ete ajoute a ce ticket.');
        }

        // Peut lever une LogicException si le commentaire appartient déjà à un autre ticket.
        $comment->attachToTicket($this);
        $this->comments[] = $comment;
    }

    /** @return Comment[] */
    public function getComments(): array
    {
        return $this->comments;
    }

    public function getCommentCount(): int
    {
        return count($this->comments);
    }

    // ---------- Comportements métier ----------

    public function display(): void
    {
        $technician = $this->assignedTechnician;

        echo 'Ticket #' . $this->id . PHP_EOL;
        echo '  Titre       : ' . $this->title . PHP_EOL;
        echo '  Description : ' . $this->description . PHP_EOL;
        echo '  Priorité    : ' . $this->priority . PHP_EOL;
        echo '  État        : ' . $this->status . PHP_EOL;
        echo '  Créateur    : ' . $this->creator->getDisplayName() . PHP_EOL;
        echo '  Technicien  : ' . ($technician === null
            ? 'non affecté'
            : $technician->getDisplayName() . ' - ' . $technician->getSpeciality()) . PHP_EOL;
        echo '  Commentaires (' . count($this->comments) . ')' . PHP_EOL;

        foreach ($this->comments as $comment) {
            echo '    - [' . $comment->getFormattedCreationDate() . '] '
                . $comment->getAuthor()->getName() . ' : ' . $comment->getContent() . PHP_EOL;
        }
    }

    public function changeTitle(string $newTitle): void
    {
        $this->title = self::validateTitle($newTitle);
    }

    public function changePriority(string $priority): void
    {
        $this->priority = self::validatePriority($priority);
    }

    public function changeStatus(string $status): void
    {
        $this->status = self::validateStatus($status);
    }

    public function close(): void
    {
        $this->status = 'ferme';
    }

    // ---------- NotifiableInterface ----------

    public function getNotificationMessage(): string
    {
        $label = match ($this->status) {
            'ouvert' => 'ouvert',
            'en_cours' => 'en cours',
            default => 'fermé',
        };

        return 'Le ticket #' . $this->id . ' "' . $this->title . '" est actuellement ' . $label . '.';
    }

    // ---------- Règles de validation (internes) ----------

    private static function validateTitle(string $title): string
    {
        $title = trim($title);

        if ($title === '') {
            throw new InvalidArgumentException('Titre invalide : il ne doit pas etre vide.');
        }

        return $title;
    }

    private static function validatePriority(string $priority): string
    {
        if (!in_array($priority, self::PRIORITIES, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        return $priority;
    }

    private static function validateStatus(string $status): string
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }

        return $status;
    }
}
