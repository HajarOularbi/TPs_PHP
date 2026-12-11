# TPs PHP & MySQL

Ce dépôt regroupe six travaux pratiques réalisés en PHP, HTML, CSS et MySQL dans le cadre de l'apprentissage du développement web côté serveur.

## 📚 Liste des travaux pratiques

| TP | Sujet | Technologies | Base de données |
|---|---|---|---|
| TP01 | CRUD | PHP, HTML, CSS, MySQL | Oui |
| TP02 | CAPTCHA | PHP, HTML, CSS | Non |
| TP03 | Chat | PHP, HTML, CSS, MySQL | Oui |
| TP04 | Formulaire | PHP, HTML, CSS | Non |
| TP05 | Session | PHP, HTML, CSS, MySQL | Oui |
| TP06 | Upload de fichiers | PHP, HTML, CSS, MySQL | Oui |

## 🌿 Organisation des branches Git

Chaque TP est disponible dans une branche indépendante :

- `main` : branche principale.
- `tp01_crud` : gestion CRUD.
- `tp02_captcha` : système CAPTCHA.
- `tp03_chat` : application de chat.
- `tp04_formulaire` : gestion des formulaires.
- `tp05_session` : gestion des sessions.
- `tp06_upload` : téléchargement et gestion des fichiers.

Pour consulter un TP, sélectionnez sa branche correspondante sur GitHub.

## ⚙️ Prérequis

Avant de commencer, installez :

- [XAMPP](https://www.apachefriends.org/)
- Un navigateur web (Chrome, Firefox, etc.).
- Un éditeur de code (Visual Studio Code recommandé).

## 🚀 Installation et exécution

### 1. Décompresser les fichiers

Décompressez le ZIP du TP souhaité dans le dossier `htdocs` de XAMPP.

**Sur Windows :**
```text
C:\xampp\htdocs\
```

**Sur macOS :**
```text
/Applications/XAMPP/htdocs/
```

**Important :** Le dossier doit porter exactement le nom du TP (par exemple `tp01_crud`). Si l'archive contient un dossier à l'intérieur d'un autre dossier du même nom, déplacez le dossier intérieur directement dans `htdocs`.

### 2. Démarrer XAMPP

Dans le panneau de contrôle XAMPP :

- Démarrez **Apache**.
- Démarrez **MySQL** uniquement pour les TP qui utilisent une base de données.

### 3. Configurer la base de données

Pour les TP01, TP03, TP05 et TP06 :

1. Ouvrez phpMyAdmin : http://localhost/phpmyadmin
2. Sélectionnez l'onglet **Importer**.
3. Choisissez le fichier `database.sql` situé dans le dossier du TP.
4. Lancez l'importation.

Les TP02 (CAPTCHA) et TP04 (Formulaire) ne nécessitent aucune base de données.

### 4. Ouvrir le TP dans le navigateur

| TP | Adresse locale | MySQL |
|---|---|---|
| TP01 CRUD | http://localhost/tp01_crud/ | Oui |
| TP02 CAPTCHA | http://localhost/tp02_captcha/ | Non |
| TP03 Chat | http://localhost/tp03_chat/ | Oui |
| TP04 Formulaire | http://localhost/tp04_formulaire/ | Non |
| TP05 Session | http://localhost/tp05_session/login.php | Oui |
| TP06 Upload | http://localhost/tp06_upload/ | Oui |

## Technologies utilisées

- **PHP** : programmation côté serveur.
- **HTML5** : structure des pages web.
- **CSS3** : mise en forme et design.
- **MySQL** : gestion des bases de données.
- **XAMPP** : environnement de développement local.
- **Git & GitHub** : gestion des versions et des branches.

## Auteur

**Hajar Oularbi**

GitHub : [HajarOularbi](https://github.com/HajarOularbi)

---

*Projet réalisé dans le cadre des travaux pratiques de développement web avec PHP et MySQL.*