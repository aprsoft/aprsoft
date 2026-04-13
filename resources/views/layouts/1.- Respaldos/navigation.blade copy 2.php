<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT: Logo + Menu -->
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex"> 

                    <div id="manager" class="relative flex items-center">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                                    {{ request()->routeIs('users.*','stretches.*')
                                        ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                        : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300'
                                    }}">
                                    Administración

                                    <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('users.index')">
                                    Usuarios
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('stretches.index')">
                                    Tramos
                                </x-dropdown-link>
                                
                            </x-slot>
                        </x-dropdown>
                    </div>
                    <div id="suppliers" class="relative flex items-center">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                                    {{ request()->routeIs('suppliers.*','documents.*')
                                        ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                        : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300'
                                    }}">
                                    Proveedores

                                    <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('suppliers.index')">
                                    Listado
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('documents.supplier.index')">
                                    Documentos
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('suppliers.create')">
                                    Crear Proveedor
                                </x-dropdown-link>
                                
                            </x-slot>
                        </x-dropdown>
                    </div>
                    <div id="customers" class="relative flex items-center">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                                    {{ request()->routeIs('customers.*','documents.*')
                                        ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                        : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300'
                                    }}">
                                    Clientes

                                    <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('customers.index')">
                                    Listado
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('documents.customer.index')">
                                    Documentos
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('customers.create')">
                                    Crear Cliente
                                </x-dropdown-link>
                                
                            </x-slot>
                        </x-dropdown>
                    </div> 
                    <div id="contracts" class="relative flex items-center">
                        <x-nav-link :href="route('contracts.index')">
                            Contratos    
                        </x-nav-link>
                    </div>  
                    <div id="readings" class="relative flex items-center">
                        <x-nav-link :href="route('readings.create')">
                            I/lecturas
                        </x-nav-link>
                    </div>   
                </div>
            
            </div>  
            <!-- RIGHT: Alert + Settings -->
            <div class="hidden sm:flex items-center space-x-6">

                <!-- Alert pegado al dropdown -->
                <div name="alert">
                    {{-- <x-alert.alert-bell /> --}}
                    {{-- @livewire('alert-bell') --}}

                </div>

                <!-- Settings Dropdown -->
                <div name="settings_dropdown">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <!-- Menu closed -->
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <!-- Menu open -->
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">

        <!-- Responsive Navigation Links -->
        <div class="pt-2 pb-3 space-y-1">
            <!-- ADMINISTRACIÓN (RESPONSIVE) -->
            <div class="border-t border-gray-200 dark:border-gray-700 pt-2">
                {{-- <div class="px-4 text-xs text-gray-400 uppercase tracking-wide">
                    Administración
                </div>

                <x-responsive-nav-link :href="route('users.index')">
                    Usuarios
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('stretches.index')">
                    Tramos
                </x-responsive-nav-link>
                
            </div>
            <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.index')">
                Usuarios
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('customers.index')">
                Clientes
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('meters.index')">
                Medidores
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('contracts.index')">
                Contratos
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('documents.index')">
                Documentos
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('readings.create')">
                I/Lecturas
            </x-responsive-nav-link> --}}
            <div id="manager" class="relative flex items-center">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                                    {{ request()->routeIs('users.*','stretches.*')
                                        ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                        : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300'
                                    }}">
                                    Administración

                                    <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('users.index')">
                                    Usuarios
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('stretches.index')">
                                    Tramos
                                </x-dropdown-link>
                                
                            </x-slot>
                        </x-dropdown>
                    </div>
                    <div id="suppliers" class="relative flex items-center">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                                    {{ request()->routeIs('suppliers.*','documents.*')
                                        ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                        : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300'
                                    }}">
                                    Proveedores

                                    <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('suppliers.index')">
                                    Listado
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('documents.supplier.index')">
                                    Documentos
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('suppliers.create')">
                                    Crear Proveedor
                                </x-dropdown-link>
                                
                            </x-slot>
                        </x-dropdown>
                    </div>
                    <div id="customers" class="relative flex items-center">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out
                                    {{ request()->routeIs('customers.*','documents.*')
                                        ? 'border-indigo-400 text-gray-900 dark:text-gray-100'
                                        : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300'
                                    }}">
                                    Clientes

                                    <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('customers.index')">
                                    Listado
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('documents.customer.index')">
                                    Documentos
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('customers.create')">
                                    Crear Cliente
                                </x-dropdown-link>
                                
                            </x-slot>
                        </x-dropdown>
                    </div> 
                    <div id="contracts" class="relative flex items-center">
                        <x-nav-link :href="route('contracts.index')">
                            Contratos    
                        </x-nav-link>
                    </div>  
                    <div id="readings" class="relative flex items-center">
                        <x-nav-link :href="route('readings.create')">
                            I/lecturas
                        </x-nav-link>
                    </div>  
        </div>

        <!-- Responsive Alert -->
        <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-3">
            <div name="alert" class="flex items-center">
                {{-- <x-alert.alert-bell /> --}}
                {{-- @livewire('alert-bell') --}}

            </div>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">

            <!-- User Info -->
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <!-- Settings -->
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>

        </div>
    </div>
</nav>
