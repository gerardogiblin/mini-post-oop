<?php
$checkoutResult = $checkoutResult ?? null;

if (!is_array($checkoutResult)) {
    $checkoutResult = [];
}

$checkoutResult = array_merge([
    'subtotal' => 0,
    'discount' => 0,
    'shipping' => 0,
    'total' => 0,
    'receipt' => 'Data transaksi tidak tersedia.',
], $checkoutResult);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Checkout - Mini POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --pos-orange: #492f23; }
        body { background: #fff8f4 !important; }
        .result-shell { min-height: calc(100vh - 40px); margin: 20px; border-radius: 20px; overflow: hidden; display: grid; grid-template-columns: 92px 1fr; background: #f6f8fa; }
        .pos-sidebar { background: white; padding: 76px 12px 20px; display: flex; flex-direction: column; gap: 16px; }
        .pos-nav { border: 1px solid #e5e7e9; border-radius: 11px; padding: 13px 5px; text-align: center; color: #7c858a; text-decoration: none; font-size: 12px; }
        .pos-nav.active, .pos-nav:hover { border-color: var(--pos-orange); color: var(--pos-orange); background: #fff7f2; }
        .result-main { padding: 32px; }
        .result-card { max-width: 760px; border: 0; border-radius: 12px; box-shadow: 0 5px 18px #27333a0d; }
        .result-total { color: var(--pos-orange); }
        @media(max-width:600px) { .result-shell { display: block; margin: 8px; border-width: 5px; } .pos-sidebar { padding: 10px; flex-direction: row; } .pos-nav { flex: 1; } .result-main { padding: 16px; } }
    </style>
</head>
<body class="bg-light">
<div class="result-shell">
    <nav class="pos-sidebar">
        <a class="pos-nav" href="index.php">▦<br>Home</a>
        <a class="pos-nav" href="index.php#cart">▤<br>Checkout</a>
        <a class="pos-nav active" href="index.php?page=result">▧<br>Result</a>
    </nav>
    <main class="result-main">
    <div class="card result-card">
        <div class="card-body p-4">
            <div class="text-success small fw-semibold mb-2">TRANSAKSI SELESAI</div>
            <h1 class="h4 mb-3">Order receipt</h1>
            <p class="text-secondary">Pesanan marketplace berhasil diproses. Berikut ringkasan belanja:</p>
            <dl class="row">
                <dt class="col-6">Subtotal</dt>
                <dd class="col-6">Rp<?= number_format($checkoutResult['subtotal'], 0, ',', '.') ?></dd>
                <dt class="col-6">Diskon</dt>
                <dd class="col-6">Rp<?= number_format($checkoutResult['discount'], 0, ',', '.') ?></dd>
                <dt class="col-6">Ongkir</dt>
                <dd class="col-6">Rp<?= number_format($checkoutResult['shipping'], 0, ',', '.') ?></dd>
                <dt class="col-6">Total</dt>
                <dd class="col-6 fw-bold result-total">Rp<?= number_format($checkoutResult['total'], 0, ',', '.') ?></dd>
            </dl>
            <h2 class="h6">Receipt</h2>
            <pre class="bg-light border rounded p-3"><?= htmlspecialchars($checkoutResult['receipt'], ENT_QUOTES, 'UTF-8') ?></pre>
            <button class="btn btn-outline-secondary me-2" type="button" onclick="window.print()">Cetak ringkasan</button>
            <a class="btn text-white" style="background:#61a1fe" href="index.php">Belanja lagi</a>
        </div>
    </div>
    </main>
</div>
</body>
</html>
