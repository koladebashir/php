<?php
declare(strict_types=1);

namespace App\Models;

class User {
    private array $mailbox = [];

    public function __construct(
        private string $name,
        private string $email
    ) {}

    public function __toString() : string {
        return $this->name;
    }

    public function addToMailbox(string $message) : void {
        $this->mailbox[] = $message;
    }

    public function getMail() : void {
        var_dump($this->mailbox);
    }
}