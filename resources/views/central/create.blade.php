<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Tenant</title>

    <!-- Si usas CDN, si no, quítalo porque ya tienes Tailwind compilado -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans antialiased">

    <div class="min-h-screen py-8 flex justify-center">

        <div class="bg-white shadow-md rounded-lg w-full max-w-3xl p-6">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Registrar nuevo Tenant
            </h1>

            <form method="POST" action="{{ route('central.store') }}" class="space-y-4">
                @csrf

                <!-- Campo ID -->
                <div>
                    <label for="id" class="block text-gray-700 font-semibold mb-1">
                        ID del Tenant
                    </label>

                    <input type="text"
                           name="id"
                           id="id"
                           required
                           class="w-full border border-gray-300 rounded px-3 py-2
                                  focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <!-- Botones -->
                <div class="flex justify-end space-x-2 pt-4">

                    <!-- Crear -->
                    <button type="submit"
                        class="px-6 py-2 rounded bg-green-600 text-white font-semibold
                               hover:bg-green-700 transition">
                        Crear
                    </button>

                    <!-- Volver -->
                    <a href="{{ route('dashboard') }}"
                        class="px-6 py-2 rounded bg-gray-600 text-white font-semibold
                               hover:bg-gray-700 transition">
                        Volver
                    </a>
                </div>

            </form>

        </div>

    </div>

</body>
</html>
