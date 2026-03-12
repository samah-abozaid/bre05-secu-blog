<?php

class CategoryManager extends AbstractManager
{

    public function __construct(){
        parent::__construct();
    }
    
public function findAll(): array
{
    $query = $this->db->prepare('SELECT * FROM categories');
    $query->execute();

    $rows = $query->fetchAll(PDO::FETCH_ASSOC);

    $categories = [];

    foreach ($rows as $row) {
        $category = new Category(
            $row["title"],
            $row["description"],
            $row["id"]
        );

        $categories[] = $category;
    }

    return $categories;
}

public function findOne(int $id): ?Category
{
    $query = $this->db->prepare('SELECT * FROM categories WHERE id = :id');

    $params = [
        "id" => $id
    ];

    $query->execute($params);

    $row = $query->fetch(PDO::FETCH_ASSOC);
    
        if(!$row){
            return null;
        }

    $category = new Category(
        $row["title"],
        $row["description"],
        $row["id"]
    );

    return $category;
}
//**********************************************
//***********************************

public function findByPost(int $postId): array
{
    $query = $this->db->prepare(
        'SELECT c.* 
         FROM categories c
         JOIN posts_categories pc ON c.id = pc.category_id
         WHERE pc.post_id = :postId'
    );

    $query->execute([
        "postId" => $postId
    ]);

    $rows = $query->fetchAll(PDO::FETCH_ASSOC);

    $categories = [];

    foreach ($rows as $row) {
        $category = new Category(
            $row["title"],
            $row["description"],
            $row["id"]
        );

        $categories[] = $category;
    }

    return $categories;
}



}