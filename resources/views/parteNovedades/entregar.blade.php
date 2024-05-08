@extends('adminlte::page')

@section('title', 'Solicitud de Tarjeras de Ingreso a la FIE')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">

@endpush
@section('content_header')
    <h1>Entregar Tarjeta de Ingreso a la FIE</h1>
@stop

@section('content')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
@endif
<div class="container">
    <div class="card">
        <div class="card-body">
            {!! Form::open(['route' => ['tarjeta.finalizar', $id]]) !!}
                <div class="row">
                    <div class="col-12 col-lg-12 text-center">
                        {!! QrCode::size(200)->generate(route('tarjeta.recibir', $id)) !!}
                    </div>
                    <div class="col-12 col-lg-12 mt-4 text-center">
                        <p>Escanee el QR y firme desde su dispositivo</p>
                    </div>
                </div>


                <div class="text-right">
                    <a class="btn btn-secondary me-2 ms-2" href="{{ route('solicitudTarjeta.index') }}">{{ __('Cancelar') }}</a>
                    {!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
                </div>


            {!! Form::close() !!}
        </div>
    </div>
</div>

@stop

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>






