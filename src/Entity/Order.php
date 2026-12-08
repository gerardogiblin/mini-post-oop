<?php

declare(strict_types=1);

namespace App\Entity;

use App\Exception\InvalidOrderStateException;

class Order {
    private string $orderId;
    private array $items = [];
    private OrderStatus $status;

    public function __construct(string $orderId) {

    $this->orderId = $orderId;
    $this->status = OrderStatus::DRAFT;
    }

    public function addItem(OrderItem $item): void {
        if ($this->status !== OrderStatus::DRAFT) {
            throw new InvalidOrderStateException("cannot add item to an order that is not draft");
        }

        $this->items[] = $item;

    }


    public function getItems(): array {
        return $this->items;
    }


    public function getSubtotal(): int {
        $subtotal = 0;


        foreach ($this->items as $item) {
            $subtotal += $item->getSubtotal();

        }

        return $subtotal;

    }


    public function getShippingCost(): int {
        $shippingCost = 0;

        foreach ($this->items as $item) {
            $product = $item->getProduct();

            $shippingCost += $product->calculateShippingCost($item->getQuantity());
        }

        return $shippingCost;

    }


    public function getTotal(): int {
        return $this->getSubtotal() + $this->getShippingCost();
    }

    public function markAsPaid(): void {
        if ($this->status !== OrderStatus::DRAFT) {
            throw new InvalidOrderStateException("Only Draft orders can be mark as paid");
        }

        $this->status = OrderStatus::PAID;
    }


    public function getStatus(): OrderStatus {
        return $this->status;
    }

    public function getOrderId(): string {
        return $this->orderId;
    }


}

?>