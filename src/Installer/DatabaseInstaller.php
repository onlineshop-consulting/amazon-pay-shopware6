<?php

declare(strict_types=1);

namespace Swag\AmazonPay\Installer;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Swag\AmazonPay\DataAbstractionLayer\Entity\AmazonPayCustomer\AmazonPayCustomerDefinition;
use Swag\AmazonPay\DataAbstractionLayer\Entity\PaymentNotification\PaymentNotificationDefinition;

class DatabaseInstaller
{
    private Connection $connection;

    public function __construct(Connection $connection)
    {
        $this->connection = $connection;
    }

    public function uninstall(UninstallContext $context): void
    {
        if ($context->keepUserData()) {
            return;
        }

        $tables = [
            PaymentNotificationDefinition::ENTITY_NAME,
            AmazonPayCustomerDefinition::ENTITY_NAME,
        ];

        foreach ($tables as $table) {
            $this->connection->executeStatement(\sprintf('DROP TABLE IF EXISTS `%s`', $table));
        }
    }
}
