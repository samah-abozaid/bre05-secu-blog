<?php

abstract class AbstractManager
{
    protected PDO $db;

    public function __construct()
    {
        $dbInfo = $this->getDatabaseInfo();

        $connexion = "mysql:host=".$dbInfo["host"].";port=3306;charset=utf8;dbname=".$dbInfo["db_name"];
        $this->db = new PDO(
            $connexion,
            $dbInfo["user"],
            $dbInfo["password"]
        );
        // var_dump($pdo); // pour voir l'objet PDO
    }

    private function getDatabaseInfo() : array
    {
        $handle = fopen("config/database.txt", "r");
        $lineNbr = 0;
        $info = [];

        if ($handle) {

            while (($line = fgets($handle)) !== false) {

                if($lineNbr === 0)
                {
                    $info["user"] = trim($line);
                }
                else if($lineNbr === 1)
                {
                    $info["password"] = trim($line);
                }
                else if($lineNbr === 2)
                {
                    $info["host"] = trim($line);
                }
                else if($lineNbr === 3)
                {
                    $info["db_name"] = trim($line);
                }

                $lineNbr++;
            }

            fclose($handle);
        }

        return $info;
    }
}


// abstract class AbstractManager{
    
    
//   protected PDO $db;

//     public function __construct()
//     {
      
//         $host = "db.3wa.io";
//         $port = "3306";
//         $dbname = "samahabozaid_secu_blog";

//         $connexionString = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";

//         $user = "samahabozaid";
//         $password = "0090ee5530a6fe63bdb9556ba9405869";

//         $this->db = new PDO(
//             $connexionString,
//             $user,
//             $password
//             );
            
//               var_dump( $this->db);
//     } 
   
 
// }
// ?>