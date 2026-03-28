<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;


final class Version20260310052344 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create table client, linked table client to table company';
    }

    public function up(Schema $schema): void
    {

        $this->addSql('CREATE TABLE client (id INT AUTO_INCREMENT NOT NULL,
                                            given_name VARCHAR(255) NOT NULL,
                                            email VARCHAR(255) NOT NULL,
                                            created_at DATETIME NOT NULL,
                                            company_id INT NOT NULL,
                                            INDEX IDX_C744045532119A01 (company_id),
                                            PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE client ADD CONSTRAINT FK_C744045532119A01 FOREIGN KEY (company_id) REFERENCES company (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE client DROP FOREIGN KEY FK_C744045532119A01');
        $this->addSql('DROP TABLE client');
    }
}
