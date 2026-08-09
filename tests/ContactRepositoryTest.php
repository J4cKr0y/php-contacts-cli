<?php

use PHPUnit\Framework\TestCase;
use App\Contact;
use App\ContactRepository;

class ContactRepositoryTest extends TestCase
{
    private string $tmpFile;
    private ContactRepository $repository;

    protected function setUp(): void
    {
        $this->tmpFile = __DIR__ . '/contacts_test.json';
        if (file_exists($this->tmpFile)) {
            unlink($this->tmpFile);
        }
        $this->repository = new ContactRepository($this->tmpFile);
    }

    protected function tearDown(): void
    {
        if (file_exists($this->tmpFile)) {
            unlink($this->tmpFile);
        }
    }

    public function testAddContact(): void
    {
        $contact = $this->repository->add("Alice", "0600000000");

        $this->assertInstanceOf(Contact::class, $contact);
        $this->assertNotEmpty($contact->getId());
        $this->assertSame("Alice", $contact->getName());
        $this->assertSame("0600000000", $contact->getPhone());

        $all = $this->repository->findAll();
        $this->assertCount(1, $all);
    }

    public function testSearchContact(): void
    {
        $this->repository->add("Alice Dupont", "0601");
        $this->repository->add("Bob Martin", "0602");

        $results = $this->repository->search("Alice");

        $this->assertCount(1, $results);
        $this->assertSame("Alice Dupont", $results[0]->getName());
    }

    public function testDeleteContact(): void
    {
        $c = $this->repository->add("Charlie", "0603");

        $deleted = $this->repository->delete($c->getId());
        $this->assertTrue($deleted);

        $all = $this->repository->findAll();
        $this->assertCount(0, $all);
    }

    public function testDeleteUnknownContact(): void
    {
        $deleted = $this->repository->delete("unknown-id");
        $this->assertFalse($deleted);
    }
}
