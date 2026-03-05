<?php ob_start(); ?>
<!-- Sidebar -->
<aside class="w-64 bg-white shadow-lg p-6 space-y-4">
    <h2 class="text-xl font-bold mb-6">Educovota Admin</h2>

    <nav class="space-y-2">
        <a href="/admin" class="block px-3 py-2 rounded hover:bg-gray-200">Dashboard</a>
        <a href="/admin/candidatos" class="block px-3 py-2 rounded hover:bg-gray-200">Candidatos</a>
        <a href="/admin/categorias" class="block px-3 py-2 rounded hover:bg-gray-200">Categorías</a>
        <a href="/admin/estudiantes" class="block px-3 py-2 rounded hover:bg-gray-200">Estudiantes</a>
        <a href="/admin/logout" class="block px-3 py-2 rounded hover:bg-gray-200 text-red-600">Salir</a>
    </nav>
</aside>

<!-- Content -->
<main class="flex-1 p-8">
    <?= $content ?>
</main>

<?php
$content = ob_get_clean();

require __DIR__ . '/base.php';
