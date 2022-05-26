@extends('layouts.template')

@section('template_title')
    Protocolo
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
            <div class="card text-center">
                
                <div class="card-header">
                @csrf
                    <ul class="nav nav-tabs card-header-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="true" href="#">Protocolos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="true" href="{{url("actividades")}}">Actividades</a>
                        
                    </li>
                    

                                                                   
                    </ul>
                </div>
                 <!-- -->
                 <div class="form-group">                  
                    <h5 class="title  mt-3">{{$protocolo->titulo}}</h5>
                    <p class="card-text">{{ $protocolo->resumen}}</p>
                    <p class="card-text">Fecha de Inicio: {{ $protocolo->f_inicio }}</p>       
                    <p class="card-text">Fecha de Termino: {{ $protocolo->f_fin }}</p>
                </div>  
                <div class="form-group"> 
                              
                  
                  
                </div> 
                
                      
                <a href="{{ route('protocolos.index')}}" data-placement="left" title="Regresar" class="btn btn-success" style="width: 95px;   margin-left: 90%;margin-top: 10px">Regresar</a>
                </div>
            </div>
        </div>
    </div>
    <!--Actividades -->
                                                    
@endsection