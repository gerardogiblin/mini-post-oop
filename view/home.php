<?php
// session_start();

$products = $products ?? [];
$checkoutResult = $checkoutResult ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini POS - Cashier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="public/style.css"> -->
    <style>
        :root { --pos-orange: #39261d; --pos-ink: #31383d; --pos-muted: #889198; }
        body { background: #fff; color: var(--pos-ink); }
        .pos-shell { min-height: calc(100vh - 40px); margin: 20px; background: #f6f8fa; border-radius: 20px; overflow: hidden; display: grid; grid-template-columns: 92px minmax(0, 1fr) minmax(300px, 370px); }
        .pos-sidebar { background: white; padding: 76px 12px 20px; display: flex; flex-direction: column; gap: 16px; }
        .pos-nav { border: 1px solid #e5e7e9; border-radius: 11px; padding: 13px 5px; text-align: center; color: #7c858a; text-decoration: none; font-size: 12px; }
        .pos-nav.active, .pos-nav:hover { border-color: var(--pos-orange); color: var(--pos-orange); background: #fff7f2; }
        .pos-main { min-width: 0; padding: 24px; }
        .pos-header { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 25px; }
        .pos-search { max-width: 270px; border: 0; box-shadow: 0 4px 18px #27333a12; padding: 12px 16px; }
        .pos-tabs { display: flex; gap: 12px; margin-bottom: 24px; }
        .pos-tab { border: 0; background: white; border-radius: 7px; padding: 11px 20px; box-shadow: 0 4px 15px #27333a0b; }
        .pos-tab.active { background: var(--pos-orange); color: white; }
        .product-card { border: 0; border-radius: 11px; box-shadow: 0 5px 18px #27333a0d; cursor: pointer; }
        .product-card:hover { transform: translateY(-2px); }
        .product-card .card-body { padding: 12px; }
        .product-visual { height: 125px; border-radius: 8px; background: linear-gradient(135deg,#ffe5d8,#f9c8a9); display: grid; place-items: center; color: #382218; font-size: 13px; text-align: center; }
        .product-price { color: var(--pos-orange); }
        .pos-cart { background: white; padding: 25px 22px; display: flex; flex-direction: column; border: 0; border-left: 1px solid #e9ecef; min-width: 0; width: 100%; height: 100%; max-height: none; margin: 0; position: static; color: inherit; }
        .cart-line { border-bottom: 1px dashed #d9dddf; padding: 12px 0; }
        .cart-line .cart-name { font-weight: 600; }
        .qty-btn { border: 0; border-radius: 4px; color: white; background: var(--pos-orange); width: 26px; height: 26px; }
        .order-button { background: var(--pos-orange); border: 0; }
        .order-button:hover { background: #552e1d; }
        @media print { body { background: white; } .pos-shell { display: block; margin: 0; border: 0; } .pos-sidebar, .pos-main, .pos-cart > button, #checkout-form { display: none !important; } .pos-cart { padding: 0; } }
        @media(max-width: 900px) { .pos-shell { grid-template-columns: 70px minmax(0, 1fr); } .pos-cart { grid-column: 2; border-left: 0; border-top: 1px solid #e9ecef; min-height: 320px; } }
        @media(max-width: 600px) { .pos-shell { display: block; margin: 8px; border-width: 5px; } .pos-sidebar { padding: 10px; flex-direction: row; } .pos-nav { flex: 1; } .pos-main { padding: 16px; } .pos-header { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body>
    <div class="pos-shell">
        <nav class="pos-sidebar">
            <a class="pos-nav active" href="index.php">▦<br>Home</a>
            <a class="pos-nav" href="#cart">▤<br>Checkout</a>
            <?php if ($checkoutResult !== null): ?>
                <a class="pos-nav" href="index.php?page=result">▧<br>Result</a>
                <?php else: ?>
                    <span class="pos-nav" title="Selesaikan transaksi untuk melihat hasil">▧<br>Result</span>
                    <?php endif; ?>
                </nav>
                <main class="pos-main">
                    <header class="pos-header">
                        <div><div class="small text-secondary">Marketplace · Cashier</div><h1 class="h4 mb-0 fw-semibold">Mini POS</h1></div>
                        <input id="menu-search" class="form-control pos-search" type="search" placeholder="Cari produk">
                    </header>
                    <div class="pos-tabs"><button class="pos-tab active" type="button">Semua produk</button><button class="pos-tab" type="button">Physical</button><button class="pos-tab" type="button">Digital</button></div>
                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php else: ?>
                            <div class="row g-3" id="product-list">
                                <?php foreach ($products as $product): ?>
                        <?php
                            $isPhysical = $product instanceof \App\Entity\PhysicalProduct;
                            $stock = $isPhysical ? $product->getStock() : null;
                            ?>
                        <div class="col-md-6 col-xl-4 product-entry" data-type="<?= $isPhysical ? 'physical' : 'digital' ?>" data-name="<?= htmlspecialchars(strtolower($product->getName()), ENT_QUOTES, 'UTF-8') ?>">
                            <div class="card product-card h-100 add-to-cart"
                            data-sku="<?= htmlspecialchars($product->getSku(), ENT_QUOTES, 'UTF-8') ?>"
                            data-name="<?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?>"
                            data-price="<?= $product->getPrice() ?>" data-stock="<?= $stock ?? '' ?>"
                            data-type="<?= $isPhysical ? 'physical' : 'digital' ?>">
                            <div class="card-body">
                                <span class="badge bg-light text-dark border mb-3">
                                    <?= $isPhysical ? 'Physical' : 'Digital' ?>
                                </span>
                                <h6 class="fw-bold"><?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?></h6>
                                <p class="text-secondary small mb-2">SKU: <?= htmlspecialchars($product->getSku(), ENT_QUOTES, 'UTF-8') ?></p>
                                <div class="product-price mb-2">Rp<?= number_format($product->getPrice(), 0, ',', '.') ?></div>
                                <p class="text-secondary small"><?= $isPhysical ? 'Stok tersedia: ' . $stock : 'Produk digital' ?></p>
                                <button class="btn btn-sm w-100 mt-1 <?= $isPhysical && $stock <= 0 ? 'btn-secondary' : 'btn-outline-dark' ?>" type="button" <?= $isPhysical && $stock <= 0 ? 'disabled' : '' ?>><?= $isPhysical && $stock <= 0 ? 'Stok habis' : 'Tambah ke keranjang' ?></button>
                                </div>
                                </div>
                                </div>
                                <?php endforeach; ?>
                                <?php if (count($products) === 0): ?>
                        <div class="col-12"><div class="alert alert-secondary">No products found.</div></div>
                        <?php endif; ?>
                    </div>
                </div>
                
            </div>
            <?php endif; ?>
        </main>
        <dialog class="pos-cart" id="cart">
                    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-semibold mb-0">Cart </h2><span class="badge text-bg-light"></span></div>
                    <div id="cart-items"><p class="text-secondary small">Cart empty.</p></div>
                    <div class="mt-auto">
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Subtotal</span><strong id="cart-subtotal">Rp0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Total Items</span><strong id="cart-count">0</strong>
                        </div>
                        <form action="index.php?page=checkout" method="post" id="checkout-form">
                            <div id="cart-inputs"></div>
                            <button class="btn btn-primary order-button w-100" id="checkout-btn" type="submit" disabled>checkout</button>
                        </form>
                        <button class="btn btn-outline-secondary w-100 mt-3" type="button" onclick="window.print()">Cetak ringkasan</button>
                    </div>
        </dialog>
        
    </div>
    
    <script>
    const cart = [];
    const cartItems = document.getElementById('cart-items');
    const subtotalElement = document.getElementById('cart-subtotal');
    const countElement = document.getElementById('cart-count');
    const checkoutButton = document.getElementById('checkout-btn');
    const cartInputs = document.getElementById('cart-inputs');

    function formatRupiah(number) {
        return 'Rp' + number.toLocaleString('id-ID');
    }

    function renderCart() {
        cartItems.innerHTML = '';
        cartInputs.innerHTML = '';
        let subtotal = 0;
        let totalItems = 0;

        if (cart.length === 0) {
            cartItems.innerHTML = '<p class="text-secondary small">Keranjang masih kosong.</p>';
        }

        cart.forEach((item, index) => {
            const itemSubtotal = item.price * item.quantity;
            subtotal += itemSubtotal;
            totalItems += item.quantity;
            cartItems.innerHTML += `
                <div class="cart-line d-flex justify-content-between align-items-center">
                    <div><div class="cart-name small"></div><div class="text-secondary small">${item.quantity} × ${formatRupiah(item.price)}</div></div>
                    <div class="d-flex align-items-center gap-2"><button class="qty-btn" type="button" onclick="changeQuantity(${index}, -1)">−</button><span>${item.quantity}</span><button class="qty-btn" type="button" onclick="changeQuantity(${index}, 1)">+</button></div>
                </div>`;
            cartItems.lastElementChild.querySelector('.cart-name').textContent = item.name;

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `cart[${item.sku}]`;
            input.value = item.quantity;
            cartInputs.appendChild(input);
        });

        subtotalElement.textContent = formatRupiah(subtotal);
        countElement.textContent = totalItems;
        checkoutButton.disabled = cart.length === 0;
    }

    document.querySelectorAll('.add-to-cart').forEach(card => {
        card.addEventListener('click', function(event) {
            if (event.target.closest('button')?.disabled) return;
            const sku = this.dataset.sku;
            const item = cart.find(product => product.sku === sku);
            const stock = this.dataset.stock === '' ? null : Number(this.dataset.stock);

            if (item) {
                if (this.dataset.type === 'physical' && item.quantity >= stock) {
                    alert('Stock tidak mencukupi!');
                    return;
                }
                item.quantity++;
            } else {
                cart.push({
                    sku: sku,
                    name: this.dataset.name,
                    price: Number(this.dataset.price),
                    quantity: 1,
                    stock: stock
                });
            }
            renderCart();
        });
    });

    function changeQuantity(index, delta) {
        const item = cart[index];
        const card = document.querySelector(`[data-sku="${CSS.escape(item.sku)}"]`);
        const stock = card.dataset.stock === '' ? null : Number(card.dataset.stock);
        if (delta > 0 && card.dataset.type === 'physical' && item.quantity >= stock) {
            alert('Stock tidak mencukupi!');
            return;
        }
        item.quantity += delta;
        if (item.quantity <= 0) cart.splice(index, 1);
        renderCart();
    }

    document.getElementById('menu-search').addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.product-entry').forEach(card => {
            card.classList.toggle('d-none', !card.dataset.name.includes(query));
        });
    });
    document.querySelectorAll('.pos-tab').forEach(tab => tab.addEventListener('click', function() {
        document.querySelectorAll('.pos-tab').forEach(item => item.classList.remove('active'));
        this.classList.add('active');
        const type = this.textContent.toLowerCase();
        document.querySelectorAll('.product-entry').forEach(card => {
            card.classList.toggle('d-none', type !== 'semua produk' && card.dataset.type !== type);
        });
    }));
</script>
</body>
</html>
