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
                                <b>Fecha inicio:</b><p>{{$informe->fecha_inicio}}</p>
                                
                                <b>Fecha fin:</b><p>{{$informe->fecha_fin}}</p>

                               
                            </div>
                            <a href="#" class="btn btn-primary btn-icon-split btn-sm d-flex justify-content-end">
                                <span class="text">Editar</span>
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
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

@endforeach

</div>

{{-- <div class="row">
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Julio-Septiembre</div>
                      
                        <div class="card-body">
                        
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Octubre-Diciembre</div>
                        
                        <div class="card-body">
       
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}


@endsection
