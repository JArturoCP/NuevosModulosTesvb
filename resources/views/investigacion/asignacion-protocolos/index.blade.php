@extends('layouts.template')

@section('template_title')
    Asignación de Protocolos
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" > 
@endsection

@section('content')

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span id="card_title">
                    {{ __('Listado de protocolos no asignados') }}
                </span>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                @foreach($protocolos as $protocolo)
                    {{-- @if(empty($protoloco->asignacionEvaluacion)) --}}
                        <div class="col-4">
                            <div class="card">
                                <div class="card-header">
                                    <a href="{{ route('investigacion-g-protocolo.show', $protocolo->id_protocolo) }}">  
                                        <h5 class="title  mt-3">{{$protocolo->titulo}}</h5>
                                    </a>
                                </div>
                                <div class="card-body">
                                    <b>Línea</b><p>{{$protocolo->linea->descripcion_l}}</p>                        
                                    <b>Fecha inicio</b><p>{{ucwords($protocolo->f_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                                    <b>Fecha termino</b><p>{{ucwords($protocolo->f_fin->formatLocalized('%A %d %B %Y'))}}</p>
                                    <form action="{{route('investigacion-jd-asignacionprot.store')}}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id_protocolo" value="{{$protocolo->id_protocolo}}">
                                        <select class="form-control" name="id_investigador" id="id_investigador" data-style="btn-primary">
                                            <option selected> Seleccione una opción </option>
                                            @foreach($investigadores as $investigador)
                                                <option value="{{$investigador->id_investigador}}"> {{$investigador->user->informacionPersonal->nombre}} </option>
                                            @endforeach
                                        </select>
                                       
                                            @error('id_investigador')<div class="text-danger">{{$message}}</div>@enderror
                                        
                                        {{-- @error('id_invstigador') <div class="alert alert-danger"> {{$message}} </div> @enderror --}}
                                        <button type="submit" class="btn btn-primary mt-3 mr-2 float-right">
                                            <span class="text ">Asignar</span>
                                        </button>
                                    </form>                                
                                </div>
                            </div>
                        </div>



                        {{-- <select class="form-control" name="id_carrera" aria-label="Default select example">
                            <option value="{{$linea->carrera_id}}" >{{$linea->carrera->nombre}}</option>
                            @foreach($carreras as $carrera)
                                <option value="{{$carrera->id_carrera}}">{{$carrera->nombre}}</option>
                            @endforeach
                        </select> --}}
                    {{-- @endif --}}
{{-- 
                    <select class="form-control" name="id_carrera" aria-label="Default select example">
                        <option value="{{$linea->carrera_id}}" >{{$linea->carrera->nombre}}</option>
                        @foreach($carreras as $carrera)
                            <option value="{{$carrera->id_carrera}}">{{$carrera->nombre}}</option>
                        @endforeach
                    </select>
                    @if (old("id_linea") == $linea->id_linea)
                        @error('id_carrera')<div class="text-danger">{{$message}}</div>@enderror
                    @endif --}}

                @endforeach
            </div>
        </div>
    </div>
</div>
<br>

{{-- @include("investigacion.aspectos.create") --}}

{{-- @if($errors->any() && old("id_aspecto"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-edit-aspecto{{old("id_aspecto")}}')).show();
        </script>
    @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-aspecto')).show();
        </script>
    @endpush
@endif --}}

@endsection

@section('js')
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
{!! Toastr::message() !!}
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>



<script type="text/javascript">
    $(document).ready( function () {
        $('#table-aspectos').DataTable({
            pageLength : 5,
            lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
            },
        });
    });

    $('.eliminar-aspecto').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de eliminar este registro?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar'
            }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });
</script>

{{-- <script type="text/javascript">
    $('.selectpicker').selectpicker('setStyle', '');
  </script>
   --}}
@endsection

