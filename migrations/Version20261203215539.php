<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
use Symfony\Component\String\Slugger\AsciiSlugger;

/**
 * Ajoute l'identifiant d'URL (slug) des visites guidées.
 *
 * Les visites sont adressables par leur titre plutôt que par un numéro :
 * /visites/le-tour-des-six-salles, et non plus /visites/18.
 */
final class Version20261203215539 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute la colonne « slug » à la table visite et la remplit à partir du titre.';
    }

    public function up(Schema $schema): void
    {
        // La colonne est d'abord ajoutée sans contrainte : les visites déjà
        // enregistrées ont besoin d'un identifiant avant de devenir uniques.
        $this->addSql('ALTER TABLE visite ADD slug VARCHAR(255) DEFAULT NULL');
    }

    /**
     * Remplissage et contraintes, une fois la colonne en place.
     *
     * Cette étape se joue après l'exécution des requêtes ajoutées par up().
     */
    public function postUp(Schema $schema): void
    {
        // Remplissage : l'identifiant est déduit du titre, exactement comme
        // l'administration le fait pour les salles, les œuvres et les expositions.
        $slugger = new AsciiSlugger();

        foreach ($this->connection->fetchAllAssociative('SELECT id, titre FROM visite') as $ligne) {
            $slug = $slugger->slug((string) $ligne['titre'])->lower()->toString();

            if ('' === $slug) {
                $slug = 'visite-'.$ligne['id'];
            }

            $this->connection->update('visite', ['slug' => $slug], ['id' => $ligne['id']]);
        }

        // La colonne devient obligatoire, et son unicité est garantie.
        $this->connection->executeStatement(
            'ALTER TABLE visite CHANGE slug slug VARCHAR(255) NOT NULL'
        );
        $this->connection->executeStatement(
            'CREATE UNIQUE INDEX UNIQ_B09C8CBB989D9B62 ON visite (slug)'
        );
    }

    public function down(Schema $schema): void
    {
        $this->connection->executeStatement('DROP INDEX UNIQ_B09C8CBB989D9B62 ON visite');
        $this->connection->executeStatement('ALTER TABLE visite DROP slug');
    }
}
