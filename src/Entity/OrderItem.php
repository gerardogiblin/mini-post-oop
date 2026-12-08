<?php 


declare(strict_types=1);

namespace App\Entity;

class OrderItem {
    private AbstractProduct $product;
    private int $quantity;

    public function __construct(AbstractProduct $product, int $quantity){
        if ($quantity < 1) {
            throw new \InvalidArgumentException("Quantity must be at least 1");
        }

        $this->product = $product;
        $this->quantity = $quantity;
    }

    public function getSubtotal(): int {
        return $this->product->getPrice() * $this->quantity;
    }

    public function getProduct(): AbstractProduct {
        return $this->product;
    }

    public function getQuantity(): int {
        return $this->quantity;
    }

}


?>
