@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1><b>Vienvenido:</b>{{ Auth::user()->name }}</h1>
    <hr>
@stop

@section('content')

    <div class="row">

        <div class="col-md-4">
    <div class="info-box zoomp"> 
        <img src="{{ url('img/calendario.gif') }}" width="70px" alt="">
            <div class="info-box-content">
                <span class="info-box-text">Gestiones registrados</b></span>
                <span class="info-box-number">{{ $total_gestiones }}gestiones</span>



   </div>
   </div>
   </div>
    <div class="col-md-4">
    <div class="info-box zoomp"> 
        <img src="{{ url('img/calendario.gif') }}" width="70px" alt="">
            <div class="info-box-content">
                <span class="info-box-text">Periodos registrados</b></span>
                <span class="info-box-number">{{ $total_periodos }} periodos</span>



   </div>
   </div>
   </div>
   </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop