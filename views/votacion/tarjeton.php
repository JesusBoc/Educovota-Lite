<div class="bg-gray-200 m-auto h-full">
    <h1 class="text-2xl font-bold mb-2 text-center">
        <?= htmlspecialchars($categoriaNombre) ?>
    </h1>

    <?php if (count($candidatos) === 0): ?>
        <p class="italic text-center">No hay candidatos para esta categoria</p>
    <?php else: ?>

        <form method="POST" action="/votar">

            <input type="hidden" name="categoria_id" value="<?= $categoriaId ?>">

            <div class="flex gap-2 justify-center flex-wrap">

                <?php foreach ($candidatos as $candidato): ?>

                    <label class="cursor-pointer group">

                        <input
                            type="radio"
                            name="candidato_id"
                            value="<?= $candidato['id'] ?>"
                            class="hidden peer"
                            required>

                        <div class="ballotCard">

                            <div class="relative">

                                <img
                                    src="<?= $candidato['foto'] ?>"
                                    alt="<?= htmlspecialchars($candidato['nombre']) ?>"
                                    class="w-full aspect-3/4 object-cover">

                                <div class=" absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <span style="text-shadow: 2px 2px 6px rgba(0,0,0,0.5)" class="text-white tracking-widest text-9xl font-black opacity-30 -rotate-45 select-none">
                                        0<?= $candidato['numero'] ?>
                                    </span>
                                </div>

                            </div>

                            <div class="p-3 text-center">

                                <p class="font-medium text-lg leading-tight">
                                    <?= htmlspecialchars($candidato['nombre']) ?>
                                </p>

                            </div>

                        </div>

                    </label>

                <?php endforeach; ?>

                <label class="cursor-pointer group flex">

                    <input
                        type="radio"
                        name="candidato_id"
                        value=""
                        class="hidden peer"
                        required>

                    <div style="width: 300px;" class="ballotCard flex flex-col">

                        <div class="inset-0 pointer-events-none grow flex flex-wrap content-center">
                            <p class="text-black text-center text-7xl font-black select-none text-wrap text-shadow-lg">
                                Voto en blanco
                            </p>
                        </div>


                        <div class="p-3 text-center">

                            <p class="font-medium text-lg leading-tight">
                                Voto en blanco
                            </p>

                        </div>

                    </div>

                </label>
            </div>

            <div class="mt-4 flex justify-center">

                <button
                    id="voteButton"
                    disabled
                    type="submit"
                    class="bg-blue-600 cursor-pointer text-white px-6 py-3 rounded-lg font-semibold enabled:hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Registrar voto
                </button>

            </div>

        </form>
        <script>
            document.querySelectorAll('input[name="candidato_id"]').forEach(r => {
                r.addEventListener('change', () => {
                    document.getElementById('voteButton').disabled = false
                })
            })
        </script>
    <?php endif ?>
</div>