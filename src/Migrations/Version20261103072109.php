<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261103072109 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE adherent (id INT AUTO_INCREMENT NOT NULL, numero_adherent VARCHAR(30) NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, date_naissance DATE NOT NULL, telephone VARCHAR(20) DEFAULT NULL, adresse LONGTEXT NOT NULL, code_postal VARCHAR(5) NOT NULL, ville VARCHAR(100) NOT NULL, statut VARCHAR(20) NOT NULL, utilisateur_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_90D3F06031C43700 (numero_adherent), UNIQUE INDEX UNIQ_90D3F060E7927C74 (email), UNIQUE INDEX UNIQ_90D3F060FB88E14F (utilisateur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE beneficiaire (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, date_naissance DATE NOT NULL, lien_parente VARCHAR(30) NOT NULL, numero_securite_social VARCHAR(15) DEFAULT NULL, actif TINYINT NOT NULL, adherent_id INT NOT NULL, INDEX IDX_B140D80225F06C53 (adherent_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE contrat (id INT AUTO_INCREMENT NOT NULL, date_debut DATE NOT NULL, date_fin DATE DEFAULT NULL, statut VARCHAR(20) NOT NULL, montant_cotisation NUMERIC(10, 2) NOT NULL, date_creation DATE NOT NULL, adherent_id INT NOT NULL, formule_id INT NOT NULL, INDEX IDX_6034999325F06C53 (adherent_id), INDEX IDX_603499932A68F4D1 (formule_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE formule (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, description LONGTEXT NOT NULL, montant_mensuel NUMERIC(10, 2) NOT NULL, taux_remboursement INT NOT NULL, actif TINYINT NOT NULL, date_creation DATE NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE adherent ADD CONSTRAINT FK_90D3F060FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE beneficiaire ADD CONSTRAINT FK_B140D80225F06C53 FOREIGN KEY (adherent_id) REFERENCES adherent (id)');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_6034999325F06C53 FOREIGN KEY (adherent_id) REFERENCES adherent (id)');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_603499932A68F4D1 FOREIGN KEY (formule_id) REFERENCES formule (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE adherent DROP FOREIGN KEY FK_90D3F060FB88E14F');
        $this->addSql('ALTER TABLE beneficiaire DROP FOREIGN KEY FK_B140D80225F06C53');
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_6034999325F06C53');
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_603499932A68F4D1');
        $this->addSql('DROP TABLE adherent');
        $this->addSql('DROP TABLE beneficiaire');
        $this->addSql('DROP TABLE contrat');
        $this->addSql('DROP TABLE formule');
    }
}
