<?php 
declare(strict_types=1);

namespace App\Service;


use App\Contract\ProductRepositoryInterface;
use App\Contract\DiscountStrategyInterface;
use App\Contract\ReceiptExporterInterface;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\PhysicalProduct;

use App\Exception\OutOfStockException;

class CheckoutService {
    private ProductRepositoryInterface $productRepository;
    private DiscountStrategyInterface $discountStrategy;
    private ReceiptExporterInterface $receiptExporter;


    public function __construct(ProductRepositoryInterface $productRepository, DiscountStrategyInterface $discountStrategy, ReceiptExporterInterface $receiptExporter) {
        $this->productRepository = $productRepository;
        $this->discountStrategy = $discountStrategy;
        $this->receiptExporter = $receiptExporter;

    }


    public function checkout(string $orderId, array $cart): array {
        $order = new Order($orderId);
        $fulfillmentNotes = [];

        foreach ($cart as $sku => $quantity) {
            $product = $this->productRepository->findBySku($sku);
            if ($product instanceof PhysicalProduct && $quantity > $product->getStock()) {
                throw new OutOfStockException("Stock {$product->getName()} its not enough");
            }

            $item = new OrderItem($product, $quantity);

            $order->addItem($item);
            $fulfillmentNotes[] = $product->fullFill($quantity);

        }


        $subtotal = $order->getSubtotal();

        $discount = $this->discountStrategy->calculateDiscount($subtotal);

        $shippingCost = $order->getShippingCost();


        $total = $subtotal + $shippingCost - $discount;

        $order->markAsPaid();

        $receipt = $this->receiptExporter->export($order);

        if ($fulfillmentNotes !== []) {
            $receipt .= "\n========== FULFILLMENT =========\n";
            foreach ($fulfillmentNotes as $note) {
                $receipt .= $note . "\n";
            }
        }


        return ['subtotal' => $subtotal, 'discount' => $discount, 'shipping'=> $shippingCost, 'total' => $total, 'order' => $order, 'receipt'=> $receipt, 'fulfillmentNotes' => $fulfillmentNotes];


    }




}



?>
