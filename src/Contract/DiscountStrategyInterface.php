<?php
declare(strict_types=1);

namespace App\Contract;

interface DiscountStrategyInterface {
    public function calculateDiscount(int $subtotal): int;
}
?>