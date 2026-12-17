

### Étape 1 — Créer la base
### Étape 2 — Créer la table auteurs
### Étape 3 — Créer la table livres
## 4. Insérer les données — seed.sql
### Étape 1 — Sélectionner la base
### Étape 2 — Insérer les auteurs

```sql
INSERT INTO auteurs (nom, pays) VALUES
('Leïla Bennis', 'Maroc'),
('Omar Tazi', 'Maroc'),
('Nadia Haddad', 'Tunisie');
```

### Étape 3 — Insérer les livres

```sql
INSERT INTO livres (titre, categorie, pages, auteur_id) VALUES
('Les jardins de Fès', 'roman', 320, 4),
('Le dernier train pour Oujda', 'roman', 410, 4),
('Code et café', 'bd', 96, 2),
('Nuits de Chefchaouen', 'poesie', 120, 2),
('Le souk numérique', 'essai', 210, 2),
('La mer de Djerba', 'roman', 280, 3);
```

### Étape 5 — Vérifier les données



1. INSERT — Insertion multiple
Insérer 3 nouveaux auteurs, puis 6 livres associés à ces auteurs en utilisant des insertions multiples (INSERT INTO ... VALUES).

2. UPDATE — Modification sécurisée
Un livre vient d'être emprunté.
- Afficher le livre concerné avec son id.
- Modifier sa disponibilité à FALSE.
- Utiliser une condition pour cibler uniquement ce livre.

3. DELETE — Suppression sécurisée
Un livre est abîmé et doit être retiré du catalogue.
- Vérifier ses informations avant suppression.
- Supprimer uniquement le livre concerné.

4. WHERE + BETWEEN — Filtrage
Afficher les livres qui possèdent entre 150 et 350 pages.

5. LIKE — Recherche
Afficher les titres des livres contenant le mot « nuit ».

6. ORDER BY + LIMIT — Classement
Afficher les 3 livres ayant le plus grand nombre de pages, du plus long au plus court.

7. COUNT + AVG + ROUND + MAX — Agrégation
Afficher dans un seul résultat :z
- Le nombre total de livres.
- La moyenne des pages.
- Le nombre maximal de pages.
Arrondir la moyenne à l'entier le plus proche.

8. GROUP BY — Regroupement
Afficher pour chaque catégorie :
- Le nombre de livres.
- La moyenne des pages.

9. HAVING — Filtrage des groupes
Afficher uniquement les catégories contenant au moins 2 livres.

10. Challenge final — Statistiques
La bibliothécaire souhaite obtenir un rapport :
- Le nombre de livres par catégorie.
- La moyenne des pages par catégorie.
- Afficher uniquement les catégories dont la moyenne dépasse 200 pages.
- Trier les résultats par moyenne décroissante.

## 7. Questions de compréhension

Répondre avec ses propres mots.

1. Quelle est la différence entre une Primary Key et une Foreign Key ?
2. Pourquoi faut-il insérer les auteurs avant les livres ?
3. Pourquoi `auteur_id` est-il une clé étrangère ?
4. Quelle est la différence entre `WHERE` et `HAVING` ?
5. Quelle est la différence entre `COUNT()`, `AVG()` et `MAX()` ?
6. Quel est le rôle de `GROUP BY` ?
7. Quelle est la différence entre `ASC` et `DESC` ?
8. Pourquoi faut-il toujours utiliser `WHERE` avec UPDATE et DELETE lorsqu'on veut cibler une ligne précise ?
9. Pourquoi MySQL refuse-t-il un auteur inexistant ?
10. Que signifie `ON DELETE CASCADE` ?

---

## 8. Commandes utiles


### Afficher les tables




### Réinitialiser complètement le TP


---

## 9. Checklist finale

- [ ] Créer les deux tables.
- [ ] Comprendre la relation entre les tables.
- [ ] Insérer les auteurs.
- [ ] Insérer les livres.
- [ ] Vérifier les données.
- [ ] Réaliser les UPDATE.
- [ ] Réaliser les DELETE.
- [ ] Utiliser WHERE et LIKE.
- [ ] Utiliser BETWEEN.
- [ ] Utiliser ORDER BY et LIMIT.
- [ ] Utiliser COUNT, AVG, ROUND et MAX.
- [ ] Utiliser GROUP BY et HAVING.
- [ ] Tester les contraintes.
- [ ] Répondre aux questions de compréhension.

**Objectif final :** être capable d'écrire et d'exécuter toutes ces requêtes SQL sans copier les solutions.