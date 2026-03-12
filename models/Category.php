
<?php

class Category {
    private ?int $id;           // id peut être null ou int
    private string $title;
    private string $description;

    // Constructeur
    public function __construct(string $title, string $description, ?int $id = null) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
    }

    // Getter pour id
    public function getId(): ?int {
        return $this->id;
    }

    // Setter pour id
    public function setId(?int $id): void {
        $this->id = $id;
    }

    // Getter pour title
    public function getTitle(): string {
        return $this->title;
    }

    // Setter pour title
    public function setTitle(string $title): void {
        $this->title = $title;
    }

    // Getter pour description
    public function getDescription(): string {
        return $this->description;
    }

    // Setter pour description
    public function setDescription(string $description): void {
        $this->description = $description;
    }
}

// // Exemple d'utilisation
// $cat = new Category("Vêtements", "Toutes les catégories de vêtements");
// echo $cat->getTitle();  // Affiche "Vêtements"