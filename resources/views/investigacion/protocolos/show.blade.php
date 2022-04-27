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
                    <a class="nav-link" href="#" data-toggle = "modal" data-target = "#modal_periodo"  data-placement="left" title="Periodo"><i class="fas fa-calendar-alt"></i></a>

                                                <div id="modal_periodo" class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
                                                    <div class="modal-dialog modal-md" role="document">
                                                        <div class="modal-content">

                                                        <div class="modal-body">
                                                            <form action="" method="POST" role="form" id="form_delete">
                                                            <input type="hidden" name="_method" value="DELETE">
                                                            <input type="hidden" name="_token" value="kvX7m7jMrQM4yFbG0CqI58eSDzVijtufsb7yjfPw">
                                                                    Selecciona Periodo
                                                                    <div class="col-md-12">
                                                                        <table class="table table-bordered " Style="background: white;">
                                                                                    <thead>

                                                                                        </thead>
                                                                                        <tbody>                                                                                        
                                                                                        <tr id="" name="">
                                                                                            <td > <a href="#"  id="" class="dropdown-toggle"  aria-expanded="false">
                                                                                                   SEPTIEMBRE 2021 - FEBRERO 2022
                                                                                                </a>
                                                                                            </td>
                                                                                        </tr>

                                                                                        <tr id="" class="periodo" name="" style="background:rgb(51,122,183);">
                                                                                            <td > <a href="#"  id=""  style="color:white;font-weight:bold;" class="dropdown-toggle"  aria-expanded="false">
                                                                                                    MARZO 2022-AGOSTO 2022
                                                                                                  </a>
                                                                                            </td>
                                                                                        </tr>
                                                                                            
                                                                                        <tr id="" name="">
                                                                                            <td > <a href="#"  id="" class="dropdown-toggle"  aria-expanded="false">
                                                                                                    SEPTIEMBRE 2022 - FEBRERO 2023
                                                                                                  </a>
                                                                                            </td>
                                                                                        </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                    </div>
                                                            </div>
                                                                        <div class="modal-footer">
                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        </div>
                                                    </div>                      
                    </ul>
                </div>
                 <!-- -->
                 <table class="table-hover table-sm">
                                    <thead class="text-primary ">
                                    <th>ID</th>
                                    
                                    <th>Fecha de Inicio</th>
                                    <th>Fecha de Termino</th>
                                    <th>Titulo</th>
                                    <th>Resumen</th>
                                   
                                    </thead>
                                    <tbody>
                                    
                                        <tr>
                                        <td>{{ $protocolo->id_protocolo}}</td>
                                        <td>{{ $protocolo->f_inicio }}</td>
                                        
                                        <td>{{ $protocolo->f_fin}}</td>
                                        <td>{{ $protocolo->titulo}}</td>
                                        <td>{{ $protocolo->resumen}}</td>
                                        
                                        <td class="td-actions text-right">
      
                                        </td>
                                        </tr>
                                   
                                    </tbody>
                                </table>                 
                <a href="{{ route('protocolos.index')}}" data-placement="left" title="Regresar" class="btn btn-success" style="width: 95px;   margin-left: 90%;margin-top: 10px">Regresar</a>
                </div>
            </div>
        </div>
    </div>
@endsection