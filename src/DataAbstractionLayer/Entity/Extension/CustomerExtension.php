<?php declare(strict_types=1);

namespace Swag\AmazonPay\DataAbstractionLayer\Entity\Extension;

use Shopware\Core\Checkout\Customer\CustomerDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityExtension;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToOneAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Swag\AmazonPay\DataAbstractionLayer\Entity\AmazonPayCustomer\AmazonPayCustomerDefinition;

class CustomerExtension extends EntityExtension
{
    public const ASSOCIATION_NAME = 'amazonPayCustomer';

    public function extendFields(FieldCollection $collection): void
    {
        $collection->add(
            new OneToOneAssociationField(
                self::ASSOCIATION_NAME,
                'id',
                'customer_id',
                AmazonPayCustomerDefinition::class,
                false
            )
        );
    }

    public function getEntityName(): string
    {
        return CustomerDefinition::ENTITY_NAME;
    }
}
