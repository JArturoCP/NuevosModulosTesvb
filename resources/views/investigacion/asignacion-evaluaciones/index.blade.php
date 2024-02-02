@extends('layouts.template')

@section('template_title')
    Asignación de Informes
@endsection

@section('css')

    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >

    <meta charset="utf-8">
@endsection

@section('content')
    <!-- Nav pills -->

    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="pill" href="#tabAsignado">Asignados</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabSinasignar">Sin Asignar</a>
        </li>
    </ul>

    <!-- Tab panes -->

    <div class="tab-content">

    </div>

@endsection