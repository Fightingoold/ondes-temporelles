# Ondes Temporelles

Webradio interactive permettant de voyager à travers les décennies musicales (des années 1920 aux années 2020), avec changement dynamique d'ambiance sonore et visuelle, gestion de comptes utilisateurs et espace de commentaires par station.

![Accueil et lecteur Ondes Temporelles](docs/screenshots/accueil.png)

## Aperçu de l'interface

|               Page Concept               |          Espace Connexion / Membre           |
| :--------------------------------------: | :------------------------------------------: |
| ![Concept](docs/screenshots/concept.png) | ![Connexion](docs/screenshots/connexion.png) |

## Fonctionnalités

- **Navigation par décennie (1920–2020)** : chargement asynchrone des radios et bascule dynamique de l'identité graphique (fonds, typographies, visuels) sans rechargement de page.
- **Lecteur audio continu** : contrôle du flux radio en direct avec gestion des états de lecture en JavaScript modulaire.
- **Espace membre** : inscription, connexion, personnalisation de photo de profil et suppression de compte.
- **Interaction communautaire** : publication et suppression de commentaires associés aux radios.

## Stack technique

- **Back-end** : PHP 8.3 (POO, namespaces, PDO avec requêtes préparées), PHPMailer
- **Base de données** : MariaDB 11 / MySQL
- **Front-end** : HTML5, CSS3, JavaScript ES6 modulaire (`fetch` / AJAX)
- **Environnement** : Docker & Docker Compose (Apache + MariaDB)

## Démarrage rapide avec Docker

```bash
git clone [https://github.com/Fightingoold/ondes-temporelles.git](https://github.com/Fightingoold/ondes-temporelles.git)
cd ondes-temporelles
docker compose up -d --build
```
