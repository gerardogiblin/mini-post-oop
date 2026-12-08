<?php

declare(strict_types=1);

namespace App\Exporter;

use App\Contract\ReceiptExporterInterface;
use App\Entity\Order;

class TxtReceiptExporter implements ReceiptExporterInterface
{
    public function export(Order $order): string
    {
        $receipt = "";

        $receipt .= "========== RECEIPT ==========\n";
        $receipt .= "Order ID : " . $order->getOrderId() . "\n";
        $receipt .= "Status   : " . $order->getStatus()->name . "\n";
        $receipt .= "-----------------------------\n";

        foreach ($order->getItems() as $item) {
            $product = $item->getProduct();

            $receipt .= $product->getName() . "\n";
            $receipt .= $item->getQuantity() . " x Rp"
                . number_format($product->getPrice(), 0, ',', '.') . "\n";
            $receipt .= "Subtotal: Rp"
                . number_format($item->getSubtotal(), 0, ',', '.') . "\n";
            $receipt .= "-----------------------------\n";

        }
        $receipt .= "Subtotal : Rp"
            . number_format($order->getSubtotal(), 0, ',', '.') . "\n";

        $receipt .= "Shipping : Rp"
            . number_format($order->getShippingCost(), 0, ',', '.') . "\n";

        $receipt .= "Total    : Rp"
            . number_format($order->getTotal(), 0, ',', '.') . "\n";

        $receipt .= "=============================\n";

        return $receipt;
    }
}
?>
