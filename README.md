# 🥊 Fight World Arena

Site web complet d'une organisation d'événements de MMA : un **front-office** pour les visiteurs (événements, billetterie, actualités, newsletter) et un **back-office** pour l'administration et la modération.

Projet annuel de 1re année à l'ESGI (2025), réalisé **presque entièrement seul** : conception, base de données, développement et mise en production. Seule la maquette Figma a été réalisée par un autre membre du groupe.

> PHP natif · JavaScript · MySQL · HTML / CSS · Apache · OVH — sans framework ni bibliothèque externe

## ✨ Fonctionnalités

### Front-office
- Inscription avec **captcha** et **validation par e-mail**, connexion sécurisée
- **Déconnexion automatique** après une période d'inactivité
- Profil utilisateur avec **avatar personnalisé**
- Liste des événements, achat de billets, actualités, FAQ
- **Moteur de recherche dynamique** en JavaScript (Fetch API)
- Inscription à la **newsletter**
- **Export PDF** des informations personnelles

### Back-office
- Gestion des utilisateurs : création, modification, suppression
- **Rôles et permissions** : utilisateur, modérateur, administrateur, familles de droits
- Gestion des événements, des actualités, des billets et des questions du captcha
- **Journaux d'activité** : connexions, visites, actions d'administration
- Gestion de la newsletter avec historique des envois

## 🔒 Sécurité
- Mots de passe chiffrés avec `password_hash` et vérifiés avec `password_verify`
- Captcha vérifié côté serveur sur les formulaires sensibles
- Requêtes préparées avec PDO contre les injections SQL
- Sessions PHP et contrôle des droits selon le rôle
- Identifiants de connexion séparés du code (`config.php` non publié)

## 🚀 Mise en production
- Déploiement sur un **serveur OVH** (PHP 8)
- **HTTPS** avec certificat SSL
- `.htaccess` : réécriture d'URL, redirection HTTPS, pages d'erreur 404 / 500
- Envoi d'e-mails automatiques

## 🗂️ Structure

    front/            Pages du site et pages d'administration (admin-*.php)
    front/includes/   Connexion à la base de données et captcha
    assets/           Feuilles de style et images

## ⚙️ Lancer le projet en local
1. Installer un serveur local (XAMPP, MAMP ou WAMP).
2. Copier le projet dans le dossier `htdocs`.
3. Créer la base de données dans phpMyAdmin.
4. Copier `front/includes/config.example.php` en `front/includes/config.php` et y renseigner ses identifiants.
5. Ouvrir `http://localhost/php-web-app-2/front/index.php`.

## 📚 Ce que ce projet m'a appris
- Concevoir un projet de A à Z : cahier des charges, MCD, wireframes, charte graphique
- Structurer une application PHP sans framework
- Sécuriser une application web : chiffrement des mots de passe, captcha, droits
- Mettre en production sur un vrai serveur : SSL, `.htaccess`, gestion des erreurs

---
👤 **Amine Aouici** — [CV en ligne](https://amine11171.github.io/cv/) · [GitHub](https://github.com/Amine11171)
