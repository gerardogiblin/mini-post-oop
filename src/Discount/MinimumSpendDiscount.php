<?php
declare (strict_types=1);

namespace App\Discount;

use App\Contract\DiscountStrategyInterface;
use InvalidArgumentException;

class MinimumSpendDiscount implements DiscountStrategyInterface {
    private int $discountAmount;
    private int $minimumSpend;


    public function __construct(int $minimumSpend, int $discountAmount) {
        if ($minimumSpend < 0 || $discountAmount < 0) {
            throw new InvalidArgumentException("Minimum Spend and Discount cannot be negative");

        }


        $this->minimumSpend = $minimumSpend;
        $this->discountAmount = $discountAmount;

    }





    public function calculateDiscount(int $subtotal): int {
        if ($subtotal >= $this->minimumSpend) {
            return min($this->discountAmount, $subtotal);
        }


        return 0;

    }
}



?>  