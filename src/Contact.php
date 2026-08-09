<?php

namespace App;

use Ramsey\Uuid\Uuid;

/**
 * Représente un contact.
 */
class Contact
{
    public function __construct(
        private string $id,
        private string $name,
        private string $phone,
    ) {
    }

    public static function create(string $name, string $phone): self
    {
        return new self(Uuid::uuid4()->toString(), $name, $phone);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? Uuid::uuid4()->toString(),
            $data['name'] ?? '',
            $data['phone'] ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
        ];
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function matches(string $query): bool
    {
        return stripos($this->name, $query) !== false;
    }

    public function __toString(): string
    {
        return "[{$this->id}] {$this->name} : {$this->phone}";
    }
}
