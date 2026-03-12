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

<div class="infoContainer overflow-x-auto">
    <?php if (count($categorias) !== 0): ?>
        <table class="min-w-full">
            <thead class="bg-gray-300">
                <tr>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $c): ?>
                    <tr class="border-t">
                        <td class="text-center whitespace-nowrap">
                            <?= $c['nombre'] ?>
                        </td>
                        <td>
                            <div class="flex justify-center whitespace-nowrap">
                                <p>ACTIONS PH</p>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="italic text-center">Aun no hay categorias</p>
    <?php endif ?>
</div>