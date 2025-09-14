<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230222142325 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE appartenance (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, groupe_merchandiser_id INT NOT NULL, date_debut DATE NOT NULL, date_fin DATE NOT NULL, INDEX IDX_B1E34A6BA76ED395 (user_id), INDEX IDX_B1E34A6BE303DEB1 (groupe_merchandiser_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE appartenance ADD CONSTRAINT FK_B1E34A6BA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE appartenance ADD CONSTRAINT FK_B1E34A6BE303DEB1 FOREIGN KEY (groupe_merchandiser_id) REFERENCES groupe_merchandiser (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE appartenance DROP FOREIGN KEY FK_B1E34A6BA76ED395');
        $this->addSql('ALTER TABLE appartenance DROP FOREIGN KEY FK_B1E34A6BE303DEB1');
        $this->addSql('DROP TABLE appartenance');
    }
}
