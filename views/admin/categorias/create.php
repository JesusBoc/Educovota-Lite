<h1 class="dashboardTitle">Crear categoria</h1>

<div class="infoContainer">

    <form method="POST"
        action="/admin/categorias"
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
                class="w-full border rounded px-3 py-2">
        </div>

        <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Crear categoria
        </button>

    </form>

</div>