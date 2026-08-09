#php-contacts-cli

Un mini-CRUD en ligne de commande pour gérer des contacts stockés dans un fichier JSON.
Objectif : démontrer la manipulation de fichiers, tableaux, fonctions et types en PHP **sans framework**.

> 🌿 **Branche `poo`** : cette branche contient une refonte orientée objet du script CLI initial (procédural). 
Voir la section [🧱 Refactor POO](#-refactor-poo-branche-poo) plus bas pour le détail des changements.

##📂 Structure du projet
```
php-contacts-cli/
│
├── contacts.php                    # Script CLI (routeur, classe ContactsCli)
├── contacts.json                   # Base de données JSON
├── src/
│   ├── Contact.php                 # Entité Contact
│   ├── RepositoryInterface.php     # Contrat de persistance
│   └── ContactRepository.php       # Implémentation JSON du contrat
├── tests/
│   └── ContactsTest.php            # Tests PHPUnit
├── phpunit.xml
├── composer.json
└── Makefile
```

##🚀 Installation
1. Cloner le projet
```
git clone https://github.com/J4cKr0y/php-contacts-cli
cd php-contacts-cli
chmod +x contacts.php
```
2. Installer les dépendances
```
make install
```

##🧰 Commandes disponibles

###➕ Ajouter un contact
```
php contacts.php add "Alice Dupont" "06 12 34 56 78"
```

###📋 Lister les contacts
```
php contacts.php list
```

###🔍 Rechercher un contact
```
php contacts.php search "Alice"
```

###❌ Supprimer un contact
```
php contacts.php delete <ID>
```

##🧱 Refactor POO (branche `poo`)

Le script `contacts.php` était initialement un ensemble de fonctions procédurales manipulant directement le fichier JSON. 
Cette branche le réorganise en plusieurs responsabilités séparées :

- **`App\Contact`** (`src/Contact.php`) — l'entité : porte les données d'un contact (`id`, `name`, `phone`), sait se construire (`create`, `fromArray`), se sérialiser (`toArray`) et vérifier une correspondance de recherche (`matches`).
- **`App\RepositoryInterface`** (`src/RepositoryInterface.php`) — le contrat abstrait de persistance : `findAll`, `add`, `search`, `delete`, sans référence au JSON ni à aucun mécanisme de stockage concret.
- **`App\ContactRepository`** (`src/ContactRepository.php`) — l'implémentation JSON de ce contrat, qui reprend la logique de lecture/écriture de fichier auparavant éparpillée dans les fonctions du script.
- **`ContactsCli`** (dans `contacts.php`) — le routeur CLI : reçoit un `RepositoryInterface` par injection de dépendance et ne connaît plus le détail du stockage.

Ce découpage suit le principe d'inversion des dépendances (le CLI dépend d'une abstraction, pas d'une implémentation) et permet de brancher un autre mécanisme de persistance (SQLite, mémoire pour les tests, etc.) sans toucher à `ContactsCli`.

##🧪 Tests
Les tests utilisent PHPUnit et couvrent les opérations principales : 
ajout, recherche, suppression.
###Lancer les tests
```
make test
```

##🛠️ Makefile
Le Makefile fournit des commandes pratiques :

|	Commande		|	Description						|
|	------------	|	-------							|
|make install		|Installe les dépendances Composer	|
|make test			|Exécute les tests PHPUnit			|
|make run CMD="..."	|Lance le script CLI				|
|make clean			|Supprime les fichiers temporaires	|

##🧠 Concepts démontrés
- Manipulation de fichiers (file_get_contents, file_put_contents)
- Sérialisation JSON (json_encode, json_decode)
- Architecture simple mais modulaire
- Script CLI en PHP
- Tests unitaires avec PHPUnit
- Makefile pour automatiser les tâches
- **(branche `poo`)** Programmation orientée objet : entité, interface, injection de dépendances
- **(branche `poo`)** Principe d'inversion des dépendances (le CLI dépend d'une abstraction `RepositoryInterface`)

##🎯 Pourquoi ce projet ?
Un CRUD minimaliste sans framework, parfait pour montrer :
- la manipulation de données JSON,
- la gestion de fichiers,
- la structuration d’un script CLI,
des concepts que l’on retrouve dans Symfony (sérialisation, services, I/O).

Ce projet m'a permis, en outre, d'aborder : 
- les bases du langage PHP,
- la structuration d’un projet,
- la logique métier isolée et testable,
- les outils professionnels (Composer, PHPUnit, Makefile),
- *(branche `poo`)* le passage d'un script procédural à une architecture orientée objet (entité, interface, dépôt, injection de dépendances).