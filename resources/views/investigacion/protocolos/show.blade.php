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
                <div class="card-body">

                <form>
                <h5 class="title  mt-3">Actividades</h5>
                    <div class="form-row mt-3">
                            <div class="col">
                                <label for="titulo">Descripcion</label>
                                <textarea id="titulo" name="titulo" class="form-control">
                                </textarea>
                            </div>
                            <div class="col">
                                <label for="titulo">Monto Solicitado</label>
                                <textarea id="titulo" name="titulo" class="form-control">
                                </textarea>
                            </div>

                            </div>  
                                <div class="form-group"> 
                        <div class="form-row mt-3">
                            <div class="col">
                                <label for="f_inicio">Fecha de inicio</label>
                                <input type="date" class="form-control" name="f_inicio" placeholder="Fecha de inicio">
                            </div>
                            <div class="col">
                                <label for="f_final">Fecha de termino</label>
                                <input type="date" class="form-control" name="f_final" placeholder="Fecha de Termino">
                            </div>

                        </div>
                        
                                
                        <div class="form-row mx-3 d-md-block ">
                            <input type="submit" class="btn btn-success" value="Guardar">
                        </div>

                        <table class="table">
                            <label for="">Propuestas</label>
                            <thead>
                            <tr>

                                <th scope="col"># </th>
                                <th scope="col">Descripcion</th>
                                <th scope="col">Fecha de inicio</th>
                                <th scope="col">Fecha de termino </th>
                                <th scope="col">Acciones</th>
                                
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td>Revision Bibliografica</td>
                                <td>07/03/2022</td>
                                <td> 20/03/2022</td>
                                <td>
                                    <button type="button" class="btn btn-danger">Eliminar
                                        <i class="bi bi-archive-fill"></i>
                                    </button>
                                </td>
                                <td>
                                    <input type="submit" class="btn btn-warning" value="Editar ">
                                        <i class="bi bi-archive-fill"></i>
                                    </button>
                                </td>

                            </tr>
                            <tr>
                                <th scope="row">2</th>
                                <td>Planificacion del Estudio</td>
                                <td>01/04/2022</td>
                                <td>15/04/2022</td>
                                <td>
                                    <button type="button" class="btn btn-danger">Eliminar
                                        <i class="bi bi-archive-fill"></i>
                                    </button>
                                </td>
                                <td>
                                    <input type="submit" class="btn btn-warning" value="Editar ">
                                    <i class="bi bi-archive-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <i class="bi bi-eye-fill"></i>

                            </tr>
                            <i class="bi bi-eye-fill"></i>

                            </tbody>
                        </table>
                    </div>
                </form>
                </div>
                </div> 
                
                      
                <a href="{{ route('protocolos.index')}}" data-placement="left" title="Regresar" class="btn btn-success" style="width: 95px;   margin-left: 90%;margin-top: 10px">Regresar</a>
                </div>
            </div>
        </div>
    </div>
    <!--Actividades -->
                                                    
@endsection