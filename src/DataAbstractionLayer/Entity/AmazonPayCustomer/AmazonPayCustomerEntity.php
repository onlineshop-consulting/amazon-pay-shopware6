<?php declare(strict_types=1);

namespace Swag\AmazonPay\DataAbstractionLayer\Entity\AmazonPayCustomer;

use Shopware\Core\Checkout\Customer\CustomerEntity;
use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;

class AmazonPayCustomerEntity extends Entity
{
    use EntityIdTrait;

    protected string $customerId;

    protected string $amazonAccountId;

    protected ?CustomerEntity $customer = null;

    public function getCustomerId(): string
    {
        return $this->customerId;
    }

    public function setCustomerId(string $customerId): void
    {
        $this->customerId = $customerId;
    }

    public function getAmazonAccountId(): string
    {
        return $this->amazonAccountId;
    }

    public function setAmazonAccountId(string $amazonAccountId): void
    {
        $this->amazonAccountId = $amazonAccountId;
    }

    public function getCustomer(): ?CustomerEntity
    {
        return $this->customer;
    }

    public function setCustomer(?CustomerEntity $customer): void
    {
        $this->customer = $customer;
    }
}
