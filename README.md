# GSB : application web MVC et API REST en PHP

Application web du **laboratoire pharmaceutique GSB** (Galaxy Swiss Bourdin), cas d'étude du BTS SIO. Elle présente le catalogue de médicaments avec leurs interactions et permet d'inscrire les utilisateurs aux activités du laboratoire (conférences, séminaires).

> Projet d'équipe réalisé en mars–avril 2025 par **Walid, Yanis et Hawed** (BTS SIO). Dossier de conception (MCD/MLD, backlog, charte graphique, enchaînement des écrans) dans le dépôt [Projets-SIO](https://github.com/Walid1506/Projets-SIO).

## Fonctionnalités

- **Médicaments** : fiche de chaque médicament (description, effets thérapeutiques et secondaires) et liste de ses **interactions médicamenteuses**
- **Activités** : catalogue des événements et formulaire d'inscription
  - doublons détectés (« Vous êtes déjà inscrit à cette activité »)
- **Accueil** et **mentions légales**
- **API REST JSON**, consommée par les vues :

| Endpoint | Méthode | Description |
|---|---|---|
| `API/apiMed.php?type=medicaments[&id=…]` | GET | Médicaments (tous ou un seul, avec interactions) |
| `API/apiMed.php?type=interactions[&idMedicament=…]` | GET | Interactions médicamenteuses |
| `API/apiAct.php[?id=…]` | GET | Activités |
| `API/apiUtil.php[?id=…]` | GET | Utilisateurs (sans mot de passe) |
| `API/apiIns.php` | POST | Inscription `idUtilisateur`, `idActivite` (400 si doublon ou saisie invalide) |

## Architecture

Architecture **MVC** : le contrôleur et les vues ne lisent jamais la base directement. Ils passent par l'API REST, qui est la seule à utiliser PDO.

```text
php/
├── index.php              Routeur (?action=MD | AC | ML | ACC)
├── config.php             Configuration (BDD, URL de l'API) et helper e()
├── controleur/            Fonctions associées aux actions
├── modele/                Appels HTTP vers l'API
├── vue/                   Pages (Bootstrap)
├── API/                   Endpoints REST (PDO, requêtes préparées)
└── gsb.sql                Schéma et jeu de données
```

```text
Navigateur ─► index.php ─► contrôleur ─► vue ──HTTP──► API/*.php ──PDO──► MySQL (gsb)
```

## Stack

PHP 8 (PDO), MySQL 8, Bootstrap, HTML/CSS. Développé sur un serveur local de type WAMP/XAMPP.

## Sécurité

- Requêtes **préparées** PDO sur tous les paramètres
- Sorties HTML échappées (`htmlspecialchars` via le helper `e()`)
- Mots de passe jamais renvoyés par l'API
- Erreurs SQL journalisées côté serveur, message générique côté client
- Identifiants de base hors du code versionné (`config.local.php` ou variables `GSB_*`)

## Installation

### Avec WAMP / XAMPP

1. Copier le dossier `php/` dans `www/` (WAMP) ou `htdocs/` (XAMPP), pour qu'il soit servi sur `http://localhost/php/`.
2. Créer la base `gsb` et importer `php/gsb.sql` (phpMyAdmin ou `mysql -u root gsb < php/gsb.sql`).
3. Si vos identifiants MySQL ou vos chemins diffèrent, copier `php/config.local.example.php` en `php/config.local.php` et l'adapter.
4. Ouvrir `http://localhost/php/index.php`.

### Avec le serveur intégré de PHP

```bash
mysql -u root -e "CREATE DATABASE gsb" && mysql -u root gsb < php/gsb.sql

PHP_CLI_SERVER_WORKERS=4 \
GSB_API_BASE_URL=http://127.0.0.1:8000/php/API/ \
php -S 127.0.0.1:8000 -t .
```

Puis ouvrir `http://127.0.0.1:8000/php/index.php`. Il faut plusieurs workers, car les vues appellent l'API sur le même serveur.

## Équipe

Walid ALI ([@Walid1506](https://github.com/Walid1506)), Yanis, Hawed.
