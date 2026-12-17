# NCIS: Beyond the Badge

Prototype de jeu narratif fan-made inspiré de NCIS : Enquêtes spéciales. Projet non officiel, sans affiliation avec CBS/Paramount ou les ayants droit.

## Installation locale (PHP)

1. Installe XAMPP, WAMP ou MAMP avec PHP 8.0+.
2. Décompresse `ncis_beyond_the_badge.zip`.
3. Place le dossier `ncis_beyond_the_badge` dans le répertoire web local :
   - XAMPP Windows : `C:\xampp\htdocs\`
   - MAMP : `htdocs/`
4. Démarre Apache.
5. Ouvre `http://localhost/ncis_beyond_the_badge/`.

Aucune base de données n'est nécessaire pour cette première version. Les données de jeu sont conservées dans la session PHP du navigateur. Pour réinitialiser une partie, ferme la session ou vide les cookies du site.

## Fonctionnalités présentes

- Tableau de bord et accès rapide aux agents.
- Conversations simulées avec 7 personnages.
- Progression d'affinité sauvegardée dans la session PHP.
- Page Relations avec jauges d'affinité.
- Première affaire jouable : consultation de trois indices et choix d'une théorie.
- Téléphone avec aperçu de messages.
- Profil avec nom de recrue modifiable.
- Interface responsive sombre, violet et rose néon.

## À savoir sur les conversations

Les réponses des personnages sont actuellement générées par un petit système de répliques prédéfinies côté PHP. Le site fonctionne donc sans clé API, mais ce n'est pas encore une IA conversationnelle comparable à Character.AI. Pour obtenir de vraies conversations libres, il faudra connecter ultérieurement un fournisseur de modèle IA via un endpoint serveur sécurisé. Ne place jamais une clé API dans `assets/js/app.js` ou dans le code visible du navigateur.

## Arborescence

- `index.php` : interface principale.
- `api/chat.php` : traitement des messages et affinités.
- `api/action.php` : indices, théorie d'enquête et profil.
- `data/characters.php` : personnages et répliques.
- `data/cases.php` : données de l'affaire.
- `includes/functions.php` : fonctions PHP communes.
- `assets/css/style.css` : design et responsive.
- `assets/js/app.js` : navigation et interactions.

## Personnalisation

Modifie `data/characters.php` pour ajouter des agents, leurs rôles, leurs répliques et leur affinité initiale. Ajoute les affaires dans `data/cases.php`, puis crée leurs éléments d'interface et leurs actions dans `index.php` / `api/action.php`.
