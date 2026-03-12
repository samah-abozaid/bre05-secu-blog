<?php

class Comment {
    private ?int $id;       // id peut être null au début
    private string $content;
    private User $user;     // référence à un objet User
    private Post $post;     // référence à un objet Post

    // Constructeur
    public function __construct(string $content, User $user, Post $post, ?int $id = null) {
        $this->id = $id;
        $this->content = $content;
        $this->user = $user;
        $this->post = $post;
    }

    // Getter et setter pour id
    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): void {
        $this->id = $id;
    }

    // Getter et setter pour content
    public function getContent(): string {
        return $this->content;
    }

    public function setContent(string $content): void {
        $this->content = $content;
    }

    // Getter et setter pour user
    public function getUser(): User {
        return $this->user;
    }

    public function setUser(User $user): void {
        $this->user = $user;
    }

    // Getter et setter pour post
    public function getPost(): Post {
        return $this->post;
    }

    public function setPost(Post $post): void {
        $this->post = $post;
    }
}

// // Exemple d'utilisation (en supposant que tu as les classes User et Post)
// $user = new User("Samah");           // exemple User
// $post = new Post("Mon premier post"); // exemple Post

// $comment = new Comment("Super article !", $user, $post);
// echo $comment->getUser()->getName(); // Affiche le nom de l'utilisateur
// echo $comment->getPost()->getTitle(); // Affiche le titre du post