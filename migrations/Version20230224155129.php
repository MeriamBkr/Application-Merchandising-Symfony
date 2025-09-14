<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230224155129 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE compagne (id INT AUTO_INCREMENT NOT NULL, groupe_merchandiser_id INT NOT NULL, nom VARCHAR(255) NOT NULL, INDEX IDX_3A4264BE303DEB1 (groupe_merchandiser_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE compagne_produit (compagne_id INT NOT NULL, produit_id INT NOT NULL, INDEX IDX_405AF66F8EB43C7 (compagne_id), INDEX IDX_405AF66FF347EFB (produit_id), PRIMARY KEY(compagne_id, produit_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE compagne_point_vente (compagne_id INT NOT NULL, point_vente_id INT NOT NULL, INDEX IDX_C3E4D8258EB43C7 (compagne_id), INDEX IDX_C3E4D825EFA24D68 (point_vente_id), PRIMARY KEY(compagne_id, point_vente_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE groupe_merch (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE compagne ADD CONSTRAINT FK_3A4264BE303DEB1 FOREIGN KEY (groupe_merchandiser_id) REFERENCES groupe_merchandiser (id)');
        $this->addSql('ALTER TABLE compagne_produit ADD CONSTRAINT FK_405AF66F8EB43C7 FOREIGN KEY (compagne_id) REFERENCES compagne (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE compagne_produit ADD CONSTRAINT FK_405AF66FF347EFB FOREIGN KEY (produit_id) REFERENCES produit (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE compagne_point_vente ADD CONSTRAINT FK_C3E4D8258EB43C7 FOREIGN KEY (compagne_id) REFERENCES compagne (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE compagne_point_vente ADD CONSTRAINT FK_C3E4D825EFA24D68 FOREIGN KEY (point_vente_id) REFERENCES point_vente (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE compagne DROP FOREIGN KEY FK_3A4264BE303DEB1');
        $this->addSql('ALTER TABLE compagne_produit DROP FOREIGN KEY FK_405AF66F8EB43C7');
        $this->addSql('ALTER TABLE compagne_produit DROP FOREIGN KEY FK_405AF66FF347EFB');
        $this->addSql('ALTER TABLE compagne_point_vente DROP FOREIGN KEY FK_C3E4D8258EB43C7');
        $this->addSql('ALTER TABLE compagne_point_vente DROP FOREIGN KEY FK_C3E4D825EFA24D68');
        $this->addSql('DROP TABLE compagne');
        $this->addSql('DROP TABLE compagne_produit');
        $this->addSql('DROP TABLE compagne_point_vente');
        $this->addSql('DROP TABLE groupe_merch');
    }
}
