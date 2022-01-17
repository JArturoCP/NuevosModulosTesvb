@extends('layouts.template')
@section('template_title')
    Reticulas
@endsection
@section('content')
    <!-- RETICULAS-->
    <div class="w3-container">
        <div class="w3-card-4 " style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <h1 style="color:white;font-size: 1.75rem;">Reticulas</h1>
            </header>
            <div class="w3-container">
                <div class="card-body">
                    <div class="container">
                        <div class="col-center">
                            <div class="container-fluid py-5">
                                <div class="row" style="position: relative;top: -40px; right: -250px;">
                                    <div class="col-sm-6">
                                        <ul class="list-group">
                                            @foreach($gnral_reticulas as $gnral_reticula)
                                                <a href="{{url("get_materias",$gnral_reticula ['id_reticula'])}}"
                                                   class="btn" data-toggle="tooltip"
                                                   title="Consultar Materias de {{$gnral_reticula ['clave']}} ">
                                                    <li class="list-group-item list-group-item-action">{{$gnral_reticula ['clave']}}</li>
                                                </a>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <small class="d-block text-end mt-3">
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><br><br>
    <!-- FIN RETICULAS-->
@endsection
