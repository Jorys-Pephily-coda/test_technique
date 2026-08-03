<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260802174730 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE infos ALTER rank DROP NOT NULL');
        $this->addSql('ALTER TABLE infos ALTER defaite DROP NOT NULL');
        $this->addSql('ALTER TABLE infos ALTER victoire DROP NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE infos ALTER rank SET NOT NULL');
        $this->addSql('ALTER TABLE infos ALTER victoire SET NOT NULL');
        $this->addSql('ALTER TABLE infos ALTER defaite SET NOT NULL');
    }
}
