<!-- strona /login -->

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'CRM' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <link rel="stylesheet" href="/public/assets/css/auth.css">
    <link rel="stylesheet" href="/public/assets/css/auth-responsive.css">
    <script defer type="module" src="/public/assets/js/app.js"></script>
</head>

<body>
    <main>
        <h2>Zaloguj</h2>
        <!-- formularz -->
        <form method="POST" action="/login">
            <input type="email" name="email" placeholder="Wpisz e-mail...">
            <input type="password" name="password" placeholder="Wpisz hasło...">
            <?php if (!empty($error)): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <button type="submit">
                Zaloguj się
            </button>
        </form>
        <a href="/register">Zarejestruj się</a>
    </main>
</body>

</html>