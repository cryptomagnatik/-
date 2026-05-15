<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OpenWorld Travel</title>

    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <div class="container header">
        <h2>OpenWorld Travel</h2>

        <nav>
            <a href="index.php?page=home"
               class="<?= $page === 'home' ? 'active' : '' ?>">
                Головна
            </a>

            <a href="index.php?page=services"
               class="<?= $page === 'services' ? 'active' : '' ?>">
                Послуги
            </a>

            <a href="index.php?page=contacts"
               class="<?= $page === 'contacts' ? 'active' : '' ?>">
                Контакти
            </a>
        </nav>
    </div>
</header>

<main>
    <?= $content ?>
</main>

<footer>
    <p>© 2026 OpenWorld Travel</p>
</footer>

<?php if ($page === 'services'): ?>
    <script src="script.js"></script>
<?php endif; ?>

</body>
</html>