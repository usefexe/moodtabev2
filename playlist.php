<?php 
require_once './config/database.php';
 $stmt = $conection->query('select p.nom , u.pseudo, p.mood from playlist p join utilisateurs u on p.utilisateur_id  = u.id;');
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
 <li>
  <?php foreach($data as $da):?>
   <article class="bg-slate-900 border border-slate-800 rounded-2xl p-6 hover:border-indigo-500/60 transition flex flex-col justify-between">
    <div>
        <div class="flex items-center justify-between gap-2 mb-4">
            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">
                <?= $da['mood'] ?>
            </span>
        </div>
        <h2 class="text-xl font-bold text-white mb-2">
            <?= $da['nom'] ?>
        </h2>
    </div>

    <div class="pt-4 mt-4 border-t border-slate-800 flex items-center justify-between text-sm text-slate-400">
        <span><?= $da['pseudo'] ?></span>
        <span class="font-medium text-slate-200">Youssef</span>
    </div>
</article>

  <?php endforeach ?>
 </li>
</body>
</html>




