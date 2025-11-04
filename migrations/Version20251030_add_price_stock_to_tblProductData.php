<?php

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251030_add_price_stock_to_tblProductData extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add decProductCost and intProductStock to tblProductData';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE tblProductData ADD decProductCost DECIMAL(10,2) NOT NULL DEFAULT 0.00');
        $this->addSql('ALTER TABLE tblProductData ADD intProductStock INT NOT NULL DEFAULT 0');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE tblProductData DROP decProductCost');
        $this->addSql('ALTER TABLE tblProductData DROP intProductStock');
    }
}

