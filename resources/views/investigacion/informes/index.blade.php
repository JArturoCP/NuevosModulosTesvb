@extends('layouts.template')

@section('template_title')
    Informes Trimestrales
@endsection

@section('content')

<div class="card">
    {{-- <div class="card-title">

        
            <button type="button" data-toggle="modal" data-target="" class="btn btn-success btn-rounded btn-icon mb-5" class="p-3 border bg-light">
                <i class="fas fa-plus-circle"></i>
            </button>
  
    </div> --}}
        

    <div class="card-body">

        <div class="row d-flex flex-row-reverse mr-3">
            <button type="button" data-toggle="modal" data-target="#modal-create-informe" class="float-rigth btn btn-success btn-rounded btn-icon floart-right mb-3" class="p-3 border bg-light">
                <i class="fas fa-plus-circle"></i>
            </button> 
        </div>
      

        <div class="row">
        
            @foreach($informes as $informe)
            
                    <div class="col-xl-6 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            {{ $informe->fecha_inicio->formatLocalized('%B') }} - {{ $informe->fecha_fin->formatLocalized('%B') }}
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{$informe->descripcion}}</div>
                                        <div class="card-body" >
                                            <b>Fecha inicio</b><p>{{ucwords($informe->fecha_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                                            <b>Fecha fin</b><p>{{ucwords($informe->fecha_fin->formatLocalized('%A %d %B %Y'))}}</p>
                                        </div>   
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                                <div class="row float-right">
                                    <button type="button" data-toggle="modal" data-target="#confirm-delete{{ $informe->id_informe }}" title="Eliminar" class="btn btn-danger btn-sm float-right ml-2 mr-2"><i class="fas fa-trash-alt"></i></button>
                                        <div class="modal fade" id="confirm-delete{{ $informe->id_informe }}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            Eliminar Registro
                                                        </div>
                                                        <div class="modal-body">
                                                            ¿Esta seguro de eliminar este registro? El informe será borrarado de forma permanente
                                                        </div>
                                                        <div class="modal-footer" >
                                                            <form action="{{route('investigacion-informe.destroy',$informe->id_informe)}}" method="POST">
                                                                <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                    {{ csrf_field() }}
                                                                    {{ method_field('DELETE') }}
                                                                <button type="submit" class="btn btn-danger " >Sí, Eliminar</button>
                                                                </form>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
        
                                    <a class="btn btn-primary mr-2" data-toggle="modal" data-target="#modal-edit-informe{{$informe->id_informe}}">
                                        <span class="text ">Editar</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <form method="post" action="{{ route('games.store') }}">
                        <div class="form-group">
                            @csrf
                            <label for="country_name">Game Name:</label>
                            <input type="text" class="form-control" name="name"/>
                        </div>
                        <div class="form-group">
                            <label for="cases">Price :</label>
                            <input type="text" class="form-control" name="price"/>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Game</button>
                    </form> --}}
        
                    {{-- <div class="col-xl-6 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Abril-Junio</div>
                                        
                                        <div class="card-body">
                                    
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    @include("investigacion.informes.edit")
            @endforeach
        
        </div>
    </div> 
</div>






<!-- Modal -->
{{-- <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle">Editar datos de informe</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <form method="post" action="{{route('investigacion-informe.update',$)}}">
                @csrf
                <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <label for="date">Fecha de inicio</label>
                                <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" style="width: 100%; display: inline;">
                                @error('fecha_inicio') <div class="alert alert-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6">
                                <label for="date">Fecha fin</label>
                                <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" style="width: 100%; display: inline;">
                                @error('fecha_fin') <div class="alert alert-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <br>
                        <label for="descripcion">Descripción</label>
                        <textarea name="descripcion" id="descripcion" cols="50" rows="4"></textarea>
                        @error('descripcion') <div class="alert alert-danger">{{ $message }}</div> @enderror

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div> --}}
@if($errors->any())
                @push("scripts")
                    <script type="text/javascript">
                        new bootstrap.Modal(document.getElementById('modal-edit-informe{{old("id_informe")}}')).show();
                    </script>
                @endpush
@endif

@endsection



