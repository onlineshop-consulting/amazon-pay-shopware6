<?php declare(strict_types=1);

namespace Swag\AmazonPay\Migration;

use Doctrine\DBAL\Connection;
use Swag\AmazonPay\Framework\Migration\AmazonPayMigrationStep;

class Migration1793295161AmazonPayCustomer extends AmazonPayMigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1793295161;
    }

    public function update(Connection $connection): void
    {
        $createTableSql = <<<SQL
CREATE TABLE IF NOT EXISTS `swag_amazon_pay_customer` (
    `id` BINARY(16) NOT NULL,
    `customer_id` BINARY(16) NOT NULL,
    `amazon_account_id` VARCHAR(255) NOT NULL,
    `created_at` DATETIME(3) NOT NULL,
    `updated_at` DATETIME(3) NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq.swag_amazon_pay_customer.customer_id` (`customer_id`),
    KEY `idx.swag_amazon_pay_customer.amazon_account_id` (`amazon_account_id`),
    CONSTRAINT `fk.swag_amazon_pay_customer.customer_id` FOREIGN KEY (`customer_id`)
        REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

        $connection->executeStatement($createTableSql);

        $backfillSql = <<<SQL
INSERT INTO `swag_amazon_pay_customer` (`id`, `customer_id`, `amazon_account_id`, `created_at`)
SELECT `id`, `id`, JSON_UNQUOTE(JSON_EXTRACT(`custom_fields`, '$.swag_amazon_pay_account_id')), NOW(3)
FROM `customer`
WHERE `guest` = 0
  AND JSON_TYPE(JSON_EXTRACT(`custom_fields`, '$.swag_amazon_pay_account_id')) = 'STRING'
ON DUPLICATE KEY UPDATE `amazon_account_id` = VALUES(`amazon_account_id`), `updated_at` = NOW(3);
SQL;

        $connection->executeStatement($backfillSql);
    }
}
