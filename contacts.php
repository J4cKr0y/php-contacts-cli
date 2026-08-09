#!/usr/bin/env php
<?php

require_once __DIR__ . '/src/Contact.php';
require_once __DIR__ . '/src/RepositoryInterface.php';
require_once __DIR__ . '/src/ContactRepository.php';

use App\ContactRepository;
use App\RepositoryInterface;
use App\Contact;

const FILE_PATH = __DIR__ . '/contacts.json';

/**
 * Petite CLI qui pilote un RepositoryInterface.
 * Ne connaît rien du mécanisme de persistance sous-jacent.
 */
class ContactsCli
{
    public function __construct(private RepositoryInterface $repository)
    {
    }

    public function run(array $argv): void
    {
        $command = $argv[1] ?? null;

        match ($command) {
            'add' => $this->add($argv[2] ?? '', $argv[3] ?? ''),
            'list' => $this->list(),
            'search' => $this->search($argv[2] ?? ''),
            'delete' => $this->delete($argv[2] ?? ''),
            default => $this->usage(),
        };
    }

    private function add(string $name, string $phone): void
    {
        $contact = $this->repository->add($name, $phone);
        echo "✔ Contact ajouté : {$contact->getName()}\n";
    }

    private function list(): void
    {
        $this->printContacts($this->repository->findAll(), "Aucun contact.\n");
    }

    private function search(string $query): void
    {
        $results = $this->repository->search($query);
        $this->printContacts($results, "Aucun résultat pour '$query'.\n");
    }

    private function delete(string $id): void
    {
        if ($this->repository->delete($id)) {
            echo "✔ Contact supprimé.\n";
        } else {
            echo "❌ Aucun contact trouvé avec l'ID $id\n";
        }
    }

    /**
     * @param Contact[] $contacts
     */
    private function printContacts(array $contacts, string $emptyMessage): void
    {
        if (empty($contacts)) {
            echo $emptyMessage;
            return;
        }

        foreach ($contacts as $contact) {
            echo "- $contact\n";
        }
    }

    private function usage(): void
    {
        echo "Usage:\n";
        echo "  php contacts.php add \"Nom\" \"Téléphone\"\n";
        echo "  php contacts.php list\n";
        echo "  php contacts.php search \"Nom\"\n";
        echo "  php contacts.php delete ID\n";
    }
}

$repository = new ContactRepository(FILE_PATH);
$cli = new ContactsCli($repository);
$cli->run($_SERVER['argv']);
