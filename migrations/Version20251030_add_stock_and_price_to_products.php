<?php
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251030_add_stock_and_price_to_products extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add stock_level and price columns to products table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE products ADD stock_level INT NOT NULL DEFAULT 0');
        $this->addSql('ALTER TABLE products ADD price NUMERIC(10, 2) NOT NULL DEFAULT 0.00');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE products DROP stock_level');
        $this->addSql('ALTER TABLE products DROP price');
    }
}


