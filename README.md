# Otaku List

Application web de gestion d'animes et de mangas, réalisée en Laravel dans le cadre de la ressource **R3.01 – Développement web** (BUT Informatique, 2ᵉ année).

Otaku List permet de consulter un catalogue d'œuvres (animes, mangas…), leurs épisodes, leurs genres et leur studio, de suivre ses propres lectures et de publier des avis notés.

## Équipe

- Thomas Barloy
- Maxence Beauvais
- Kevin Dubreucq
- Lucas Vanstraceele

## Fonctionnalités

### Catalogue des œuvres
- Liste des œuvres sous forme de cartes, avec **filtre par statut**.
- Fiche détaillée de chaque œuvre : image (fichier local ou URL externe), titre original, type, auteur, année, statut, nombre de tomes et d'épisodes, description, **genres** et **studio**.
- Création, modification et suppression des œuvres (contributeurs et administrateurs), avec sélection des genres.

### Épisodes
- Liste des épisodes sur la fiche d'une œuvre et page de détail de chaque épisode.
- Ajout, modification et suppression des épisodes.

### Lectures (suivi personnel)
- Dans son profil, chaque utilisateur suit ses œuvres avec un statut : **En cours**, **Terminé** ou **À voir**, et une note personnelle.
- Ajout, modification et suppression via des fenêtres modales.

### Avis
- Sur la fiche d'une œuvre, la section « Avis des lecteurs » affiche les avis et la **note moyenne** en étoiles.
- Un utilisateur connecté peut publier **un avis par œuvre** (titre, note de 1 à 5, commentaire) avec le bouton « Donner mon avis ».
- Les avis de l'utilisateur sont aussi listés dans son profil.

### Comptes utilisateurs
- Inscription, connexion, mot de passe oublié et réinitialisation (Laravel Fortify).
- Page de profil (prénom, nom, e-mail, date d'inscription) et modification du profil et du mot de passe.

### Interface
- Thème sombre, en-tête fixe avec mise en évidence de la page courante, menu utilisateur déroulant.
- Messages de confirmation et d'erreur (alertes), fenêtres modales de confirmation avant suppression.

## Rôles et droits

| Action | Visiteur | Utilisateur | Contributeur | Administrateur |
|---|:-:|:-:|:-:|:-:|
| Voir la liste des œuvres | ✅ | ✅ | ✅ | ✅ |
| Voir la fiche d'une œuvre | | ✅ | ✅ | ✅ |
| Créer / modifier / supprimer une œuvre | | | ✅ | ✅ |
| Ajouter un épisode | | | ✅ | ✅ |
| Modifier / supprimer un épisode | | | ses épisodes | ✅ |
| Gérer ses lectures | | ✅ | ✅ | ✅ |
| Publier un avis (1 par œuvre) | | ✅ | ✅ | ✅ |
| Modifier / supprimer un avis | | le sien | le sien | ✅ |

Les lectures ne sont visibles que par leur propriétaire ; les avis sont visibles par tous.

## Base de données

Tables principales : `users`, `oeuvres`, `studios`, `episodes`, `genres`.

Relations :
- **Studio 1 – N Œuvres** et **Œuvre 1 – N Épisodes** ;
- **Œuvres N – N Genres** via la table pivot `genre_oeuvre` ;
- **Users N – N Œuvres** via deux tables pivot avec attributs et **clé primaire composée** `(oeuvre_id, user_id)` :
  - `lectures` (statut, note personnelle) – modèle `Lecture` ;
  - `avis` (titre, contenu, note de 1 à 5) – modèle `Avis`.

Les modèles `Avis` et `Lecture` héritent de `Pivot`. C'est pourquoi les routes identifient un avis ou une lecture par le couple `{oeuvre}` + `{user}` plutôt que par un `id`.

## Technologies

- PHP 8.3+ / **Laravel 13**, Laravel Fortify (authentification)
- Blade (composants), **Tailwind CSS 4**, Alpine.js, Font Awesome
- Vite
- SQLite (par défaut)

## Installation

Prérequis : PHP 8.3+, Composer, Node.js et npm.

```bash
git clone https://gitlab.univ-artois.fr/lucas_vanstraceele/projet-otaku-list.git
cd projet-otaku-list

# dépendances, .env, clé d'application, migrations, build des assets
composer setup

# données de démonstration (utilisateurs, studios, œuvres, épisodes, genres, avis, lectures)
php artisan db:seed
```

Lancer le serveur de développement :

```bash
composer dev
```

Le site est ensuite accessible sur <http://localhost:8000>.

Pour repartir d'une base propre : `php artisan migrate:fresh --seed` (⚠️ efface toutes les données).

## Comptes de test

Créés par `UserSeeder` (mot de passe : `password`) :

| E-mail | Rôle |
|---|---|
| `test@example.com` | utilisateur |
| `contributeur@example.com` | contributeur |
| `admin@example.com` | administrateur |

## Tests

```bash
composer test
```

## Versions (tags)

Les différentes versions livrées du projet (jalons) sont disponibles ici :
<https://gitlab.univ-artois.fr/lucas_vanstraceele/projet-otaku-list/-/tags>
