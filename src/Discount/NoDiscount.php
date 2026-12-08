<?php
declare (strict_types=1);

namespace App\Discount;

use App\Contract\DiscountStrategyInterface;

class NoDiscount implements DiscountStrategyInterface {
    public function calculateDiscount(int $subtotal): int {
        return 0;
    }
}
?>