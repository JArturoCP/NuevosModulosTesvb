@extends('layouts.template')

@section('template_title')
    Convocatorias
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Convocatorias') }}
                            </span>
                            <button type="button"  data-toggle="modal" data-target="#modal_convocatoria" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                       
                        <table class="table table-light">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Convocatoria</th>
                                    <th>Fecha de inicio</th>
                                    <th>Fecha de finalizacion</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                             <tbody>
                             
                                @foreach ($convocatorias as $convocatoria)

                                <tr>
                                                
                                                <td>{{ $convocatoria->id_convocatoria}}</td>
                                                <td>{{ $convocatoria->observaciones}}</td>
                                                <td>{{ $convocatoria->fecha_inicio}}</td>
                                                <td>{{ $convocatoria->fecha_fin}}</td>
                                                
                                                <td>
                                                    
                                                    <button type="button" data-toggle = "modal" data-target = "#confirm-delete{{ $convocatoria->id_convocatoria}}"  data-placement="left" title="Eliminar " type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                    <div class="modal fade" id="confirm-delete{{ $convocatoria->id_convocatoria}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    Eliminar Registro
                                                                </div>
                                                                <div class="modal-body">
                                                                    Esta seguro de Eliminar este Registro?
                                                                </div>
                                                                <div class="modal-footer" >
                                                                    <form action="{{route('convocatorias.destroy',$convocatoria->id_convocatoria)}}" method="POST">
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
                                                        
                                                    
                                                    <a data-toggle="modal" data-target="#ModalPDF2" data-placement="bottom"
                                                        title="Pdf"
                                                        type="button"
                                                        style="margin-left:5px;margin-top:0px;width:35px;height:31px;"
                                                        
                                                        class="btn btn-sm btn-success"><i class="fas fa-file"></i>
                                                    </a> 
                                                    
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
    @include("investigacion.convocatorias.create")
<div class="modal fade" id="ModalPDF2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fluid modal-notify modal-info" role="document">
    <!--Content-->
    <div class="modal-content">
      <!--Header-->
      @foreach ($convocatorias as $convocatoria)
      <div class="modal-header">
        @csrf
        <p class="heading lead">{{ $convocatoria->observaciones }}</p>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="white-text">&times;</span>
        </button>
      </div>
      
      <!--Body-->
      <div class="modal-body">

        <object class="PDFdoc" width="100%" height="500px" type="application/pdf" data="https://www.antennahouse.com/XSLsample/pdf/sample-link_1.pdf"></object>
      </div>
      @endforeach
      <!--Footer-->
      <div class="modal-footer justify-content-center">
        <a type="button" class="btn btn-info">Descargar <i class="far fa-file-pdf ml-1 text-white"></i></a>
        <a type="button" class="btn btn-outline-info waves-effect" data-dismiss="modal">Cerrar <i class="fas fa-times ml-1"></i></a>
      </div>
    </div>
    <!--/.Content-->
  </div>
</div>

@endsection