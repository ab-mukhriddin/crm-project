<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;


final class Version20260310235445 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'add a column updated_at to the tables user, client, company';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE client DROP FOREIGN KEY `FK_C744045532119A01`');
        $this->addSql('ALTER TABLE client ADD updated_at DATETIME NOT NULL');
        $this->addSql('DROP INDEX idx_c744045532119a01 ON client');
        $this->addSql('CREATE INDEX IDX_C7440455979B1AD6 ON client (company_id)');
        $this->addSql('ALTER TABLE client ADD CONSTRAINT `FK_C744045532119A01` FOREIGN KEY (company_id) REFERENCES company (id)');
        $this->addSql('ALTER TABLE company ADD updated_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE user ADD updated_at DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE client DROP FOREIGN KEY FK_C7440455979B1AD6');
        $this->addSql('ALTER TABLE client DROP updated_at');
        $this->addSql('DROP INDEX idx_c7440455979b1ad6 ON client');
        $this->addSql('CREATE INDEX IDX_C744045532119A01 ON client (company_id)');
        $this->addSql('ALTER TABLE client ADD CONSTRAINT FK_C7440455979B1AD6 FOREIGN KEY (company_id) REFERENCES company (id)');
        $this->addSql('ALTER TABLE company DROP updated_at');
        $this->addSql('ALTER TABLE `user` DROP updated_at');
    }
}
