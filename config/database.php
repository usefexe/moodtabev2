<?php 
$host ='127.0.0.1';
$port = '3306';
$un='root';
$up='12345';
$dbname = 'moodbase';


try{
 $conection = new PDO(
  "mysql:host=$host;port=$port;dbname=$dbname",
  $un,
  $up
 );
 echo 'db conected ';


 
}catch(PDOException $er){
 echo $er->getMessage();
}



?>