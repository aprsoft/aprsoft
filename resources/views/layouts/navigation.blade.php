<nav x-data="{
        open:false,
        rAdmin:false,
        rSup:false,
        rCust:false,
        rMeters:false,
        rContracts:false,
        rPayments:false,
        rGestion:false,
        rReports:false,
        rProfile:false
    }"
    class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">

    <!-- PRIMARY -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">

            <!-- LEFT -->
            <div class="flex">
           
                <!-- LOGO -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo
                            class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200"/>
                    </a>
                   
                    
                </div>

                <!-- DESKTOP MENU -->
                <div class="hidden sm:flex sm:ms-10 space-x-8 h-16">

                    <!-- ADMIN -->
                    <div class="flex items-center h-16">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="h-16 inline-flex items-center px-1 border-b-2 text-sm font-medium
                                    {{ request()->routeIs('users.*','stretches.*','services.*')
                                        ? 'border-emerald-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-emerald-500 hover:text-gray-700'
                                    }}">
                                    Administración
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                {{-- <x-dropdown-link :href="route('users.index')">Usuarios</x-dropdown-link> --}}
                                {{-- <x-dropdown-link :href="route('stretches.index')">Tramos</x-dropdown-link> --}}


                                {{-- SUBMENU USUARIOS --}}
                                <div x-data="{ open: false }" class="relative">
                                    <button
                                        @click.stop="open = !open"
                                        class="flex w-full items-center justify-between px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Usuarios
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                        </svg>
                                    </button>

                                    <div
                                        x-show="open"
                                        @click.outside="open = false"
                                        x-transition
                                        class="ml-4 border-l border-gray-200"
                                    >
                                        <x-dropdown-link :href="route('users.index')">
                                            Listado
                                        </x-dropdown-link>
                                        <x-dropdown-link :href="route('users.create')">
                                            Crear Usuario
                                        </x-dropdown-link>
                                    </div>
                                </div>

                                {{-- SUBMENU SERVICIOS --}}
                                <div x-data="{ open: false }" class="relative">
                                    <button
                                        @click.stop="open = !open"
                                        class="flex w-full items-center justify-between px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Servicios
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                        </svg>
                                    </button>

                                    <div
                                        x-show="open"
                                        @click.outside="open = false"
                                        x-transition
                                        class="ml-4 border-l border-gray-200"
                                    >
                                        <x-dropdown-link :href="route('services.index')">
                                            Listado
                                        </x-dropdown-link>
                                        <x-dropdown-link :href="route('services.create')">
                                            Crear Servicio
                                        </x-dropdown-link>
                                    </div>
                                </div>

                                {{-- SUBMENU TRAMOS --}}
                                <div x-data="{ open: false }" class="relative">
                                    <button
                                        @click.stop="open = !open"
                                        class="flex w-full items-center justify-between px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Tramos
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                        </svg>
                                    </button>

                                    <div
                                        x-show="open"
                                        @click.outside="open = false"
                                        x-transition
                                        class="ml-4 border-l border-gray-200"
                                    >
                                        <x-dropdown-link :href="route('stretches.index')">
                                            Listado
                                        </x-dropdown-link>
                                        <x-dropdown-link :href="route('stretches.create')">
                                            Crear Tramos
                                        </x-dropdown-link>
                                    </div>
                                </div>
                            </x-slot>
                        </x-dropdown>
                    </div>


                    <!-- SUPPLIERS -->
                    <div class="flex items-center h-16">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="h-16 inline-flex items-center px-1 border-b-2 text-sm font-medium
                                    {{ request()->routeIs('suppliers.*')
                                        ? 'border-emerald-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-emerald-500'
                                    }}">
                                    Proveedores
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('suppliers.index')">Listado</x-dropdown-link>
                                <x-dropdown-link :href="route('documents.supplier.index')">Documentos</x-dropdown-link>
                                <x-dropdown-link :href="route('suppliers.create')">Crear Proveedor</x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- CLIENTES -->
                    <div class="flex items-center h-16">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="h-16 inline-flex items-center px-1 border-b-2 text-sm font-medium
                                    {{ request()->routeIs('customers.*')
                                        ? 'border-emerald-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-emerald-500'
                                    }}">
                                    Clientes
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('customers.index')">Listado</x-dropdown-link>
                                <x-dropdown-link :href="route('documents.customer.index')">Documentos</x-dropdown-link>
                                <x-dropdown-link :href="route('customers.create')">Crear Cliente</x-dropdown-link>
                                <x-dropdown-link :href="route('documents.customer.overdue')">Clientes Morosos</x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- MEDIDORES -->
                    <div class="flex items-center h-16">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="h-16 inline-flex items-center px-1 border-b-2 text-sm font-medium
                                    {{ request()->routeIs('meters.*')
                                        ? 'border-emerald-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-emerald-500'
                                    }}">
                                    Medidores
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('meters.index')">Listado</x-dropdown-link>
                                {{-- <x-dropdown-link :href="route('documents.meter.index')">Documentos</x-dropdown-link> --}}
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- CONTRATOS -->
                    <div class="flex items-center h-16">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="h-16 inline-flex items-center px-1 border-b-2 text-sm font-medium
                                    {{ request()->routeIs('contracts.*','documents.')
                                        ? 'border-emerald-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-emerald-500'
                                    }}">
                                    Contratos
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('contracts.active.index')">Listado Vigentes</x-dropdown-link>
                                <x-dropdown-link :href="route('contracts.terminated.index')">Listado Terminados</x-dropdown-link>
                                <x-dropdown-link :href="route('contracts.create')">Crear Contrato</x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- CAJA -->
                    <div class="flex items-center h-16">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="h-16 inline-flex items-center px-1 border-b-2 text-sm font-medium
                                    {{ request()->routeIs('payments.*')
                                        ? 'border-emerald-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-emerald-500'
                                    }}">
                                    Pagos
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('payments.index.create')">Caja</x-dropdown-link>
                                <x-dropdown-link :href="route('reports.cash')">Informe de Caja</x-dropdown-link>
                                <x-dropdown-link :href="route('payments.index')">Comprobantes de Pago</x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- GESTION -->
                    <div class="flex items-center h-16">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="h-16 inline-flex items-center px-1 border-b-2 text-sm font-medium
                                    {{ request()->routeIs('readings.*','documents.*')
                                        ? 'border-emerald-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-emerald-500'
                                    }}">
                                    Gestion
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('readings.create')"> I/Lecturas (DTE)</x-dropdown-link>
                                {{-- <x-dropdown-link :href="route('payments.create')">Informe de Caja</x-dropdown-link>
                                <x-dropdown-link :href="route('payments.index')">Comprobantes de Pago</x-dropdown-link> --}}
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- REPORTES -->
                    <div class="flex items-center h-16">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="h-16 inline-flex items-center px-1 border-b-2 text-sm font-medium
                                    {{ request()->routeIs('reports.*')
                                        ? 'border-emerald-500 text-gray-900'
                                        : 'border-transparent text-gray-500 hover:border-emerald-500'
                                    }}">
                                    Reportes
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('reports.amountMts3PerYear')"> Mts3|Montos Mensuales x Año</x-dropdown-link>
                                <x-dropdown-link :href="route('readings.create')"> Consumo </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>
                    

                    {{-- <x-nav-link :href="route('readings.create')"
                                class="h-16 inline-flex items-center px-1 border-b-2 text-sm font-medium"
                                :class="request()->routeIs('readings.*') ? 'border-emerald-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-emerald-500 hover:text-gray-700'">
                        I/Lecturas
                    </x-nav-link> --}}


                </div>
            </div>

            <!-- PROFILE DESKTOP -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="h-16 inline-flex items-center px-3 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:border-emerald-500">
                            {{ Auth::user()->name }}
                            <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293L10 12l4.707-4.707-1.414-1.414L10 9.172 6.707 5.879z"/>
                            </svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- HAMBURGER -->
            <div class="sm:hidden flex items-center">
                <button @click="open = !open" class="p-2">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- RESPONSIVE -->
<div x-show="open"
     x-transition
     class="sm:hidden border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">

    {{-- ================= ADMINISTRACIÓN ================= --}}
    <button @click="rAdmin = !rAdmin"
        class="w-full px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">
        Administración
    </button>

    <div x-show="rAdmin" x-transition class="pl-6 space-y-1">
        <x-responsive-nav-link :href="route('users.index')">Usuarios</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('users.create')">Crear Usuario</x-responsive-nav-link>

        <x-responsive-nav-link :href="route('services.index')">Servicios</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('services.create')">Crear Servicio</x-responsive-nav-link>

        <x-responsive-nav-link :href="route('stretches.index')">Tramos</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('stretches.create')">Crear Tramos</x-responsive-nav-link>
    </div>


    {{-- ================= PROVEEDORES ================= --}}
    <button @click="rSup = !rSup"
        class="w-full px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">
        Proveedores
    </button>

    <div x-show="rSup" x-transition class="pl-6 space-y-1">
        <x-responsive-nav-link :href="route('suppliers.index')">Listado</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('documents.supplier.index')">Documentos</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('suppliers.create')">Crear Proveedor</x-responsive-nav-link>
    </div>


    {{-- ================= CLIENTES ================= --}}
    <button @click="rCust = !rCust"
        class="w-full px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">
        Clientes
    </button>

    <div x-show="rCust" x-transition class="pl-6 space-y-1">
        <x-responsive-nav-link :href="route('customers.index')">Listado</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('documents.customer.index')">Documentos</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('customers.create')">Crear Cliente</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('documents.customer.overdue')">Clientes Morosos</x-responsive-nav-link>
    </div>


    {{-- ================= MEDIDORES ================= --}}
    <button @click="rMeters = !rMeters"
        class="w-full px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">
        Medidores
    </button>

    <div x-show="rMeters" x-transition class="pl-6 space-y-1">
        <x-responsive-nav-link :href="route('meters.index')">Listado</x-responsive-nav-link>
    </div>


    {{-- ================= CONTRATOS ================= --}}
    <button @click="rContracts = !rContracts"
        class="w-full px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">
        Contratos
    </button>

    <div x-show="rContracts" x-transition class="pl-6 space-y-1">
        <x-responsive-nav-link :href="route('contracts.active.index')">
            Listado Vigentes
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('contracts.terminated.index')">
            Listado Terminados
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('contracts.create')">
            Crear Contrato
        </x-responsive-nav-link>
    </div>


    {{-- ================= PAGOS ================= --}}
    <button @click="rPayments = !rPayments"
        class="w-full px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">
        Pagos
    </button>

    <div x-show="rPayments" x-transition class="pl-6 space-y-1">
        <x-responsive-nav-link :href="route('payments.index.create')">Caja</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('reports.cash')">Informe de Caja</x-responsive-nav-link>
        <x-responsive-nav-link :href="route('payments.index')">Comprobantes de Pago</x-responsive-nav-link>
    </div>


    {{-- ================= GESTIÓN ================= --}}
    <button @click="rGestion = !rGestion"
        class="w-full px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">
        Gestión
    </button>

    <div x-show="rGestion" x-transition class="pl-6 space-y-1">
        <x-responsive-nav-link :href="route('readings.create')">
            I/Lecturas (DTE)
        </x-responsive-nav-link>
    </div>


    {{-- ================= REPORTES ================= --}}
    <button @click="rReports = !rReports"
        class="w-full px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">
        Reportes
    </button>

    <div x-show="rReports" x-transition class="pl-6 space-y-1">
        <x-responsive-nav-link :href="route('reports.amountMts3PerYear')">
            Mts3 | Montos Mensuales x Año
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('readings.create')">
            Consumo
        </x-responsive-nav-link>
    </div>


    {{-- ================= PERFIL ================= --}}
    <button @click="rProfile = !rProfile"
        class="w-full px-4 py-3 text-left font-semibold text-gray-700 dark:text-gray-200">
        {{ Auth::user()->name }}
    </button>

    <div x-show="rProfile" x-transition class="pl-6 space-y-1 pb-4">
        <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-responsive-nav-link :href="route('logout')"
                onclick="event.preventDefault();this.closest('form').submit();">
                Log Out
            </x-responsive-nav-link>
        </form>
    </div>

</div>


</nav>
