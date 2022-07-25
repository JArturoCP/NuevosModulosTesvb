 <!--  eldrich -->
@extends('layouts.template')

@section('template_title')
    Registrar protocolo
@endsection

@section('content')


    <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <div style="display: flex; justify-content: space-between; align-items: center;">

                                <span id="card_title">
                                    {{ __('Protocolos') }}
                                </span>


                                <button type="button" title="Agregar nuevo protocolo" data-toggle="modal" data-target="#modal_prot" class="btn btn-success btn-rounded btn-icon">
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
                            <div class="card-body"  >                            
                                    @if (session('success'))
                                    <div class="alert alert-success" role="success">
                                    {{ session('success') }}
                                    </div>
                                    @endif          
                                    
            
                                     <tbody>            
          
                                        @foreach ($protocolos as $protocolo)
                                        <div class="col-md-4">

                                            <div class="card card-user" >

                                                <div  class="card-body" title="{{$protocolo->titulo}}">

                                                    <p class="card-text">
                                                    <div class="author">
                                                        <a href="{{ route('investigacion-g-protocolo.show', $protocolo->id_protocolo) }}">

                                                        <h5 class="title  mt-3">{{$protocolo->titulo}}</h5>
                                                        </a>
                                                        <p class="description "><br>
                                                        <label  for="f_inicio">Fecha de inicio</label>

                                                        <br>{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</p>
                                                        <label for="f_final">Fecha de termino</label>
                                                        <br>{{date("j-m-Y",strtotime($protocolo->f_final))}}</p>

                                                        <label for="">Línea</label>
                                                        <br  value="{{$protocolo->id_linea}}">{{$protocolo->descripcion_l}}</p>

                                                    </div>
                                                    </p>
                                                </div>

                                                <div class="card-footer">
                                                    <div class="button-container">
                                                    <!--Botones-->
                                                    <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}" class="btn btn-primary" ><i class="material-icons" title="Actividades"><i class="fas fa-book"></i></i></a>
                                                    <a href="{{ asset('storage/files/'.$protocolo->archivo_pdf)}}" class="btn btn-success" ><i class="material-icons" title="Ver PDF"><i class="fas fa-file"></i></i></a>
                                                    <a href="{{ route('investigacion-g-protocolo.show', $protocolo->id_protocolo) }}" class="btn btn-info" title="Agregar Actividades" ><i class="fas fa-clipboard"></i></a>
                                                    <a href="#" data-toggle = "modal" data-target = "#modal-edit2{{$protocolo->id_protocolo}}" title="Editar" class="btn btn-warning"><i class="material-icons"><i class="fas fa-edit"></i></i></a>
                                                    @include("investigacion.protocolos.edit")
                                                    <!--Modal Delete-->
                                                    <button type="button" rel="tooltip" data-toggle = "modal" data-target = "#confirm-delete{{ $protocolo->id_protocolo}}"  data-placement="left" title="Eliminar "  type="submit" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                        <div class="modal fade" id="confirm-delete{{ $protocolo->id_protocolo}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        Eliminar registro
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        ¿Esta seguro de eliminar este registro? El protocolo se borrara de forma permanente
                                                                    </div>
                                                                    <div class="modal-footer" >
                                                                        <form action="{{ route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo) }}" method="POST">
                                                                            <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                            {{ csrf_field() }}
                                                                            {{ method_field('DELETE') }}
                                                                            <button type="submit" class="btn btn-danger " >Eliminar</button>
                                                                        </form>
                                                                    </div>                                                               
                                                                </div>
                                                            </div>
                                                        </div>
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

<!-- @include("investigacion.protocolos.create") -->

@if($errors->any())
            @push("scripts")
                <script type="text/javascript">
                    new bootstrap.Modal(document.getElementById('modal-edit2{{old("id_protocolo")}}')).show();
                </script>
            @endpush
@endif

@if($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal_prot{{old("id_protocolo")}}')).show();
        </script>
    @endpush
@endif
@endsection


