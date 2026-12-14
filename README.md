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

# dépendances, .env, clé d'application, migrations, lien public/storage, build des assets
# (sans le lien public/storage, les images des œuvres ne s'affichent pas : `php artisan storage:link` pour le recréer)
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

- Jalon 1 : https://gitlab.univ-artois.fr/lucas_vanstraceele/projet-otaku-list/-/tree/jalon-1?ref_type=tags
- Jalon 2 : https://gitlab.univ-artois.fr/lucas_vanstraceele/projet-otaku-list/-/tree/jalon-2?ref_type=tags
- Jalon 3 : https://gitlab.univ-artois.fr/lucas_vanstraceele/projet-otaku-list/-/tree/jalon-3?ref_type=tags
- Jalon 4 : https://gitlab.univ-artois.fr/lucas_vanstraceele/projet-otaku-list/-/tree/jalon-4?ref_type=tags
- Jalon 5 : https://gitlab.univ-artois.fr/lucas_vanstraceele/projet-otaku-list/-/tree/jalon-5?ref_type=tags


# Répartition des tâches sur le 2ème rendu de projet :

# OTAKULIST (Rapport)

**Formation :** BUT 2A

**Membres du groupe :**
- BARLOY Thomas
- BEAUVAIS Maxence
- DUBREUCQ Kévin
- VANSTRACEELE Lucas

---

## Répartition des tâches et suivi des tickets

| Nom | Tâche | Ticket | Visé par |
| :--- | :--- | :--- | :--- |
| **Kévin** | Créez les règles de routage. | #10 | Lucas |
| **Kévin** | Utilisez la fabrique pour générer des données factices. | #14 | Maxence |
| **Kévin** | Utilisez la fabrique pour générer des données factices. | #15 | Thomas |
| **Kévin** | Créez le composant Blade `<x-alert>` dans votre projet OtakuList. | #27 | Thomas |
| **Kévin** | Ajoutez le composant `<x-alert>` dans les layouts `layout.app` et `layout.guest` pour afficher les messages d'erreur de validation. | #29 | Maxence |
| **Kévin** | Personnalisez l'email de réinitialisation du mot de passe en modifiant la méthode `toMailUsing` de la classe `Illuminate\Auth\Notifications\ResetPassword`. | #58 | Maxence |
| **Kévin** | Contrôle d'accès des œuvres | #69 | Maxence |
| **Kévin** | Relations Eloquent et composants Blade | #71 | Thomas |
| **Kévin** | Mise en place des tables, fabrique et seeder supplémentaires pour gérer les genres, les avis et les lectures. | #74 | Lucas |
| **Maxence** | Mettez en place une base de données sqlite pour stocker les œuvres. | #11 | Lucas |
| **Maxence** | Créez une entité `Oeuvre` avec une migration, un modèle, une fabrique et un seeder. | #12 | Kévin |
| **Maxence** | Modifiez les fichiers créés pour définir les attributs de la classe `Oeuvre`. | #13 | Lucas |
| **Maxence** | Créez un contrôleur `OeuvreController` pour gérer les œuvres. | #16 | Thomas |
| **Maxence** | Ajoutez ou vérifiez que vous avez les icônes associées dans le menu de votre application. | #25 | Lucas |
| **Maxence** | Créez le fichier `app/Actions/Fortify/AttemptToAuthenticate.php` pour gérer l'authentification de l'utilisateur et ajouter des messages d'erreur personnalisés. | #37 | Kévin |
| **Maxence** | Modifiez le fichier `app/Providers/FortifyServiceProvider.php` pour utiliser votre fichier de gestion de requête de connexion et votre fichier de gestion de l'authentification. | #38 | Lucas |
| **Maxence** | Créez la vue `forgot-password.blade.php` et la vue `reset-password.blade.php`. | #46 | Kévin |
| **Maxence** | Créez le contrôleur `ProfilController` pour gérer le profil de l'utilisateur. | #51 | Kévin |
| **Maxence** | Créez les vues `show.blade.php` et `edit.blade.php` pour afficher et modifier le profil de l'utilisateur. | #52 | Thomas |
| **Maxence** | Ajoutez les routes pour gérer le profil de l'utilisateur. | #53 | Lucas |
| **Maxence** | Modification de la routes pour les œuvres. | #59 | Thomas |
| **Maxence** | Ajoutez les méthodes create et store dans le contrôleur OeuvreController pour gérer la création d'une œuvre. | #61 | Maxence |
| **Maxence** | Création d'une œuvre | #65 | Kévin |
| **Maxence** | Modification d'une œuvre | #66 | Thomas |
| **Maxence** | feat(ui): composants studio, episode, episode-card, episode-list et intégration show | #73 | Lucas |
| **Maxence** | Dépôt et affichage des avis | #77 | Lucas |
| **Lucas** | Modifiez la méthode `index` du contrôleur `OeuvreController` pour qu'elle puisse récupérer la liste des films filtrée en fonction d'un critère de recherche (par exemple le statut ou la date de sortie). | #21 | Kévin |
| **Lucas** | Modifiez la vue pour afficher un formulaire de recherche. | #22 | Thomas |
| **Lucas** | Modifiez la méthode `index` du contrôleur `OeuvreController` pour qu'elle puisse récupérer la liste des œuvres filtrée en fonction d'un critère de recherche ou de la valeur d'un cookie. | #23 | Maxence |
| **Lucas** | Modifiez le fichier `resources/css/app.js` pour importer les styles de FontAwesome. | #24 | Kévin |
| **Lucas** | Méthode show dans OeuvreController avec la vues oeuvre.show | #60 | Kévin |
| **Lucas** | Fiabiliser le modèle Oeuvre | #63 | Maxence |
| **Lucas** | Détail d'une œuvre | #64 | Thomas |
| **Lucas** | Migration studios, refonte oeuvres et relations de base | #70 | Lucas |
| **Lucas** | Association des genres aux œuvres | #75 | Maxence |
| **Thomas** | Créez une règle de routage pour accéder à la liste des œuvres. | #17 | Kévin |
| **Thomas** | Créez un composant Blade `oeuvre-card.blade.php` pour afficher une œuvre et qui sera utilisée dans le composant de la question suivante. | #18 | Maxence |
| **Thomas** | Créez un composant Blade `oeuvre-grid.blade.php` pour afficher la liste des œuvres sous la forme de grille et qui utilise le composant Blade `oeuvre-card.blade.php`. | #19 | Maxence |
| **Thomas** | Créez une page qui liste les œuvres en utilisant les composants Blade. | #20 | Lucas |
| **Thomas** | Configurez Fortify pour activer l'inscription, la connexion (uniquement dans un premier temps). | #30 | Kévin |
| **Thomas** | Créez les vues pour la connexion et l'inscription des utilisateurs. | #32 | Lucas |
| **Thomas** | Après la connexion, redirigez l'utilisateur vers la page d'accueil. | #34 | Maxence |
| **Thomas** | Créez le fichier `app/Http/Requests/LoginRequest.php` pour gérer la validation de la requête de connexion et ajouter des messages d'erreur personnalisés. | #36 | Lucas |
| **Thomas** | Modifiez le menu de navigation pour afficher le lien de déconnexion si l'utilisateur est connecté. | #40 | Kévin |
| **Thomas** | Modifiez le menu de navigation pour afficher les liens de connexion et d'inscription si l'utilisateur n'est pas connecté. | #41 | Kévin |
| **Thomas** | Modifiez la vue `register.blade.php` pour ajouter les champs `nom` et `prenom` (et supprimer `name`). | #42 | Lucas |
| **Thomas** | Modifiez la méthode `create` de la classe `App\Actions\Fortify\CreateNewUser` pour ajouter les champs `nom` et `prenom`. | #43 | Maxence |
| **Thomas** | Modifiez les règles de validation pour ajouter les champs `nom` et `prenom`. | #44 | Kévin |
| **Thomas** | Ajoutez des messages d'erreur personnalisés pour les champs `nom` et `prenom` et les autres champs. | #45 | Lucas |
| **Thomas** | Créez le composant `partials.flash-messages` pour afficher les messages de la session. | #56 | Maxence |
| **Thomas** | Incluez le composant `partials.flash-messages` dans le layout `layout.app` ou `layout.guest` pour afficher les messages de la session. | #57 | Kévin |
| **Thomas** | Créez la vue oeuvres.create pour afficher le formulaire de création d’une œuvre. | #62 | - |
| **Thomas** | Suppression avec confirmation | #67 | Kévin |
| **Thomas** | Rôles utilisateurs | #68 | Kévin |
| **Thomas** | EpisodePolicy + CRUD | #72 | Maxence |
| **Thomas** | Tableau de bord des lectures en cours | #76 | Kévin |

