<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260806194658 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE university (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, country VARCHAR(100) NOT NULL, city VARCHAR(100) DEFAULT NULL, website VARCHAR(255) DEFAULT NULL, email VARCHAR(180) DEFAULT NULL, phone VARCHAR(50) DEFAULT NULL, ranking INT DEFAULT NULL, status VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE professor ADD university_id INT DEFAULT NULL, DROP university');
        $this->addSql('ALTER TABLE professor ADD CONSTRAINT FK_790DD7E3309D1878 FOREIGN KEY (university_id) REFERENCES university (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_790DD7E3309D1878 ON professor (university_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE university');
        $this->addSql('ALTER TABLE professor DROP FOREIGN KEY FK_790DD7E3309D1878');
        $this->addSql('DROP INDEX IDX_790DD7E3309D1878 ON professor');
        $this->addSql('ALTER TABLE professor ADD university VARCHAR(255) NOT NULL, DROP university_id');
    }
}
