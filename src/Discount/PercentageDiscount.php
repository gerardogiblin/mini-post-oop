<?php
declare(strict_types=1);

namespace App\Discount;

use App\Contract\DiscountStrategyInterface;
use InvalidArgumentException;

class PercentageDiscount implements DiscountStrategyInterface {
    private int $percentage;

    public function __construct(int $percentage) {
        if ($percentage < 0 || $percentage > 100) {
            throw new InvalidArgumentException("Percentage must between 0 and 100");
        }

        $this->percentage = $percentage;

    }

    public function calculateDiscount(int $subtotal): int {
        return (int) ($subtotal * $this->percentage / 100);

    }
}
?>