#!/usr/bin/env php
<?php

const FILE_PATH = __DIR__ . '/contacts.json';

/**
 * Charge les contacts depuis le fichier JSON.
 */
function loadContacts(): array {
    if (!file_exists(FILE_PATH)) {
        return [];
    }
    $json = file_get_contents(FILE_PATH);
    return json_decode($json, true) ?: [];
}

/**
 * Sauvegarde les contacts dans le fichier JSON.
 */
function saveContacts(array $contacts): void {
    file_put_contents(FILE_PATH, json_encode($contacts, JSON_PRETTY_PRINT));
}

/**
 * Ajoute un contact.
 */
function addContact(string $name, string $phone): void {
    $contacts = loadContacts();
    $contacts[] = [
        'id' => uniqid(),
        'name' => $name,
        'phone' => $phone,
    ];
    saveContacts($contacts);
    echo "✔ Contact ajouté : $name\n";
}

/**
 * Liste tous les contacts.
 */
function listContacts(): void {
    $contacts = loadContacts();
    if (empty($contacts)) {
        echo "Aucun contact.\n";
        return;
    }

    foreach ($contacts as $c) {
        echo "- [{$c['id']}] {$c['name']} : {$c['phone']}\n";
    }
}

/**
 * Recherche un contact par nom.
 */
function searchContact(string $query): void {
    $contacts = loadContacts();
    $results = array_filter($contacts, fn($c) =>
        stripos($c['name'], $query) !== false
    );

    if (empty($results)) {
        echo "Aucun résultat pour '$query'.\n";
        return;
    }

    foreach ($results as $c) {
        echo "- [{$c['id']}] {$c['name']} : {$c['phone']}\n";
    }
}

/**
 * Supprime un contact par ID.
 */
function deleteContact(string $id): void {
    $contacts = loadContacts();
    $filtered = array_filter($contacts, fn($c) => $c['id'] !== $id);

    if (count($filtered) === count($contacts)) {
        echo "❌ Aucun contact trouvé avec l'ID $id\n";
        return;
    }

    saveContacts(array_values($filtered));
    echo "✔ Contact supprimé.\n";
}

/**
 * Router CLI
 */
$argv = $_SERVER['argv'];
$command = $argv[1] ?? null;

switch ($command) {
    case 'add':
        addContact($argv[2] ?? '', $argv[3] ?? '');
        break;

    case 'list':
        listContacts();
        break;

    case 'search':
        searchContact($argv[2] ?? '');
        break;

    case 'delete':
        deleteContact($argv[2] ?? '');
        break;

    default:
        echo "Usage:\n";
        echo "  php contacts.php add \"Nom\" \"Téléphone\"\n";
        echo "  php contacts.php list\n";
        echo "  php contacts.php search \"Nom\"\n";
        echo "  php contacts.php delete ID\n";
        break;
}
