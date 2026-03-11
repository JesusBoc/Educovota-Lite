<div class="flex justify-between items-center mb-2 md:mb-6 flex-col md:flex-row">
    <h1 class="text-2xl font-bold">Estudiantes</h1>

    <div class="flex gap-2 items-center">
        <a href="/admin/estudiantes/create" class="bg-blue-500 h-full md:w-max hover:bg-blue-700 text-center text-white font-bold py-2 px-4 rounded">
            Nuevo
        </a>
        <button class="bg-green-500 hover:bg-green-700 text-white w-full md:w-max font-bold py-2 px-4 rounded" onclick="document.getElementById('importModal').showModal()">
            Importar CSV
        </button>
    </div>
</div>
<?php if (!empty($_SESSION['error'])): ?>
    <p class="text-red-600 text-sm mb-4">
        <?= $_SESSION['error'];
        unset($_SESSION['error']); ?>
    </p>
    <p class="text-red-600 text-sm mb-4">
        <?= $_SESSION['auxmsg'];
        unset($_SESSION['auxmsg']); ?>
    </p>
<?php endif; ?>
<div class="bg-white shadow rounded">
    <?php if (count($estudiantes) > 0): ?>
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Identificación</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($estudiantes as $e): ?>
                    <tr class="border-t">
                        <td class="p-3"><?= $e['identificacion'] ?></td>
                        <td class="p-3"><?= $e['nombres'] ?> <?= $e['apellidos'] ?></td>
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

<dialog class="w-full max-w-sm bg-white p-6 rounded-xl shadow" id="importModal">
    <form method="POST" action="/admin/estudiantes/import" enctype="multipart/form-data">
        <h3 class="text-2xl font-bold text-gray-900 text-center mb-4">Importar estudiantes</h3>

        <input type="file" name="csv" accept=".csv" required>

        <div class="mt-4 flex justify-evenly items-center">
            <button class="bg-transparent hover:bg-blue-300 text-blue-700 font-semibold hover:text-white py-2 px-4 border border-blue-500 hover:border-transparent rounded" type="button" onclick="importModal.close()">Cancelar</button>
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" type="submit">Importar</button>
        </div>
    </form>
</dialog>
