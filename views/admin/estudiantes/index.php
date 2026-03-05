<?php 
/** @var array<int, array{id:int, identificacion:string, nombre:string, apellido:string}> $estudiantes */
ob_start();
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Estudiantes</h1>

    <div class="space-x-2">
        <a href="/admin/estudiantes/create" class="bg-blue-600 text-white px-4 py-2 rounded">
            Nuevo
        </a>
        <a href="/admin/estudiantes/import" class="bg-green-600 text-white px-4 py-2 rounded">
            Importar CSV
        </a>
    </div>
</div>

<div class="bg-white shadow rounded">
    <?php if(count($estudiantes) > 0):?>
    <table class="min-w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Identificación</th>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($estudiantes as $e): ?>
                <tr class="border-t">
                    <td class="p-3"><?= $e['id'] ?></td>
                    <td class="p-3"><?= $e['identificacion'] ?></td>
                    <td class="p-3"><?= $e['nombre'] ?> <?= $e['apellido'] ?></td>
                    <td class="p-3">
                        <form method="POST" action="/admin/estudiantes/delete">
                            <input type="hidden" name="id" value="<?= $e['id'] ?>">
                            <button class="text-red-600">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="italic text-center"> No hay estudiantes registrados</p>
    <?php endif ?>
</div>

<?php

$content = ob_get_clean();

include __DIR__ . '/../../layout/base.php';
