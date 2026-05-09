<?php

namespace App;

class Contacts
{
    private string $file;

    public function __construct(string $file)
    {
        $this->file = $file;
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }
    }

    public function load(): array
    {
        return json_decode(file_get_contents($this->file), true) ?: [];
    }

    public function save(array $contacts): void
    {
        file_put_contents($this->file, json_encode($contacts, JSON_PRETTY_PRINT));
    }

    public function add(string $name, string $phone): array
    {
        $contacts = $this->load();
        $contact = [
            'id' => uniqid(),
            'name' => $name,
            'phone' => $phone,
        ];
        $contacts[] = $contact;
        $this->save($contacts);
        return $contact;
    }

    public function search(string $query): array
    {
        return array_values(array_filter(
            $this->load(),
            fn($c) => stripos($c['name'], $query) !== false
        ));
    }

    public function delete(string $id): bool
    {
        $contacts = $this->load();
        $filtered = array_filter($contacts, fn($c) => $c['id'] !== $id);

        if (count($filtered) === count($contacts)) {
            return false;
        }

        $this->save(array_values($filtered));
        return true;
    }
}
