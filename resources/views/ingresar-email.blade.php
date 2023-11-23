<!-- resources/views/ingresar-email.blade.php -->

 @extends('layouts.appGeneral') <!-- Asegúrate de que esta vista herede la estructura de tu diseño actual -->

 @section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Ingresar Correo Electrónico</div>

                    <div class="card-body">
                        @if(session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('guardar.email') }}">
                            @csrf

                            <div class="form-group">
                                <label for="email">Correo Electrónico</label>
                                <input type="email" id="email" name="email" class="form-control" required autofocus>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    Guardar Correo Electrónico
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
 @endsection
