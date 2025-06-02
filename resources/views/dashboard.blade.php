<x-app-layout>
    <x-slot name="header">
       {{--  <h1 style="font-family: fantasy; font-size:30px; color: cornflowerblue;">
            SISTEMA INTEGRAL DE LA FACULTAD DE INGENIERÍA DEL EJÉRCITO
        </h1> --}}
    </x-slot>
<style>
    .disabled-link {
        opacity: 0.6;
        pointer-events: none; /* Hace que el enlace no sea clicable */
        cursor: not-allowed; /* Cambia el cursor para indicar que está deshabilitado */
    }
</style>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="jumbotron no-seleccionable" style="text-align: center; padding: 1rem 2rem;">
                                    <h1 style="font-family: fantasy; font-size:30px; color: cornflowerblue; padding-bottom: 120px;">
                                        SISTEMA INTEGRAL DE LA FACULTAD DE INGENIERÍA DEL EJÉRCITO
                                    </h1>
                                    @php
                                        $user = auth()->user();
                                        $roles = $user->getRoleNames(); // Obtiene los nombres de los roles
                                        $permissions = $user->getAllPermissions();
                                    @endphp

                               {{--  <h3>Permisos:</h3>
                                <ul>
                                    <h3>Roles:</h3>
                                    <ul>
                                        @foreach($roles as $role)
                                            <li>{{ $role }}</li>
                                        @endforeach
                                    </ul>

                                    <h3>Permisos:</h3>
                                    <ul>
                                        @foreach($permissions as $permission)
                                            <li>{{ $permission->name }}</li>
                                        @endforeach
                                    </ul>

                                </ul> --}}

                                    <div class="row">
                                        <div class="col-md-6 p-4">
                                            <a href="{{ route('parte-novedades.index') }}" class="card-link">
                                                <div class="card">
                                                    <div class="card-body">
                                                        PARTE DE NOVEDADES
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6 p-4">
                                            <a href="{{ route('solicitudTarjeta.index') }}" class="card-link">
                                                <div class="card">
                                                    <div class="card-body">
                                                        TARJETAS DE INGRESO
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        @can('tickets.ver')
                                        <div class="col-md-6 p-4">
                                            <a href="{{ route('tickets.index') }}" class="card-link">
                                                <div class="card">
                                                    <div class="card-body">
                                                        TICKETS
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                        @endcan
                                        @can('salida-guarnicion.ver')
                                            <div class="col-md-6 p-4">
                                                <a href="{{ route('salida-guarnicion.index') }}" class="card-link">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            SALIDA DE GUARNICION
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endcan
                                        </div>
                                        <div class="row">
                                        <div class="col-md-6 p-4">
                                            @if(auth()->user()->hasRole('Administrador Efectos'))
                                                <a href="{{ route('sifie.index') }}" class="card-link">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            SISTEMA DE EFECTOS
                                                        </div>
                                                    </div>
                                                </a>
                                            @else
                                                <div class="card disabled-link">
                                                    <div class="card-body">
                                                        SISTEMA DE EFECTOS
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="col-md-6 p-4">
                                            @if(auth()->user()->hasRole('Administrador Efectos'))
                                                <a href="{{ route('sifie.guardia') }}" class="card-link">
                                                <div class="card">
                                                    <div class="card-body">
                                                        GUARDIA
                                                    </div>
                                                </div>
                                                </a>
                                            @else
                                                <div class="card disabled-link">
                                                    <div class="card-body">
                                                        GUARDIA
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        </div>
                                        {{-- <div class="col-md-4">
                                            <div class="card">
                                                <div class="card-body">
                                                    GUÍA TELEFONICA
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
