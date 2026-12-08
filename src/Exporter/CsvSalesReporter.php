<?php
 declare(strict_types=1);

 namespace App\Exporter;

 use App\Contract\ReceiptExporterInterface;
 use App\Entity\Order;

 class CsvSalesReporter implements ReceiptExporterInterface {
    public function export(Order $order): string {
        $output = fopen('php://temp', 'r+');

        fputcsv($output, ['Order ID','Status','Product','Quantity','Unit Price','Subtotal','Shipping','Total']);

        foreach ($order->getItems() as $item) {
            $product = $item->getProduct();
    
            fputcsv($output, [$order->getOrderId(), $order->getStatus()->name, $product->getName(), $item->getQuantity(), $product->getPrice(), $item->getSubtotal(), $order->getShippingCost(), $order->getTotal()]);
        }
    
        rewind($output);
    
        $csv = stream_get_contents($output);
    
        fclose($output);
    
        return $csv === false ? '' : $csv;
    }

 }
?>