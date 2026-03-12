<?php

class CommentManager extends AbstractManager
{
  public function __construct(){
        parent::__construct();
    }
//findByPost(int $postId) qui retourne les commentaires ayant le post dont l'id est passé en paramètre


public function findByPost(int $postId): array
{
    $query = $this->db->prepare(
        'SELECT c.id, c.content ,c.user_id, c.post_id From comments c  WHERE c.post_id = :postId');

    $param = [ "postId" => $postId];
    $query->execute($param);

    $datas = $query->fetchAll(PDO::FETCH_ASSOC);

    $comments = [];
     $userManager = new UserManager();
      $postManager = new PostManager();

    foreach ($datas as $data) {

      $user = $userManager->findOne($data["user_id"]);
      $post = $postManager->findOne($data["post_id"]);

        $comment = new Comment(
            $data["content"],
            $user,
            $post,
            $data["comment_id"]
        );

        $comments[] = $comment;
    }

    return $comments;
}



//***************************************
//****************************
public function create(Comment $comment): void
{
    $query = $this->db->prepare(
        'INSERT INTO comments (content, user_id, post_id, created_at)
         VALUES (:content, :user_id, :post_id, :created_at)'
    );

   $param = [
        'content' => $comment->getContent(),
        'user_id' => $comment->getUser()->getId(),
        'post_id' => $comment->getPost()->getId(),
        'created_at' => $comment->getCreatedAt('Y-m-d H:i:s') // format SQL
    ];
    
    $query->execute($param);

    
}
}