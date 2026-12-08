<?php
declare(strict_types=1);

require_once __DIR__ . '/autoload.php';

use App\Config\Database;
use App\Repository\MySQLProductRepository;
use App\Service\CheckoutService;
use App\Discount\NoDiscount;
use App\Exporter\TxtReceiptExporter;

session_start();

$page = $_GET['page'] ?? 'home';
$allowedPages = ['home', 'checkout', 'result'];

if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

$products = [];
$error = '';
$checkoutResult = $_SESSION['checkout_result'] ?? null;

try {
    $database = new Database();
    $conn = $database->getConnection();
    $productRepository = new MySQLProductRepository($conn);

    if ($page === 'home' || $page === 'checkout') {
        $products = $productRepository->findAll();
    }

    if ($page === 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $postedCart = $_POST['cart'] ?? [];
        $cart = [];

        if (!is_array($postedCart)) {
            throw new RuntimeException('Data keranjang tidak valid.');
        }

        foreach ($postedCart as $sku => $quantity) {
            $sku = (string) $sku;
            $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

            if ($sku !== '' && $quantity !== false && $quantity > 0) {
                $cart[$sku] = $quantity;
            }
        }

        if ($cart === []) {
            throw new RuntimeException('Keranjang kosong.');
        }

        $checkoutService = new CheckoutService(
            $productRepository,
            new NoDiscount(),
            new TxtReceiptExporter()
        );

        $conn->begin_transaction();

        try {
            $checkoutResult = $checkoutService->checkout(uniqid('ORDER-'), $cart);

            foreach ($cart as $sku => $quantity) {
                $product = $productRepository->findBySku($sku);
                if ($product instanceof \App\Entity\PhysicalProduct) {
                    $productRepository->reduceStock($sku, $quantity);
                }
            }

            $conn->commit();
        } catch (Throwable $e) {
            $conn->rollback();
            throw $e;
        }

        if ($checkoutResult['discount'] > 0) {
            $checkoutResult['receipt'] .= "Discount : Rp" . number_format($checkoutResult['discount'], 0, ',', '.') . "\n";
            $checkoutResult['receipt'] .= "Total    : Rp" . number_format($checkoutResult['total'], 0, ',', '.') . "\n";
        }
        $_SESSION['checkout_result'] = $checkoutResult;

        header('Location: index.php?page=result');
        exit;
    }

    if ($page === 'result' && $checkoutResult === null) {
        header('Location: index.php');
        exit;
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}

if ($page === 'checkout' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $page = 'home';
}

require __DIR__ . '/view/' . $page . '.php';
