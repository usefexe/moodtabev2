<?php 
require_once './config/database.php';
$id = $_GET['id'];
$stmt = $conection->query("select m.titre , m.artiste  from  playlist_morceaux pm  join morceaux m on m.id = pm.morceau_id  where pm.playlist_id=$id;");
$data =  $stmt->fetchAll();



?>



<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Document</title>
</head>
<body>
 <h1>morceu de playlist </h1>
  <ul>
   <?php foreach($data as $dt):?>
    <li><strong><?= $dt['titre'] ?></strong> : <?= $dt['artiste'] ?></li>
    <?php endforeach;?>
  
  </ul>
</body>
</html>