@extends('layouts.template')

@section('template_title')
    Informes
@endsection

@section('content')
  
<div class="row">

    @foreach($informes as $informe)
    

            <div class="col-xl-6 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Enero-Marzo</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{$informe->descripcion}}</div>
                                <div class="card-body" >
                                    <b>Fecha inicio</b><p>{{$informe->fecha_inicio}}</p>
                                    <b>Fecha fin</b><p>{{$informe->fecha_fin}}</p>
                                </div>   
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                            <a href="#" class="btn btn-primary  float-right" data-toggle="modal" data-target="#exampleModalCenter">
                                <span class="text ">Editar</span>
                            </a>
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

            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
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
                        <form method="POST" action="{{route('informes-trimestrales.update', $informe->id)}}">
                            
                            {{ csrf_field() }}
                            {{method_field('PATCH')}}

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
            </div>

    @endforeach

</div>

@if($errors->any())<script>
    $('#createclient').modal('hide');
</script>
@endif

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
            <form method="post" action="{{route('informes-trimestrales.update',$)}}">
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


@endsection
