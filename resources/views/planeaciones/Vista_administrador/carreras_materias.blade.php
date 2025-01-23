@extends('layouts.template')

@section('content')
    @if(isset($carrerasMaterias[0]))
    @endif
    <div>
        <div>
            <div class="w3-card-4" style="max-width: 1000rem;">
                <header class="w3-container" style="background-color: #1a386a">
                    <h1 style="color:white;font-size: 1.75rem;">Programas De Estudio</h1>
                </header>
                <div class="w3-container">
                    <div class="card-body">
                        <div class="container overflow-hidden">
                            <div class="row gx-5">
                                <div class="col">
                                    <div class="accordion" id="accordionExample">
                                        @foreach($carrerasMaterias as $carrera)
                                            <div class="list-group col-md-8 mb-3">
                                                <a href="{{ route('admin.lista_carreras', $carrera['carrera']->id_carrera) }}"
                                                   data-toggle="tooltip"
                                                   title="Gestionar Materias de {{ $carrera['carrera']->carrera }}"
                                                   class="list-group-item list-group-item-action">
                                                    {{ $carrera['carrera']->carrera }}
                                                </a>
                                            </div>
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
