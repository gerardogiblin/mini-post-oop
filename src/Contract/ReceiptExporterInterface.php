<?php 
declare(strict_types=1);

namespace App\Contract;

use App\Entity\Order;

interface ReceiptExporterInterface {
    public function export(Order $order): string;
}
?>