# test_technique - Jorys Pephily

# Projet Symfony 7 + PHP 8.3.7 + PostgreSQL (Docker)

Ce projet tourne entièrement dans des conteneurs Docker : PHP/Symfony, PostgreSQL, et Adminer pour gérer la base facilement depuis le navigateur.

Je n'ai malheureusement pas eu le temps de faire un front correct mais jr vous promet de faire mieux

[Lien github](https://github.com/Jorys-Pephily-coda/test_technique)

## Prérequis

Il te faut Docker installé sur ta machine.

👉 [Télécharger Docker](https://www.docker.com/products/docker-desktop/)

- **Linux** : installe Docker Engine + le plugin Docker Compose (inclus dans Docker Desktop si tu préfères une interface graphique).
- **Windows** : installe **Docker Desktop** (le lien ci-dessus). Il installe automatiquement Docker Compose. Docker Desktop nécessite WSL2 (Windows Subsystem for Linux) — l'installateur te guide pour l'activer si besoin.

## 1. Configuration

Le projet utilise un fichier `.env` pour stocker la configuration (identifiants de base de données, ports, etc.). Un fichier d'exemple est fourni.

Renomme `.env.example` en `.env` :

**Linux / macOS (bash) :**
```bash
cp .env.example .env
```

**Windows (PowerShell) :**
```powershell
Copy-Item .env.example .env
```

**Windows (invite de commandes classique) :**
```cmd
copy .env.example .env
```

Tu peux ensuite modifier les valeurs dans `.env` si besoin (mots de passe, ports...), mais les valeurs par défaut fonctionnent directement pour un lancement en local.

## 2. Lancer le projet

Depuis un terminal, à la racine du projet (là où se trouve `docker-compose.yml`) :

**Linux / macOS :**
```bash
docker compose up -d
```

**Windows :**
```powershell
docker compose up -d
```

*(La commande est identique sur Windows depuis PowerShell ou l'invite de commandes, tant que Docker Desktop est lancé. Certains anciens tutoriels utilisent `docker-compose` avec un tiret — sur les versions récentes de Docker Desktop, `docker compose` sans tiret est la bonne syntaxe.)*

Le `-d` lance les conteneurs en arrière-plan (detached). Pour voir les logs en direct, tu peux ajouter `docker compose logs -f` dans un autre terminal, ou lancer sans `-d`.

## 3. Accéder au site

Une fois les conteneurs démarrés (ça peut prendre quelques dizaines de secondes la première fois) :

| Service | URL |
|---|---|
| **Application Symfony** | [http://localhost:8000](http://localhost:8000) |
| **Adminer** (gestion de la base de données) | [http://localhost:8090](http://localhost:8090) |

## 4. Utiliser Adminer

Adminer permet de consulter et modifier la base de données PostgreSQL depuis le navigateur, sans ligne de commande.

1. Va sur [http://localhost:8090](http://localhost:8090)
2. Remplis le formulaire de connexion :
   - **Système** : PostgreSQL
   - **Serveur** : `postgres`
   - **Utilisateur** : la valeur de `DB_USER` dans ton `.env`
   - **Mot de passe** : la valeur de `DB_PASSWORD` dans ton `.env`
   - **Base de données** : la valeur de `DB_NAME` dans ton `.env`
3. Clique sur **Se connecter**

Tu peux ensuite parcourir les tables, exécuter des requêtes SQL, insérer/modifier des lignes, etc.

## Commandes utiles

Exécuter une commande Symfony (par exemple une migration) dans le conteneur :

```bash
docker exec -it symfony_app php bin/console <ta-commande>
```

Exemple pour lancer les migrations :
```bash
docker exec -it symfony_app php bin/console doctrine:migrations:migrate
```

Ouvrir un terminal interactif dans le conteneur :
```bash
docker exec -it symfony_app bash
```

Arrêter les conteneurs :
```bash
docker compose down
```