<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260310031003 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add colum password in table company';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE company ADD password VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE company DROP password');
    }
}
