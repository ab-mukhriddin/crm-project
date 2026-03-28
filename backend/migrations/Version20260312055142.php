<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260312055142 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add column password in table client';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE client ADD password VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE client DROP password');
    }
}
