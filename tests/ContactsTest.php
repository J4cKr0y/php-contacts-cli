<?php

use PHPUnit\Framework\TestCase;
use App\Contacts;

class ContactsTest extends TestCase
{
    private string $tmpFile;
    private Contacts $contacts;

    protected function setUp(): void
    {
        $this->tmpFile = __DIR__ . '/contacts_test.json';
        if (file_exists($this->tmpFile)) {
            unlink($this->tmpFile);
        }
        $this->contacts = new Contacts($this->tmpFile);
    }

    public function testAddContact(): void
    {
        $contact = $this->contacts->add("Alice", "0600000000");

        $this->assertArrayHasKey('id', $contact);
        $this->assertSame("Alice", $contact['name']);
        $this->assertSame("0600000000", $contact['phone']);

        $all = $this->contacts->load();
        $this->assertCount(1, $all);
    }

    public function testSearchContact(): void
    {
        $this->contacts->add("Alice Dupont", "0601");
        $this->contacts->add("Bob Martin", "0602");

        $results = $this->contacts->search("Alice");

        $this->assertCount(1, $results);
        $this->assertSame("Alice Dupont", $results[0]['name']);
    }

    public function testDeleteContact(): void
    {
        $c = $this->contacts->add("Charlie", "0603");

        $deleted = $this->contacts->delete($c['id']);
        $this->assertTrue($deleted);

        $all = $this->contacts->load();
        $this->assertCount(0, $all);
    }

    public function testDeleteUnknownContact(): void
    {
        $deleted = $this->contacts->delete("unknown-id");
        $this->assertFalse($deleted);
    }
}
