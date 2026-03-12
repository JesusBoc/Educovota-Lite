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
                <label for="numero" class="block mb-1 font-medium">
                    Numero
                </label>

                <input
                    id="numero"
                    type="number"
                    name="numero"
                    min='1'
                    required
                    class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1">
                    <span class='font-medium'>Categoria</span>
                    <select
                        name="categoria_id"
                        class="w-full border rounded px-3 py-2">
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= $c['nombre'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>

            <div>
                <label class="block mb-1">
                    <span class='font-medium'>Foto</span>
                    <input
                        type="file"
                        id="fotoInput"
                        accept="image/*"
                        required
                        class="w-full">
                </label>
                <div class="border rounded w-64">
                    <img id="preview" class="max-w-full hidden">
                </div>

                <input
                    type="hidden"
                    name="foto_cropped"
                    id="fotoCropped">
            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Crear candidato
            </button>

        </form>

        <script src="/js/cropper.min.js"></script>

        <script>
            let cropper
            const input = document.getElementById('fotoInput')
            const preview = document.getElementById('preview')
            const form = document.querySelector('form')

            input.addEventListener('change', e => {

                const file = e.target.files[0]

                if (!file) return

                const url = URL.createObjectURL(file)

                preview.src = url
                preview.classList.remove('hidden')

                if (cropper) {
                    cropper.destroy()
                }

                cropper = new Cropper(preview, {
                    aspectRatio: 3 / 4,
                    viewMode: 1,
                    autoCropArea: 1
                })
            })

            form.addEventListener('submit', e => {

                if (!cropper) return

                e.preventDefault()

                const canvas = cropper.getCroppedCanvas({
                    width: 300,
                    height: 400
                })

                canvas.toBlob(blob => {

                    const reader = new FileReader()

                    reader.onloadend = () => {

                        document.getElementById('fotoCropped').value =
                            reader.result

                        form.submit()
                    }

                    reader.readAsDataURL(blob)

                }, 'image/jpeg')

            })
        </script>

    <?php else: ?>

        <p class="italic text-center">Debes crear categorias antes de crear candidatos</p>

    <?php endif ?>

</div>