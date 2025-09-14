<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230220115614 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE point_vente ADD marque_pv_id INT NOT NULL');
        $this->addSql('ALTER TABLE point_vente ADD CONSTRAINT FK_2BBFAADFA776257B FOREIGN KEY (marque_pv_id) REFERENCES marque_pv (id)');
        $this->addSql('CREATE INDEX IDX_2BBFAADFA776257B ON point_vente (marque_pv_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE point_vente DROP FOREIGN KEY FK_2BBFAADFA776257B');
        $this->addSql('DROP INDEX IDX_2BBFAADFA776257B ON point_vente');
        $this->addSql('ALTER TABLE point_vente DROP marque_pv_id');
    }
}
