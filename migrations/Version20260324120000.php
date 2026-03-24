<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260324120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create building and person tables';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE building (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, address VARCHAR(255) NOT NULL, floors INTEGER NOT NULL)');
        $this->addSql('CREATE TABLE person (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, building_id INTEGER NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, FOREIGN KEY (building_id) REFERENCES building(id))');
        $this->addSql('CREATE INDEX idx_person_building ON person(building_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE person');
        $this->addSql('DROP TABLE building');
    }
}
