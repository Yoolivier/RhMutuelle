<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261105130537 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE cotisation (id INT AUTO_INCREMENT NOT NULL, periode DATE NOT NULL, date_echeance DATE NOT NULL, montant_du NUMERIC(10, 2) NOT NULL, montant_paye NUMERIC(10, 2) NOT NULL, statut VARCHAR(30) NOT NULL, date_creation DATETIME NOT NULL, contrat_id INT NOT NULL, UNIQUE INDEX uniq_cotisation_contrat_periode (contrat_id, periode), INDEX IDX_AE64D2ED1823061F (contrat_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE paiement (id INT AUTO_INCREMENT NOT NULL, date_paiement DATETIME NOT NULL, montant NUMERIC(10, 2) NOT NULL, mode_paiement VARCHAR(30) NOT NULL, reference VARCHAR(100) DEFAULT NULL, commentaire LONGTEXT DEFAULT NULL, cotisation_id INT NOT NULL, INDEX IDX_B1DC7A1E3EAA84B1 (cotisation_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE cotisation ADD CONSTRAINT FK_AE64D2ED1823061F FOREIGN KEY (contrat_id) REFERENCES contrat (id)');
        $this->addSql('ALTER TABLE paiement ADD CONSTRAINT FK_B1DC7A1E3EAA84B1 FOREIGN KEY (cotisation_id) REFERENCES cotisation (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cotisation DROP FOREIGN KEY FK_AE64D2ED1823061F');
        $this->addSql('ALTER TABLE paiement DROP FOREIGN KEY FK_B1DC7A1E3EAA84B1');
        $this->addSql('DROP TABLE cotisation');
        $this->addSql('DROP TABLE paiement');
    }
}
