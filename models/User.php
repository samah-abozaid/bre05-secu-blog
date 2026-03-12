<?php

class User {
    private ?int $id;
    private string $username;
    private string $email;
    private string $password;
    private string $role;
    private DateTime $createdAt;

    // Constructeur
    public function __construct(
        string $username,
        string $email,
        string $password,
        string $role = 'user',
        ?DateTime $createdAt = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->createdAt = $createdAt ?? new DateTime(); // prend la date actuelle si null
    }

    // Getter et setter pour id
    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): void {
        $this->id = $id;
    }

    // Getter et setter pour username
    public function getUsername(): string {
        return $this->username;
    }

    public function setUsername(string $username): void {
        $this->username = $username;
    }

    // Getter et setter pour email
    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    // Getter et setter pour password
    public function getPassword(): string {
        return $this->password;
    }

    public function setPassword(string $password): void {
        $this->password = $password;
    }

    // Getter et setter pour role
    public function getRole(): string {
        return $this->role;
    }

    public function setRole(string $role): void {
        $this->role = $role;
    }

    // Getter pour createdAt formaté
    public function getCreatedAt(string $format = 'Y-m-d H:i:s'): string {
        return $this->createdAt->format($format);
    }

    // Setter pour createdAt
    public function setCreatedAt(DateTime $createdAt): void {
        $this->createdAt = $createdAt;
    }
}

// // Exemple d'utilisation
// $user = new User("Samah", "samah@example.com", "password123");
// echo $user->getUsername();          // Affiche "Samah"
// echo $user->getCreatedAt('d/m/Y');  // Affiche la date en format français, ex: 10/03/2026