
# Site vitrine – Mairie de Diendé

Application PHP 8.1+ / MySQL (WAMP) avec espace d'administration.
Le site est préconfiguré avec le nom « Mairie de Diendé », modifiable dans l'administration.

## Installation locale (WAMP)
1. Décompresser le dossier `mairie_diende_vitrine` dans `C:\wamp64\www\`.
2. Démarrer WAMP (icône verte).
3. Ouvrir phpMyAdmin : `http://localhost/phpmyadmin`.
4. Dans phpMyAdmin, importer directement `database/mairie_diende.sql` (le script crée et sélectionne la base dédiée `mairie_diende_vitrine`). Ne pas importer dans une base déjà utilisée par une autre application.
5. La base dédiée créée par le script est `mairie_diende_vitrine`. Elle est séparée des autres applications de la mairie. Vérifier `config/database.php` (par défaut utilisateur `root`, mot de passe vide).
6. Ouvrir `http://localhost/mairie_diende_vitrine/`.
7. Connexion administration : `http://localhost/mairie_diende_vitrine/admin/login.php`

## Premier compte administrateur
Identifiant : `admin`
Mot de passe : `Mairie@2026!`

Changez immédiatement ce mot de passe dans Administration > Mon compte.
Le mot de passe initial est haché dans la base. Changez-le dès la première connexion.

## Fonctionnalités
- Actualités et communiqués
- Décisions du conseil municipal
- Projets et réalisations
- Démarches administratives et services municipaux
- Transparence : budgets, programmes et documents publics
- Présentation de la commune, patrimoine et potentialités
- Galerie photos
- Messages envoyés depuis le formulaire de contact
- Tableau de bord et gestion sécurisée par rôles (administrateur / éditeur)
- Recherche, pagination, publication/dépublication, téléversement d'images et PDF

## Sécurité et exploitation
- PDO et requêtes préparées, jetons CSRF, échappement HTML, contrôle d'accès.
- Formats autorisés pour les images : JPG, PNG, WEBP ; documents : PDF.
- En production : utiliser HTTPS, changer le mot de passe initial, créer des sauvegardes régulières,
  supprimer les comptes inutilisés et configurer les paramètres SMTP si l'envoi de courriels est ajouté.
- Les données et textes fournis sont des exemples à remplacer par les informations officielles de la commune.
- Bootstrap est chargé depuis un CDN ; une connexion Internet est nécessaire pour le style complet.


## Fichiers de l’administration
Le dossier `admin/` contient la connexion, le tableau de bord, la gestion des contenus, les messages, les paramètres, les comptes utilisateurs, le changement de mot de passe et la déconnexion. Les fichiers communs nécessaires sont dans `config/`, `includes/` et `assets/css/admin.css`.


## Personnaliser la photo d'accueil et la présentation du maire

1. Connectez-vous à l'espace administration avec un compte administrateur.
2. Ouvrez **Paramètres du site**.
3. Dans **Images de la page d'accueil**, choisissez la photo de la mairie pour l'arrière-plan et la photo du maire.
4. Renseignez ou modifiez le nom, l'année d'élection et le texte de présentation du maire.
5. Cliquez sur **Enregistrer les paramètres**. Les images JPG, PNG et WEBP de 8 Mo maximum sont acceptées.

La page d'accueil affiche désormais la rubrique **Le mot du maire**. Les valeurs initiales indiquent Doura CISSE, élu en 2022 ; sa photo doit être ajoutée depuis l'administration.
