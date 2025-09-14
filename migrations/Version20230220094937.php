<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230220094937 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE marque_pv (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE point_vente ADD marque_pv_id INT NOT NULL');
        $this->addSql('ALTER TABLE point_vente ADD CONSTRAINT FK_2BBFAADFA776257B FOREIGN KEY (marque_pv_id) REFERENCES marque_pv (id)');
        $this->addSql('CREATE INDEX IDX_2BBFAADFA776257B ON point_vente (marque_pv_id)');
        $this->addSql('ALTER TABLE produit ADD CONSTRAINT FK_29A5EC27FCF77503 FOREIGN KEY (societe_id) REFERENCES societe (id)');
        $this->addSql('CREATE INDEX IDX_29A5EC27FCF77503 ON produit (societe_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE point_vente DROP FOREIGN KEY FK_2BBFAADFA776257B');
        $this->addSql('DROP TABLE marque_pv');
        $this->addSql('ALTER TABLE produit DROP FOREIGN KEY FK_29A5EC27FCF77503');
        $this->addSql('DROP INDEX IDX_29A5EC27FCF77503 ON produit');
        $this->addSql('DROP INDEX IDX_2BBFAADFA776257B ON point_vente');
        $this->addSql('ALTER TABLE point_vente DROP marque_pv_id');
    }
}
