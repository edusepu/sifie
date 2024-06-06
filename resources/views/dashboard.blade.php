<x-app-layout>
    <x-slot name="header">
       {{--  <h1 style="font-family: fantasy; font-size:30px; color: cornflowerblue;">
            SISTEMA INTEGRAL DE LA FACULTAD DE INGENIERÍA DEL EJÉRCITO
        </h1> --}}
    </x-slot>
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
                                        <div class="col-md-6 p-4">
                                            <a href="{{ route('sifie.index') }}" class="card-link">

                                            <div class="card">

                                                <div class="card-body">
                                                    SISTEMA DE EFECTOS
                                                </div>
                                            </div>
                                        </a>
                                        </div>
                                        <div class="col-md-6 p-4">
                                            <a href="{{ route('sifie.guardia') }}" class="card-link">

                                            <div class="card">

                                                <div class="card-body">
                                                    GUARDIA
                                                </div>
                                            </div>
                                        </a>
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
