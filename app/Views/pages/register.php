<!-- strona /register -->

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
        <h2>Zarejestruj się</h2>
        <!-- formularz -->
        <form method="POST" action="/register">
            <input type="email" name="email" placeholder="Wpisz e-mail...">
            <input type="password" name="password" placeholder="Wpisz hasło...">
            <input type="password" name="password_confirmation" placeholder="Potwierdź hasło...">
            <?php if (!empty($error)): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <button type="submit">
                Zarejestruj się
            </button>
        </form>
        <a href="/login">Zaloguj się</a>
    </main>
</body>
