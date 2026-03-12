<?php

class UserManager extends AbstractManager
{
  public function __construct(){
        parent::__construct();
    }

public function findByEmail(string $email) : ?User {
    
    
    $query =$this->db->prepare('SELECT u.* from users u WHERE u.email =:email');
    
    $param = ["email"=>$email];
    $query->execute($param);
    
    $data = $query->fetch(PDO::FETCH_ASSOC);
    if(!$data){
        return null;
    }
    
    $user = new User (
          $data["username"],
          $data["email"],
          $data["password"],
          $data["role"],
          new DateTime($data["created_at"]),
          $data["id"] 
               );

    return $user;
   
}

//*********************************
//************************************

public function findOne(int $id) : User {
    
   $query = $this->db->prepare('SELECT u.* from users u where id =:id'); 
    $pram = [
        "id"=>$id
        ];
        
        $query->execute($pram);
        
         $data = $query->fetch(PDO::FETCH_ASSOC);
           $user = new User (
          $data["username"],
          $data["email"],
          $data["password"],
          $data["role"],
          new DateTime($data["created_at"]),
          $data["id"] 
               );

    return $user;
    
}

//*****************************************
//*******************************
public function create(User $user) : void{
    
    $query = $this->db->prepare('INSERT INTO users (username, email, password, role, created_at)VALUES(:username, :email ,:password, :role, :created_at)');
    
    $param = [
        "username"=>$user->getUsername(),
        "email"=>$user->getEmail(),
        "password" => password_hash($user->getPassword(), PASSWORD_DEFAULT),
        "role"=>$user->getRole(),
        "created_at" => $user->getCreatedAt('Y-m-d H:i:s')
        
        ];
    
    
    $query->execute($param);
    
    
}


}