<?php

/** @var array<int, array{id:int, nombre:string}> $categorias */ ?>

<h1 class="text-2xl font-bold mb-6">Crear candidato</h1>

<div class="bg-white shadow rounded">
    <?php if (count($categorias) !== 0): ?>

        <form method="POST"
            action="/admin/candidatos"
            enctype="multipart/form-data"
            class="bg-white p-6 rounded shadow space-y-4 max-w-xl">

            <div>
                <label for="nombre" class="block mb-1 font-medium">
                    Nombre
                </label>

                <input
                    id="nombre"
                    type="text"
                    name="nombre"
                    required
                    autocomplete="name"
                    class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label for='categoria_id' class="block mb-1 font-medium">Categoría</label>

                <select
                    name="categoria_id"
                    class="w-full border rounded px-3 py-2">
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id'] ?>">
                            <?= $c['nombre'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Foto</label>
                <input
                    type="file"
                    name="foto"
                    accept="image/*"
                    required
                    class="w-full">
            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Crear candidato
            </button>

        </form>

    <?php else: ?>

        <p class="italic text-center">Debes crear categorias antes de crear candidatos</p>

    <?php endif ?>

</div>

<?php
