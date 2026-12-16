<?php 
require_once './config/database.php';
$stmt = $conection->query('select titre , artiste, genre, duree,ecoutes from morceaux;');
$data = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Document</title>
</head>
<body>
 <table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Artiste</th>
            <th>Genre</th>
            <th>Nombre d'écoutes</th>
             <th>durre</th>
        </tr>
    </thead>
    <tbody>
     <?php foreach($data as $dt): ?>
      <!-- je vois la durée au format `3:34` et non en secondes. Le calcul se fait en PHP. -->
        <tr>
            <td><?= $dt['titre'] ?></td>
            <td><?= $dt['artiste'] ?></td>
            <td><?= $dt['genre'] ?></td>
            <td><?= $dt['ecoutes'] ?></td>
             <td><?=number_format(((int)$dt['ecoutes'])/60,2) .'min' ?></td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
</body>
</html>