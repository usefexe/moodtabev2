<?php 
require_once './config/database.php';
$genre =$_GET['genre'] ?? '';

$selectstm=$conection->query('select genre from morceaux group by genre');
$select = $selectstm->fetchAll();
$stmt = $conection->prepare("select titre , artiste, genre, duree,ecoutes from morceaux where genre like ? ;");
 $stmt->execute(['%'.$genre.'%']);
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


<form>
    <select name="genre" id="" value="<?= $genre ?>">
       <?php foreach($select as $col  ):?>
         <option value="<?= $col['genre'] ?>"><?= $col['genre'] ?></option>
        <?php endforeach?>
    </select>
    <button type="submit" role="submit" name="submit"> submit </button>
</form>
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