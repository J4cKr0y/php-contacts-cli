#php-contacts-cli

Un mini-CRUD en ligne de commande pour gérer des contacts stockés dans un fichier JSON.
Objectif : démontrer la manipulation de fichiers, tableaux, fonctions et types en PHP sans framework.

##🚀 Installation
```
git clone https://github.com/J4cKr0y/php-contacts-cli
cd php-contacts-cli
chmod +x contacts.php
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

##🛠️ Technologies utilisées
- PHP CLI
- json_encode() / json_decode()
- file_put_contents() / file_get_contents()

##🎯 Pourquoi ce projet ?
Un CRUD minimaliste sans framework, parfait pour montrer :
- la manipulation de données JSON,
- la gestion de fichiers,
- la structuration d’un script CLI,

des concepts que l’on retrouve dans Symfony (sérialisation, services, I/O).