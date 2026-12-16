<?php 
$host='127.0.0.1';
$port ='3306';
$user ='root';
$pass='12345';

try{
  $pdo= new PDO(
   "mysql:host=$host;port=$port;charset=utf8mb4",
   $user,
   $pass
  );
  echo  'conested';
}catch(PDOException $ex){
 echo $ex->getMessage();
}

?>