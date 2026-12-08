<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pesanan - Mini POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card mx-auto" style="max-width: 600px">
        <div class="card-body p-4">
            <h1 class="h4 mb-3">Checkout</h1>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php else: ?>
                <p>Processing...</p>
            <?php endif; ?>
            <a class="btn btn-dark" href="index.php">Back</a>
        </div>
    </div>
</div>
</body>
</html>
