<?php ob_start(); ?>
<section class="w-full max-w-sm bg-white p-6 rounded-xl shadow">

    <header class="flex flex-col items-center mb-6">
        <img
            alt="Educovota logo"
            src="/images/Escudo San Pablo.png"
            class="h-16 mb-4" />

        <h1 class="text-2xl font-bold text-gray-900">
            IED San Pablo
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Bienvenido a Educovota
        </p>
    </header>

    <?php if (!empty($_SESSION['error'])): ?>
        <p class="text-red-600 text-sm mb-4">
            <?= $_SESSION['error'];
            unset($_SESSION['error']); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="/admin/login" class="space-y-4">

        <div>
            <label class="block text-md font-medium text-gray-700 mb-1">
                Usuario
            </label>

            <input
                type="text"
                name="username"
                required
                placeholder="Usuario"
                class="w-full px-2 py-1 rounded-lg border border-gray-400 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-md font-medium text-gray-700 mb-1">
                Contraseña
            </label>

            <input
                type="password"
                name="password"
                required
                placeholder="Contraseña"
                class="w-full px-2 py-1 rounded-lg border border-gray-400 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <button
            type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-500 transition">
            Entrar
        </button>

    </form>

</section>

<?php
$content = ob_get_clean();

require __DIR__ . '/../layout/base.php';