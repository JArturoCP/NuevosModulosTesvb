@extends('layouts.template')

@section('template_title')
    Protocolo
@endsection

@section('content')
    <ul class="breadcrumb">
        <li><a href="{{ route('investigacion-general-protocolo.index') }}">Home</a></li>
        <li><a href=""></a></li>
        <li><a href="#"></a></li>
    </ul>
    <h1 class="h3 mb-0 text-center text-gray-800 " style="font-size:22px;">{{$protocolo->titulo}}</h1>

    <!--Actividades -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Protocolos Actividades') }}
                            </span>
                            <button type="button"  data-toggle="modal" data-target="#modal_actividad" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">

                        <div class="form-group">
                            <h5 class="title  mt-3">Resumen</h5>
                            <p class="card-text">{{ $protocolo->resumen}}</p>
                            <p class="card-text">Fecha de Inicio: {{date("j-m-Y",strtotime($protocolo->f_inicio))}}</p>
                            <p class="card-text">Fecha de Termino: {{date("j-m-Y",strtotime($protocolo->f_final))}}</p>
                        </div>
                        <table class="table table-light">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Descripción</th>
                                    <th>Fecha de inicio</th>
                                    <th>Fecha de finalizacion</th>
                                    <th>Monto Solicitado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                             <tbody>

                                @foreach ($actividades as $actividade)

                                <tr>

                                                <td>{{ $actividade->id_actividad}}</td>
                                                <td>{{ $actividade->descripcion}}</td>
                                                <td >{{date("j-m-Y",strtotime($actividade->f_inicial))}}</td>
                                                <td>{{ date("j-m-Y",strtotime($actividade->f_final))}}</td>
                                                <td>${{ $actividade->monto_solicitado}}</td>

                                                <td>
                                                    <button type="button" data-toggle = "modal" data-target = "#confirm-delete{{ $actividade->id_actividad}}"  data-placement="left" title="Eliminar " type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                    <div class="modal fade" id="confirm-delete{{ $actividade->id_actividad}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    Eliminar Registro
                                                                </div>
                                                                <div class="modal-body">
                                                                    Esta seguro de Eliminar este Registro?
                                                                </div>
                                                                <div class="modal-footer" >
                                                                    <form action="{{route('investigacion-general-protocolo.destroy',$actividade->id_actividad)}}" method="POST">
                                                                        <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                        {{ csrf_field() }}
                                                                        {{ method_field('DELETE') }}
                                                                        <button type="submit" class="btn btn-danger " >Eliminar</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <button type="button" data-toggle = "modal" data-target = "#modal-edit{{ $actividade->id_actividad}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success"><i class="far fa-edit"></i></button>
                                                    @include("investigacion.actividades.edit")
                                                </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
   @include('investigacion.actividades.create')
    @if($errors->any())
        @push("scripts")
            <script type="text/javascript">
                new bootstrap.Modal(document.getElementById('modal_actividad{{old("id_actividad")}}')).show();
            </script>
        @endpush
    @endif
@endsection
