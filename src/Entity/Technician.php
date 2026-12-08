<?php

require_once __DIR__ . '/User.php';

class Technician extends User
{
    private string $speciality;

    public function __construct(int $id, string $name, string $email, string $speciality)
    {
        // Initialise la partie commune (id, nom, e-mail) définie dans User.
        parent::__construct($id, $name, $email);

        $speciality = trim($speciality);

        if ($speciality === '') {
            throw new InvalidArgumentException('Specialite invalide : elle ne doit pas etre vide.');
        }

        $this->speciality = $speciality;
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return 'Technicien';
    }
}
