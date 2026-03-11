<h1 class="dashboardTitle">
    Categorias
</h1>

<div class="mb-4">
    <a
        href="/admin/categorias/create"
        class="secondaryButton">
        Nuevo
    </a>
</div>

<div class="infoContainer">
    <?php if (count($categorias) !== 0): ?>
        <p class="font-bold text-red-600">TODO!</p>
    <?php else: ?>
        <p class="italic text-center">Aun no hay categorias</p>
    <?php endif ?>
</div>