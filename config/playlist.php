<?php 
require_once './config/database.php';
 $stmt = $conection->query('select p.nom ,p.id, u.pseudo, p.mood from playlist p join utilisateurs u on p.utilisateur_id  = u.id;');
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
 <div class="overflow-x-auto bg-slate-900 border border-slate-800 rounded-2xl">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-slate-800 text-xs uppercase tracking-wider text-slate-400 bg-slate-950/50">
                <th class="py-4 px-6">Nom</th>
                <th class="py-4 px-6">Mood</th>
                <th class="py-4 px-6">Créateur</th>

            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800 text-sm">
            <?php foreach ($data as $da): ?>
                <tr class="hover:bg-slate-800/50 transition">
                    <td class="py-4 px-6 font-medium text-white">
                      <a href="plalistdetails.php?id=<?=  $da['id']?>">  <?= htmlspecialchars($da['nom']) ?> </a>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">
                            <?= htmlspecialchars($da['mood']) ?>
                        </span>
                    </td>
                    <td class="py-4 px-6 text-slate-300">
                        <?= htmlspecialchars($da['pseudo']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>




