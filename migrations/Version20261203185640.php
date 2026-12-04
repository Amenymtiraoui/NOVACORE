<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261203185640 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Schéma du musée : salle, oeuvre, exposition, visite, etape_visite, temoignage, user.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE etape_visite (id INT AUTO_INCREMENT NOT NULL, position INT NOT NULL, texte_guide LONGTEXT NOT NULL, visite_id INT NOT NULL, oeuvre_id INT NOT NULL, UNIQUE INDEX uniq_visite_position (visite_id, position), INDEX IDX_7914A04C1C5DC59 (visite_id), INDEX IDX_7914A0488194DE8 (oeuvre_id), PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $this->addSql('CREATE TABLE exposition (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(200) NOT NULL, slug VARCHAR(220) NOT NULL, description LONGTEXT NOT NULL, type VARCHAR(32) NOT NULL, date_debut DATETIME NOT NULL, date_fin DATETIME DEFAULT NULL, UNIQUE INDEX UNIQ_BC31FD13989D9B62 (slug), PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $this->addSql('CREATE TABLE exposition_oeuvre (exposition_id INT NOT NULL, oeuvre_id INT NOT NULL, INDEX IDX_F81225FD88ED476F (exposition_id), INDEX IDX_F81225FD88194DE8 (oeuvre_id), PRIMARY KEY (exposition_id, oeuvre_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $this->addSql('CREATE TABLE oeuvre (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(200) NOT NULL, slug VARCHAR(220) NOT NULL, annee INT NOT NULL, resume LONGTEXT NOT NULL, histoire LONGTEXT NOT NULL, auteur VARCHAR(180) NOT NULL, type VARCHAR(32) NOT NULL, origine VARCHAR(32) NOT NULL, image VARCHAR(255) DEFAULT NULL, credit_image VARCHAR(255) DEFAULT NULL, texte_alternatif VARCHAR(255) NOT NULL, source VARCHAR(500) DEFAULT NULL, imagine TINYINT NOT NULL, insolite TINYINT NOT NULL, action_proposee LONGTEXT NOT NULL, salle_id INT NOT NULL, UNIQUE INDEX UNIQ_35FE2EFE989D9B62 (slug), INDEX idx_oeuvre_annee (annee), INDEX idx_oeuvre_type (type), INDEX IDX_35FE2EFEDC304035 (salle_id), PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $this->addSql('CREATE TABLE salle (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(140) NOT NULL, slug VARCHAR(160) NOT NULL, description LONGTEXT NOT NULL, couleur VARCHAR(32) NOT NULL, image VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_4E977E5C989D9B62 (slug), PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $this->addSql('CREATE TABLE temoignage (id INT AUTO_INCREMENT NOT NULL, pseudo VARCHAR(80) NOT NULL, message LONGTEXT NOT NULL, date DATETIME NOT NULL, valide TINYINT NOT NULL, oeuvre_id INT DEFAULT NULL, INDEX idx_temoignage_valide (valide), INDEX IDX_BDADBC4688194DE8 (oeuvre_id), PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, UNIQUE INDEX uniq_user_email (email), PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $this->addSql('CREATE TABLE visite (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(200) NOT NULL, description LONGTEXT NOT NULL, duree INT NOT NULL, PRIMARY KEY (id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $this->addSql('ALTER TABLE etape_visite ADD CONSTRAINT FK_7914A04C1C5DC59 FOREIGN KEY (visite_id) REFERENCES visite (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE etape_visite ADD CONSTRAINT FK_7914A0488194DE8 FOREIGN KEY (oeuvre_id) REFERENCES oeuvre (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE exposition_oeuvre ADD CONSTRAINT FK_F81225FD88ED476F FOREIGN KEY (exposition_id) REFERENCES exposition (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE exposition_oeuvre ADD CONSTRAINT FK_F81225FD88194DE8 FOREIGN KEY (oeuvre_id) REFERENCES oeuvre (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE oeuvre ADD CONSTRAINT FK_35FE2EFEDC304035 FOREIGN KEY (salle_id) REFERENCES salle (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE temoignage ADD CONSTRAINT FK_BDADBC4688194DE8 FOREIGN KEY (oeuvre_id) REFERENCES oeuvre (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE etape_visite DROP FOREIGN KEY FK_7914A04C1C5DC59');
        $this->addSql('ALTER TABLE etape_visite DROP FOREIGN KEY FK_7914A0488194DE8');
        $this->addSql('ALTER TABLE exposition_oeuvre DROP FOREIGN KEY FK_F81225FD88ED476F');
        $this->addSql('ALTER TABLE exposition_oeuvre DROP FOREIGN KEY FK_F81225FD88194DE8');
        $this->addSql('ALTER TABLE oeuvre DROP FOREIGN KEY FK_35FE2EFEDC304035');
        $this->addSql('ALTER TABLE temoignage DROP FOREIGN KEY FK_BDADBC4688194DE8');
        $this->addSql('DROP TABLE etape_visite');
        $this->addSql('DROP TABLE exposition');
        $this->addSql('DROP TABLE exposition_oeuvre');
        $this->addSql('DROP TABLE oeuvre');
        $this->addSql('DROP TABLE salle');
        $this->addSql('DROP TABLE temoignage');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE visite');
    }
}
