<?php 

declare(strict_types=1);

namespace App\Entity;

abstract class AbstractProduct {
    protected string $sku;
    protected string $name;
    protected int $price;   
        

    public function __construct(string $sku, string $name, int $price ) {
        $this->sku = $sku;
        $this->name = $name;
        $this->price = $price;
    
    } 

    abstract public function calculateShippingCost(int $qty): int;

    abstract public function fullFill(int $qty): string;

    public function getSku(): string {
        return $this->sku;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getPrice(): int {
        return $this->price;
    }


}

?>