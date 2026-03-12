<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Educovota Lite' ?></title>

    <link rel="stylesheet" href="/css/cropper.css">

    <!-- Tailwind -->
    <link rel="stylesheet" href="/css/app.css">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/images/favicon.ico">

</head>
<body class="flex flex-col min-h-screen <?= $bodyClass ?? 'bg-gray-200' ?>">
    <main class="grow <?= $mainClass ?? '' ?>">
        <?= $content ?>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>
</body>

</html>