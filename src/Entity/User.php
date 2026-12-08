<?php

abstract class User
{
    private int $id;
    private string $name;
    private string $email;

    public function __construct(int $id, string $name, string $email)
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('Nom invalide : il ne doit pas etre vide.');
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->name . ' (' . $this->getRole() . ')';
    }

    // Chaque classe enfant doit définir son propre rôle.
    abstract public function getRole(): string;
}
