<?php 
require_once './config/database.php';
$genre =$_GET['genre'] ?? '';
$titre =$_GET['titre']??'';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id = $_POST['id'];
    $stmt=$conection->prepare('delete from morceaux where id = ?;');
    $stmt->execute([$id]);
    echo 'deleted succses';
};

$selectstm=$conection->query('select genre from morceaux group by genre');
$select = $selectstm->fetchAll();
$stmt = $conection->prepare("select id, titre , artiste, genre, duree,ecoutes from morceaux where genre like ? and titre like ? ;");
 $stmt->execute(['%'.$genre.'%','%'.$titre.'%']);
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
        <?php if (empty($select)):?>
            <strong> acuune morceaux disponible </strong>
            <?php endif ?>
       <?php foreach($select as $col  ):?>
         <option value="<?= $col['genre'] ?>"><?= $col['genre'] ?></option>
        <?php endforeach?>
    </select>
    <button type="submit" role="submit" name="submit"> submit </button>
    
</form>
<form>
    <input type="text" placeholder="saiser un titire" name="titre">
    <button type="submit">submit</button>
</form>
 <table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Artiste</th>
            <th>Genre</th>
            <th>Nombre d'écoutes</th>
             <th>durre</th>
             <th>action</th>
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
             <td><?=number_format(((int)$dt['duree'])/60,2) .'min' ?></td>
             <td style="display: flex; gap:4px;"><form method="post"><button  type="submit">supprimer</button>
            <input type="hidden" value="<?= $dt['id'] ?> " name='id'/>
            </form>
        <form method="post"><button  type="submit">ecouter </button>
            <input type="hidden" value="<?= $dt['id'] ?> " name='idtoedite'/>
            </form>
        </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
</body>
</html>