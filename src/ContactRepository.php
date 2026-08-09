<?php

namespace App;

/**
 * Dépôt de contacts persisté dans un fichier JSON.
 */
class ContactRepository implements RepositoryInterface
{
    public function __construct(private string $filePath)
    {
        if (!file_exists($this->filePath)) {
            $this->write([]);
        }
    }

    public function findAll(): array
    {
        return array_map(
            fn(array $data) => Contact::fromArray($data),
            $this->read(),
        );
    }

    public function add(string $name, string $phone): Contact
    {
        $contact = Contact::create($name, $phone);

        $contacts = $this->read();
        $contacts[] = $contact->toArray();
        $this->write($contacts);

        return $contact;
    }

    public function search(string $query): array
    {
        return array_values(array_filter(
            $this->findAll(),
            fn(Contact $c) => $c->matches($query),
        ));
    }

    public function delete(string $id): bool
    {
        $contacts = $this->read();
        $filtered = array_filter($contacts, fn(array $c) => $c['id'] !== $id);

        if (count($filtered) === count($contacts)) {
            return false;
        }

        $this->write(array_values($filtered));
        return true;
    }

    /**
     * Charge le tableau brut de contacts depuis le fichier JSON.
     */
    private function read(): array
    {
        $json = file_get_contents($this->filePath);
        return json_decode($json, true) ?: [];
    }

    /**
     * Écrit le tableau brut de contacts dans le fichier JSON.
     */
    private function write(array $contacts): void
    {
        file_put_contents($this->filePath, json_encode($contacts, JSON_PRETTY_PRINT));
    }
}
