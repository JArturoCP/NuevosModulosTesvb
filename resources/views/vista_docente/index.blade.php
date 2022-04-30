@extends('layouts.template')
@section('content')
    @if(isset($vista_docente[0]))
    <span class="badge badge-pill badge-primary"
          style="float: right;margin-top: -35px; background: #43a1d2;"> <label>{{$vista_docente[0]->nombre}}  </label> {{$vista_docente[0]->periodo}}
    </span>
    @endif
    <div>
        <div>
            <div class="w3-card-4 " style="max-width: 1000rem;">
                <header class="w3-container" style="background-color: #1a386a">
                    <h1 style="color:white;font-size: 1.75rem;">Programas De Estudio</h1>
                </header>
                <div class="w3-container">
                    <div class="card-body">
                        <div class="container overflow-hidden">
                            <div class="row gx-5">
                                <div class="col">
                                    <div class="accordion" id="accordionExample">
                                            @foreach($materias_carrera as $materias_carreras )
                                            @if(isset($materias_carreras[0]))
                                            <div class="list-group col-md-8">
                                                <a href="{{url("get_carreras",$materias_carreras[0] ->id_carrera)}}"
                                                    data-toggle="tooltip"
                                                     title="Gestionar Materias de {{$materias_carreras[0]->carrera}} "
                                                    class="list-group-item list-group-item-action">
                                                     {{$materias_carreras[0]->carrera}}
                                                 </a>
                                            </div>
                                            @endif
                                            @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
