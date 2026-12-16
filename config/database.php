<?php 
$host ='127.0.0.1';
$port = '3306';
$un='root';
$up='12345';


try{
 $conection = new PDO(
  "mysql:host=$host;port=$port",
  $un,
  $up
 );
 echo 'db conected ';
}catch(PDOException $er){
 echo $er->getMessage();
}

?>