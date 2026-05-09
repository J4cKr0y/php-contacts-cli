#php-contacts-cli

Un mini-CRUD en ligne de commande pour gérer des contacts stockés dans un fichier JSON.
Objectif : démontrer la manipulation de fichiers, tableaux, fonctions et types en PHP **sans framework**.

##📂 Structure du projet
```
php-contacts-cli/
│
├── contacts.php              # Script CLI
├── contacts.json             # Base de données JSON
├── src/
│   └── Contacts.php          # Logique métier testable
├── tests/
│   └── ContactsTest.php      # Tests PHPUnit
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
- les outils professionnels (Composer, PHPUnit, Makefile).