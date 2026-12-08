# Ondes Temporelles

Webradio interactive permettant de voyager à travers les décennies musicales (des années 1920 à aujourd'hui) avec lecture audio persistante, filtrage multi-critères et espace membre.

> **Démo en ligne :** [Tester l'application sur mon portfolio](https://simonvialelle.fr)

---

### Fonctionnalités principales

- **Exploration chronologique :** Navigation fluide entre 11 décennies (1920–2020) avec changement dynamique d'ambiance visuelle.
- **Lecteur audio persistant :** Architecture modulaire JavaScript maintenant la lecture et le filtrage sans rechargement brutal.
- **Espace membre sécurisé :** Inscription avec validation stricte, confirmation par e-mail (PHPMailer / SMTP), authentification PDO et gestion du profil.
- **Interactions sociales :** Système de favoris (`LIKE_RADIO`) et d'espace commentaires par station.

---

### Architecture & Base de données

L'application repose sur une architecture **PHP 8 / PDO** couplée à une base relationnelle **MySQL / MariaDB** et une interface **Tailwind CSS** + **JavaScript ES6 modulaires** :

- **`EPOQUE` & `RADIO` :** Relation _Many-to-Many_ via la table associative `APPARTENIR` permettant d'associer une même webradio à plusieurs décennies.
- **`USER`, `LIKE_RADIO` & `COMMENTAIRE` :** Gestion des interactions utilisateurs avec contraintes d'intégrité référentielle (`ON DELETE CASCADE`).

![Modèle Conceptuel de Données](docs/modele-BDD.png)

---

### Stack technique

- **Back-end :** PHP 8 (POO, PDO, Sessions), PHPMailer
- **Base de données :** MySQL / MariaDB
- **Front-end :** HTML5, Tailwind CSS, JavaScript (Modules ES6)

---

### Installation en local

1. **Cloner le dépôt**
   ```bash
   git clone [https://github.com/Fightingoold/ondes-temporelles.git](https://github.com/Fightingoold/ondes-temporelles.git)
   cd ondes-temporelles
   ```
