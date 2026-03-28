<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260310003520 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Created table user';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL,
                                            given_name VARCHAR(255) NOT NULL,
                                            email VARCHAR(255) NOT NULL,
                                            created_at DATETIME NOT NULL,
                                            roles JSON NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE `user`');
    }
}
