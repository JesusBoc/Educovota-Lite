<section class="loginCard">

    <header class="flex flex-col items-center mb-6">
        <img
            alt="Educovota logo"
            src="/images/Escudo San Pablo.png"
            class="h-16 mb-4" />

        <h1 class="text-2xl font-bold text-gray-900">
            IED San Pablo
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Bienvenido a Educovota Lite
        </p>
    </header>

    <?php if (!empty($_SESSION['error'])): ?>
        <p class="text-red-600 text-sm mb-4">
            <?= $_SESSION['error'];
            unset($_SESSION['error']); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="/login" class="space-y-4">

        <div>
            <label class="block text-md font-medium text-gray-700 mb-1">
                Documento
            </label>

            <input
                type="text"
                name="identificacion"
                required
                placeholder="Ingresa tu número de documento"
                class="formInput">
        </div>

        <button
            type="submit"
            class="loginButton">
            Entrar
        </button>

    </form>

</section>
