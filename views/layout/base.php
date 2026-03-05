<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Educovota' ?></title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/images/favicon.ico">

</head>
<body class="<?= $bodyClass ?? 'min-h-screen bg-gray-100' ?>">
    <?= $content ?>
</body>
</html>