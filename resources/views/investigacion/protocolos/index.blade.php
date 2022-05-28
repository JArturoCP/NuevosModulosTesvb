 <!--  eldrich -->
@extends('layouts.template')

@section('template_title')
    Registrar Protocolo
@endsection

@section('content')
    <div class="container-fluid">
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <div style="display: flex; justify-content: space-between; align-items: center;">

                                <span id="card_title">
                                    {{ __('Protocolos') }}
                                </span>

                                
                                <button type="button" title="Agregar Protocolo" data-toggle="modal" data-target="#modal_prot" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                                </button>
                            </div>
                        </div>
                        @if ($message = Session::get('success'))
                            <div class="alert alert-success">
                                <p>{{ $message }}</p>
                            </div>
                        @endif                              
                    <!--body-->
                            <div class="card-body">
                                    @if (session('success'))
                                    <div class="alert alert-success" role="success">
                                    {{ session('success') }}
                                    </div>
                                    @endif
                                    <div class="row">
                                        @foreach ($protocolos as $protocolo)
                                        <div class="col-md-4">

                                            <div class="card card-user">
                                                
                                                <div  class="card-body" title="{{$protocolo->titulo}}">
                                                
                                                    <p class="card-text">
                                                    <div class="author">
                                                        <a href="{{ route('protocolos.show', $protocolo->id_protocolo) }}">
                                            
                                                        <h5 class="title  mt-3">{{$protocolo->titulo}}</h5>
                                                        </a>
                                                        <p class="description "><br>
                                                        <label  for="f_inicio">Fecha de Inicio</label>
                                                        <br>{{$protocolo->f_inicio}}</p>
                                                        <label for="f_fin">Fecha de Termino</label>
                                                        <br>{{$protocolo->f_fin}}</p>
                                                        
                                                        <label for="">Linea de Investigacion</label>
                                                        <br>{{$protocolo->id_linea}}</p>
                                                        
                                                    </div>
                                                    </p>  
                                                </div>
                                                
                                                <div class="card-footer">
                                                    <div class="button-container">
                                                    <!--Botones-->   
                                                    <a href="{{ asset('storage/files/'.$protocolo->archivo_pdf)}}" class="btn btn-info" ><i class="material-icons" title="Ver PDF">PDF</i></a>
                                                    
                                                    
                                                    <a href="{{ route('protocolos.show', $protocolo->id_protocolo) }}" class="btn btn-info" title="Ver Protocolo" ><i class="material-icons">Ver</i></a>
                                                    <a href="#" data-toggle = "modal" data-target = "#modal-edit2{{$protocolo->id_protocolo}}" title="Editar" class="btn btn-warning"><i class="material-icons">editar</i></a>
                                                    @include("investigacion.protocolos.edit")

                                                    <button type="button" rel="tooltip" data-toggle = "modal" data-target = "#confirm-delete{{ $protocolo->id_protocolo}}"  data-placement="left" title="Eliminar "  type="submit" class="btn btn-danger"><i class="material-icons">delete</i></button>
                                                        <div class="modal fade" id="confirm-delete{{ $protocolo->id_protocolo}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        Eliminar Registro
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        Esta seguro de Eliminar este Registro?
                                                                    </div>
                                                                    <div class="modal-footer" >
                                                                        <form action="{{ route('protocolos.destroy', $protocolo->id_protocolo) }}" method="POST">
                                                                            <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                            {{ csrf_field() }}
                                                                            {{ method_field('DELETE') }}
                                                                            <button type="submit" class="btn btn-danger " >Eliminar</button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <!--FinBotones-->   
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                            @endforeach
                                    </div>
                                </div><!--end card user-->  
                                           
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
@include("investigacion.protocolos.create")


@if(session("modal_edit"))
@include("investigacion.protocolos.edit")
@endif

@if((Session::has("_old_input")))
    @if(array_key_exists("_method",Session::get("_old_input")))
        @include("investigacion.protocolos.edit")
    @else
         @section("scripts")
             <script >
                 $('#modal_prot').modal('show');
             </script>
         @endsection
    @endif
@endif

  
@endsection