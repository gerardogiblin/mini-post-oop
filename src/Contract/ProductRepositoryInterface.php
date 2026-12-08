<?php
declare(strict_types=1);

namespace App\Contract;

use App\Entity\AbstractProduct;

interface ProductRepositoryInterface {
    public function findBySku(string $sku): AbstractProduct;
    public function save(AbstractProduct $product): void;
    public function findAll(): array;


}

