<?php

declare(strict_types=1);

namespace App\Database;

use PDO;

class Connection
{
    public static function connect(): PDO
    {
        $host = 'localhost'; 
        $dbname = 'logistica';

         $user = 'root';
         $password = '';
       
            $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

            return new PDO ($dsn, $user, $password);

    }

}