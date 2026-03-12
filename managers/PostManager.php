<?php



class PostManager extends AbstractManager
{
    
      public function __construct(){
        parent::__construct();
    }
    
    
    
public function findLatest(): array
{
    $query = $this->db->prepare(
        'SELECT p.* 
         FROM posts p
         ORDER BY p.created_at DESC
         LIMIT 4'
    );

    $query->execute();

    $datas = $query->fetchAll(PDO::FETCH_ASSOC);
    $categoryManager = new CategoryManager();
    $userManager = new UserManager();
    $posts = [];

    foreach ($datas as $data) {
     if (!$data) {
            return null;
        }
        
        $user = $userManager->findOne($data["author"]); 
        $categories = $categoryManager->findByPost($data["id"]);
        $post = new Post(
            $data["title"],
            $data["excerpt"],
            $data["content"],
            $user,
            new DateTime($data["created_at"]),
            $data["id"]
        );
         $post->setCategories($categories);
        $posts[] = $post;
    }

    return $posts;
}
//**********************************************
//***************************************************

public function findOne(int $id) : ?Post {   //Post OU null
    
    
    $query = $this->db->prepare('SELECT p.*
                FROM posts p
                Where id=:id');
        
        $param = ["id"=>$id];
        
        $query->execute($param);
        
         $data = $query->fetch(PDO::FETCH_ASSOC);
           // Si aucun post trouvé
        if (!$data) {
            return null;
        }
          $categoryManager = new CategoryManager();
        $userManager = new UserManager();
         $user = $userManager->findOne($data["author"]);
         
          $categories = $categoryManager->findByPost($data["id"]);
   
             
      $post = new Post(
            $data["title"],
            $data["excerpt"],
            $data["content"],
            $user,
            new DateTime($data["created_at"]),
            $data["id"]
        );
        $post->setCategories($categories);
 
 return $post;
 
}
//**********************************

//qui retourne les posts ayant la catégorie dont l'id est passé en paramèt
//*********************************************************

public function findByCategory(int $categoryId): array
{
    $query = $this->db->prepare('
        SELECT p.*
        FROM posts p
        JOIN posts_categories pc 
            ON p.id = pc.post_id
        WHERE pc.category_id = :categoryId
    ');
    
    $param = ["categoryId" => $categoryId];

    $query->execute($param);
    $datas = $query->fetchAll(PDO::FETCH_ASSOC);

    $userManager = new UserManager();
    $categoryManager = new CategoryManager();

    $posts = [];

   foreach ($datas as $data) {
       
        $user = $userManager->findOne($data["author"]);
        $categories = $categoryManager->findByPost($data["id"]);

     
        $post = new Post(
            $data["title"],
            $data["excerpt"],
            $data["content"],
            $user,
            new DateTime($data["created_at"]),
            $data["id"]
        );

        $post->setCategories($categories);

        $posts[] = $post;
    }

    return $posts;
}



}


