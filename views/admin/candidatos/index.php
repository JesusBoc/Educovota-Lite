<h1 class="text-2xl font-bold mb-2">
    Candidatos
</h1>

<?php if (count($candidatosMap) !== 0): ?>
    <div class="mb-4">
        <a
            href="/admin/candidatos/create"
            class="secondaryButton">
            Nuevo
        </a>
    </div>
    <div class="infoContainer p-2">
        <?php foreach ($candidatosMap as $category => $estudiantes): ?>
            <h2 class="text-xl"><?= $category ?></h2>
            <?php if (count($estudiantes) !== 0): ?>
                <table class="min-w-full">
                    <thead class="bg-gray-300">
                        <tr>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($estudiantes as $e): ?>
                            <tr class="border-t">
                                <td class="text-center whitespace-nowrap">
                                    <?= $e['nombre'] ?>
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
                <p class="italic text-center">Esta categoria no tiene candidatos registrados</p>
            <?php endif ?>
        <?php endforeach ?>
    </div>
<?php else: ?>
    <p class="italic text-center">No hay categorias</p>
<?php endif ?>