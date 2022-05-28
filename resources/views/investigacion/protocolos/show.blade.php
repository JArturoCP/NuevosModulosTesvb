@extends('layouts.template')

@section('template_title')
    Protocolo
@endsection

@section('content')
    <!--Actividades -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Protocolos') }}
                            </span>
                            <button type="button"  data-toggle="modal" data-target="#modal_actividad" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="form-group">                  
                            <h5 class="title  mt-3">{{$protocolo->titulo}}</h5>
                            <p class="card-text">{{ $protocolo->resumen}}</p>
                            <p class="card-text">Fecha de Inicio: {{ $protocolo->f_inicio }}</p>       
                            <p class="card-text">Fecha de Termino: {{ $protocolo->f_fin }}</p>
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
                                                <td>{{ $actividade->f_inicial}}</td>
                                                <td>{{ $actividade->f_final}}</td>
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
                                                                    <form action="{{route('actividades.destroy',$actividade->id_actividad)}}" method="POST">
                                                                        <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                        {{ csrf_field() }}
                                                                        {{ method_field('DELETE') }}
                                                                        <button type="submit" class="btn btn-danger " >Eliminar</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                
                                                    <a data-toggle="tooltip" data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success"><i class="far fa-edit"></i>   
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
   
@endsection