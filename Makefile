# Fichier : Makefile

PHP=php
PHPUNIT=vendor/bin/phpunit
SCRIPT=contacts.php

# Couleurs 
GREEN=\033[0;32m
NC=\033[0m

.PHONY: help install test run clean

help:
    @echo "Commandes disponibles :"
    @echo "  make install     - Installe les dépendances (composer)"
    @echo "  make test        - Lance la suite de tests PHPUnit"
    @echo "  make run CMD=... - Exécute le script CLI"
    @echo "  make clean       - Supprime les fichiers temporaires"

install:
    composer install
    @echo "$(GREEN)? Dépendances installées$(NC)"

test:
    $(PHPUNIT)
    @echo "$(GREEN)? Tests exécutés$(NC)"

run:
    $(PHP) $(SCRIPT) $(CMD)

clean:
    rm -f tests/contacts_test.json
    @echo "$(GREEN)? Nettoyage effectué$(NC)"