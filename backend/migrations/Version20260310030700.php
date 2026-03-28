<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260310030700 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create table company';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE company (id INT AUTO_INCREMENT NOT NULL,
                                             name VARCHAR(255) NOT NULL,
                                             email VARCHAR(255) NOT NULL,
                                             created_at DATETIME NOT NULL,
                                             PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE company');
    }
}
