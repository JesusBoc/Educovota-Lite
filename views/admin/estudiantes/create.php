<h1 class="text-2xl font-bold mb-6">Crear candidato</h1>

<div class="bg-white shadow rounded">
    <form method="POST"
        action="/admin/estudiantes"
        class="dashboardForm">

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
            <label for="apellido" class="block mb-1 font-medium">
                Apellido
            </label>

            <input
                id="apellido"
                type="text"
                name="apellido"
                required
                autocomplete="name"
                class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label for="identificacion" class="block mb-1 font-medium">
                Identificacion
            </label>

            <input
                id="identificacion"
                type="number"
                name="identificacion"
                min='1'
                required
                class="w-full border rounded px-3 py-2">
        </div>

        <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 cursor-pointer">
            Agregar estudiante
        </button>

    </form>
</div>