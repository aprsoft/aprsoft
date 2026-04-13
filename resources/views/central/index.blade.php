<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenants Registrados</title>

    <!-- Tailwind CDN para ejemplo (puedes quitarlo si ya compilas assets) -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans antialiased">

    <div class="min-h-screen flex flex-col justify-center items-center py-8">

        <!-- Contenedor estilo tarjeta Breeze -->
        <div class="bg-white shadow-md rounded-lg w-full max-w-4xl p-6">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Lista de Tenants Registrados
            </h1>
            {{-- Botón Crear Tenant --}}
                    <div class="mb-4">
                        <a href="{{ route('central.create') }}"
                           class="inline-block bg-green-600 text-white font-semibold px-6 py-2 rounded hover:bg-green-700 transition">
                            Crear Tenant
                        </a>
                    </div>

            @if($domains->isEmpty())

                <div class="p-4 bg-yellow-50 border border-yellow-200 text-yellow-700 rounded">
                    No hay tenants registrados.
                </div>

            @else

                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full text-sm text-left">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="px-4 py-3 font-medium text-gray-700">ID del Tenant</th>
                                <th class="px-4 py-3 font-medium text-gray-700">Dominio</th>
                                <th class="px-4 py-3 font-medium text-gray-700">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @foreach($domains as $domain)
                                <tr class="hover:bg-gray-50 transition">

                                    <td class="px-4 py-3">
                                        {{ $domain->tenant->id ?? 'N/A' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $domain->domain }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex space-x-2">

                                            <!-- Botón Ir -->
                                            <a href="http://{{ $domain->domain }}"
                                                target="_blank"
                                                class="px-3 py-2 rounded-md bg-gray-700 text-white text-sm font-semibold hover:bg-gray-800 transition">
                                                Ir
                                            </a>

                                            <!-- Botón eliminar -->
                                            <form action="{{ route('central.destroy', $domain->tenant->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Seguro quieres eliminar este tenant?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="px-3 py-2 rounded-md bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition">
                                                    Eliminar
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

            @endif

        </div>

    </div>

</body>
</html>
