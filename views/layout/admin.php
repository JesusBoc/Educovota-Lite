<?php
function navItem($name, $url, $label, $activeTab)
{
    $active = $activeTab === $name;

    $class = $active
        ? "selectedTab"
        : "asideTab";

    echo "<a href=\"$url\" class=\"$class\">$label</a>";
}
ob_start();
?>
<!-- Sidebar -->
<aside class="w-64 bg-gray-100 shadow-lg p-6 space-y-4">
    <h2 class="text-xl font-bold mb-6">EducoVota Lite Admin</h2>

    <nav class="space-y-2">
        <?php navItem('dashboard', '/admin', 'Dashboard', $activeTab ?? '') ?>
        <?php navItem('candidatos', '/admin/candidatos', 'Candidatos', $activeTab ?? '') ?>
        <?php navItem('categorias', '/admin/categorias', 'Categorias', $activeTab ?? '') ?>
        <?php navItem('estudiantes', '/admin/estudiantes', 'Estudiantes', $activeTab ?? '') ?>
        <a href="/admin/logout" class="block px-3 py-2 rounded hover:bg-gray-200 text-red-600">Salir</a>
    </nav>
</aside>

<!-- Content -->
<section class="flex-1 p-8">
    <?php if (!empty($_SESSION['error'])): ?>
        <p class="text-red-600 text-sm mb-4">
            <?= $_SESSION['error'];
            unset($_SESSION['error']); ?>
        </p>
    <?php endif; ?>
    <?= $content ?>
</section>

<?php
$content = ob_get_clean();

require __DIR__ . '/base.php';
