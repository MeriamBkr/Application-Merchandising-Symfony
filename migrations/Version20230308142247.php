<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230308142247 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE visite (id INT AUTO_INCREMENT NOT NULL, compagne_id INT NOT NULL, produit_id INT NOT NULL, nom VARCHAR(255) NOT NULL, photo VARCHAR(255) NOT NULL, date_prise_photo DATE NOT NULL, prix DOUBLE PRECISION NOT NULL, ordre INT NOT NULL, INDEX IDX_B09C8CBB8EB43C7 (compagne_id), UNIQUE INDEX UNIQ_B09C8CBBF347EFB (produit_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE visite ADD CONSTRAINT FK_B09C8CBB8EB43C7 FOREIGN KEY (compagne_id) REFERENCES compagne (id)');
        $this->addSql('ALTER TABLE visite ADD CONSTRAINT FK_B09C8CBBF347EFB FOREIGN KEY (produit_id) REFERENCES produit (id)');
        $this->addSql('ALTER TABLE point_vente CHANGE longitude longitude INT NOT NULL, CHANGE latitude latitude INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE visite DROP FOREIGN KEY FK_B09C8CBB8EB43C7');
        $this->addSql('ALTER TABLE visite DROP FOREIGN KEY FK_B09C8CBBF347EFB');
        $this->addSql('DROP TABLE visite');
        $this->addSql('ALTER TABLE point_vente CHANGE longitude longitude DOUBLE PRECISION NOT NULL, CHANGE latitude latitude DOUBLE PRECISION NOT NULL');
    }
}
