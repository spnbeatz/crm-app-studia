<!-- bazowy html -->

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'CRM' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="/public/assets/css/app.css">
    <link rel="stylesheet" href="/public/assets/css/responsive.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
    <script defer type="module" src="/public/assets/js/app.js"></script>
</head>
<body>



<main id="app-root">
    <?php require __DIR__ . '/navbar.php'; ?>
    <div class="app">
        <?php require $content; ?>
        
    </div>
    
</main>

<?php require __DIR__ . '/../partials/modals/modal.php'; ?>

</body>
</html>
