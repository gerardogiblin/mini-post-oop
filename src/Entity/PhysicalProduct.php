<?php 

declare(strict_types=1);

namespace App\Entity;

use App\Exception\OutOfStockException;
use Override;

class PhysicalProduct extends AbstractProduct {
    protected int $weightGram;
    protected int $stock;


    public function __construct(string $sku, string $name, int $price, int $weightGram, int $stock) {
        parent::__construct($sku,$name,$price);
    
        $this->weightGram = $weightGram;
        $this->stock = $stock;

    } 
    
 

    public function calculateShippingCost(int $qty): int {
        $totalWeight = $this->weightGram * $qty;
        
        $shippingUnits = (int) ceil($totalWeight / 1000);

        return $shippingUnits * 10000;
    }




    public function fullFill(int $qty): string {
        if ($qty > $this->stock) {
            throw new outOfStockException("Stock {$this->name} Not Enough");
            
        }

        $this->stock -= $qty;

        return "Processing {$qty} {$this->name}. Stock remaining: {$this->stock}";

    }



    public function getWeightGram(): int {
        return $this->weightGram;
    }

    public function getStock(): int {
        return $this->stock;
    }
}

?>