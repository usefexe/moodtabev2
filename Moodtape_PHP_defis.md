# Moodtape en PHP — défis

Votre base `moodtape` est prête : vous allez maintenant l'afficher et la faire vivre dans une page web, avec PHP. HTML simple, sans framework, et pas besoin de CSS au début.

**Lancer le projet :** créez un dossier `moodtape-php`, puis lancez `php -S localhost:8000` dans ce dossier.

> Le conteneur `moodtape-db` doit tourner : `docker start moodtape-db` si besoin.

---

## Niveau 0 — Se connecter

- **En tant que développeur·se**, je crée `config/database.php`, qui se connecte à la base `moodtape` avec PDO (`127.0.0.1`, port `3306`, `utf8mb4`, mode exceptions).
- **En tant que développeur·se**, j'affiche « Connected » si la connexion marche, et « Not connected » avec le message d'erreur sinon.

## Niveau 1 — Afficher

- **En tant qu'utilisateur·rice**, je vois la liste des playlists avec leur nom, leur créateur et leur mood (`playlists.php`).
- **En tant qu'utilisateur·rice**, je vois tous les morceaux dans un tableau HTML : titre, artiste, genre et nombre d'écoutes (`morceaux.php`).
- **En tant qu'utilisateur·rice**, je vois la durée au format `3:34` et non en secondes. Le calcul se fait en PHP.

*Notions : `query`, `fetchAll`, `foreach`, `htmlspecialchars()`.*

## Niveau 2 — Filtrer avec l'URL

- **En tant qu'utilisateur·rice**, je clique sur une playlist et je vois seulement ses morceaux (`playlist.php?id=2`).
- **En tant qu'utilisateur·rice**, je choisis un genre dans une liste déroulante, et seuls les morceaux de ce genre s'affichent.
- **En tant qu'utilisateur·rice**, je tape un mot dans une barre de recherche et je vois les titres qui le contiennent.
- **En tant qu'utilisateur·rice**, si l'`id` de la playlist n'existe pas, je vois « Playlist introuvable » et non une page blanche.

*Notions : `$_GET`, formulaire en `method="get"`, requêtes préparées (`prepare` + `execute`), `LIKE`.*

## Niveau 3 — Ajouter avec un formulaire

- **En tant que créateur·rice**, j'ajoute un morceau avec un formulaire : titre, artiste, genre, durée et playlist (liste déroulante remplie depuis la base).
- **En tant que créateur·rice**, si le titre est vide ou si la durée n'est pas un nombre supérieur à 0, je vois un message d'erreur, et ce que j'avais tapé reste dans le formulaire.
- **En tant que créateur·rice**, après l'ajout, je reviens sur la liste des morceaux et je vois « Morceau ajouté ».

*Notions : `$_POST`, `$_SERVER['REQUEST_METHOD']`, validation en PHP, `INSERT` préparé, `header('Location: ...')`.*

## Niveau 4 — Modifier et supprimer

- **En tant qu'utilisateur·rice**, je clique sur un bouton « ▶ J'écoute » à côté d'un morceau, et son nombre d'écoutes augmente de 1.
- **En tant que créateur·rice**, je supprime un morceau avec un bouton « Supprimer ».

*Notions : formulaire `POST` avec un champ caché `id`, `UPDATE` et `DELETE` préparés. Jamais de suppression par un simple lien `GET`.*

## Niveau 5 — Statistiques

- **En tant que membre de l'équipe**, je vois une page `stats.php` avec :
  - le nombre total de morceaux et de playlists ;
  - la durée totale du catalogue, au format `2 h 15 min` ;
  - le Top 5 des morceaux les plus écoutés ;
  - le nombre de morceaux par genre.

*Notions : `COUNT`, `SUM`, `GROUP BY`, `fetchColumn()`, calculs en PHP.*

## Bonus

- **En tant qu'utilisateur·rice**, je vois la durée totale de chaque playlist à côté de son nom (`JOIN` + `SUM`).
- **En tant que développeur·se**, je mets le menu dans `includes/header.php`, et chaque page l'inclut avec `require`.
- **En tant qu'utilisateur·rice**, j'ai une page jolie, avec un peu de CSS.

---

## Règles

- Toute donnée qui vient de l'utilisateur passe par une **requête préparée**.
- Tout ce qui est affiché passe par **`htmlspecialchars()`**.
- Un commit par niveau terminé.
