<?php declare(strict_types=1);

namespace Swag\AmazonPay\DataAbstractionLayer\Entity\AmazonPayCustomer;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @method void add(AmazonPayCustomerEntity $entity)
 * @method void set(string $key, AmazonPayCustomerEntity $entity)
 * @method \Generator<AmazonPayCustomerEntity> getIterator()
 * @method AmazonPayCustomerEntity[] getElements()
 * @method AmazonPayCustomerEntity|null get(string $key)
 * @method AmazonPayCustomerEntity|null first()
 * @method AmazonPayCustomerEntity|null last()
 */
class AmazonPayCustomerCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return AmazonPayCustomerEntity::class;
    }
}
