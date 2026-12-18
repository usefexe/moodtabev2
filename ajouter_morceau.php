<?php
require_once './config/database.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $titre = trim($_POST['titre']??'');
 $artiste =trim( $_POST['artiste']??'');
 $genre = trim($_POST['genre']??'');
 $duree=trim($_POST['duree']??'');
 $anee_sortie =trim($_POST['annee_sortie']??'')?:null;
if($titre !== '' && $artiste !== '' && $genre !== '' && $duree !== ''){
 $stmt= $conection->prepare('insert into morceaux (titre,artiste,genre,duree,annee_sortie) values(?,?,?,?,?)');
 $stmt->execute([$titre,$artiste,$genre,$duree,$anee_sortie]);
 header("Location: http://localhost:8000/morceaux.php");

};
   
};



?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
 <title>Document</title>
</head>
<body>
<form  method="POST" class="max-w-lg mx-auto bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-5 text-slate-100 mt-20">
    <!-- Titre -->
    <div>
        <label for="titre" class="block text-sm font-medium text-slate-300 mb-1.5 ">
            Titre <span class="text-rose-400">*</span>
        </label>
        <input
            type="text"
            id="titre"
            name="titre"
            maxlength="100"
            required
            placeholder="Ex: Midnight Rain"
            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition"
        >
    </div>

    <!-- Artiste -->
    <div>
        <label for="artiste" class="block text-sm font-medium text-slate-300 mb-1.5">
            Artiste <span class="text-rose-400">*</span>
        </label>
        <input
            type="text"
            id="artiste"
            name="artiste"
            maxlength="100"
            required
            placeholder="Ex: ElGrandeToto"
            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition"
        >
    </div>

    <!-- Genre (ENUM) -->
    <div>
        <label for="genre" class="block text-sm font-medium text-slate-300 mb-1.5">
            Genre <span class="text-rose-400">*</span>
        </label>
        <select
            id="genre"
            name="genre"
            required
            class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white focus:outline-none focus:border-indigo-500 transition"
        >
            <option value="" disabled selected>-- Choisir un genre --</option>
            <option value="Rap">Rap</option>
            <option value="Pop">Pop</option>
            <option value="Rai">Rai</option>
            <option value="Gnaoua">Gnaoua</option>
            <option value="Chaabi">Chaabi</option>
            <option value="Electro">Electro</option>
            <option value="Lo-fi">Lo-fi</option>
            <option value="R&B">R&B</option>
        </select>
    </div>

    <!-- Durée + Année de sortie -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="duree" class="block text-sm font-medium text-slate-300 mb-1.5">
                Durée (en secondes) <span class="text-rose-400">*</span>
            </label>
            <input
                type="number"
                id="duree"
                name="duree"
                min="1"
                required
                placeholder="Ex: 185"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition"
            >
        </div>

        <div>
            <label for="annee_sortie" class="block text-sm font-medium text-slate-300 mb-1.5">
                Date de sortie
            </label>
            <input
                type="date"
                id="annee_sortie"
                name="annee_sortie"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border border-slate-700 text-white focus:outline-none focus:border-indigo-500 transition"
            >
        </div>
    </div>

    <!-- Bouton Submit -->
    <button
        type="submit"
        class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 font-semibold text-white transition cursor-pointer"
    >
        Ajouter le morceau
    </button>
</form>

</body>
</html>