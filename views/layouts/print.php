<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Laporan Rental — GameRent') ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body style="background: #ffffff; color: #000000; padding: 2rem;">
    <?php require $viewFile; ?>
    <script src="/assets/js/main.js"></script>
</body>
</html>
