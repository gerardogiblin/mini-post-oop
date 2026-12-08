<?php
declare (strict_types=1);

namespace App\Repository;

use App\Contract\ProductRepositoryInterface;
use App\Entity\AbstractProduct;
use App\Entity\PhysicalProduct;
use App\Entity\DigitalProduct;
use mysqli;
use RuntimeException;

class MySQLProductRepository implements ProductRepositoryInterface {
    private mysqli $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }


    private function createProductFromRow(array $row): AbstractProduct {
        if ($row['type'] === 'physical') {
            return new PhysicalProduct(
                $row['sku'],
                $row['name'],
                (int) $row['price'],
                (int) $row['weight_gram'],
                (int) $row['stock']
            );
        }

        if ($row['type'] === 'digital') {
            return new DigitalProduct(
                $row['sku'],
                $row['name'],
                (int) $row['price'],
                $row['download_url']
            );
        }

        throw new RuntimeException('Invalid Product type');
    }


    public function findBySku(string $sku): AbstractProduct {
        $query = "SELECT * FROM products WHERE sku = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $sku);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        if (!$row) {
            throw new RuntimeException("Product With SKU {$sku} not found ");
            
        }

        return $this->createProductFromRow($row);
    }

    public function findAll(): array {
        $query = "SELECT * FROM products";

        $result = $this->conn->query($query);

        $products = [];


        while ($row = $result->fetch_assoc()) {
            $products[] = $this->createProductFromRow($row);
        }

        return $products;
    }

    public function reduceStock(string $sku, int $quantity): void {
        if ($quantity < 1) {
            throw new RuntimeException('Quantity must be at least 1.');
        }

        $query = "UPDATE products
            SET stock = stock - ?
            WHERE sku = ? AND type = 'physical' AND stock >= ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('isi', $quantity, $sku, $quantity);
        $stmt->execute();

        if ($stmt->affected_rows !== 1) {
            $stmt->close();
            throw new RuntimeException("Stock for SKU {$sku} is insufficient or product was not found.");
        }

        $stmt->close();
    }


    public function save(AbstractProduct $product): void {
        $type = '';
        $weightGram = null;
        $stock = null;
        $downloadUrl = null;


        if ($product instanceof PhysicalProduct) {
            $type = 'physical';
            $weightGram = $product->getWeightGram();
            $stock = $product->getStock();
        } elseif ($product instanceof DigitalProduct) {
            $type = 'digital';
            $downloadUrl = $product->getDownloadUrl();
        } else {
            throw new RuntimeException('Unusual Product');
        }

        $query = "INSERT INTO products
            (type, sku, name, price, weight_gram, stock, download_url)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            type = VALUES(type),
            name = VALUES(name),
            price = VALUES(price),
            weight_gram = VALUES(weight_gram),
            stock = VALUES(stock),
            download_url = VALUES(download_url)";

        $stmt = $this->conn->prepare($query);

        $sku = $product->getSku();
        $name = $product->getName();
        $price = $product->getPrice();

        $stmt->bind_param(
            "sssiiis",
            $type,
            $sku,
            $name,
            $price,
            $weightGram,
            $stock,
            $downloadUrl
        );


        $stmt->execute();
        $stmt->close();

        

    }

    


}
?>
