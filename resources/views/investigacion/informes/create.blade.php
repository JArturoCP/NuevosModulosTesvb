@extends('layouts.template')

@section('template_title')
    Informes Trimestrales
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')

    @push('scripts')
        <script type="text/javascript">
            var datasrcAlumno ={!!$usuarios_alumnos!!}
            console.log(datasrcAlumno);
        </script>
        <script type="text/javascript">
            var datasrcDocente ={!!$usuarios_docentes!!}
        </script>
    @endpush

    {{--<div class="row content-wrapper p-5">--}}
        <form method="POST" action="{{ route('investigacion-jd-informe.store') }}" enctype="multipart/form-data" id="informe_create">
        @csrf

            <input type="hidden" name="id_protocolo" value="{{$protocolo->id_protocolo}}">
            <input type="hidden" name="id_tipo_inf" value="{{$protocolo->f_fin<now()?"2":"1"}}">
            <input type="hidden" name="id_periodo_envio_inf" value="{{$inv_periodo_envio_inf->id_periodo_envio_inf??0}}">

        <div class="col">
            <div class="row">
                <div class="col text-center">
                    <span class="text">
                        Antes de proporcionar la información solicitada, lea cuidadosamente cada uno de los rubros que contiene el presente formato.
                    </span>
                </div>
            </div>
            <div class="card text border-bottom-info">
                <div class="card-header">
                    <h4 class="card-title">{{$protocolo->titulo}}</h4>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Clave: <b>{{$protocolo->clave_registro}}</b></h5>
                    <h5 class="card-title">Tipo de informe: <b>{{$protocolo->f_fin<now()?"Final":"Trimestral"}}</b></h5>
                    <h5 class="card-title">Periodo: <b>Del {{$inicio->format('d-m-Y')}} Hasta {{$fin->format('d-m-Y')}}</b></h5>

                    {{--Modificar investigadores--}}
                    <div class="row">
                        <h5 class="card-title ml-3 mr-2">Modificar investigadores:</h5>
                        <a href="#" data-toggle="modal"
                           data-target="#modal-investigadores-{{$protocolo->id_protocolo}}"
                           title="Investigadores" class="btn btn-warning position-relative">
                            <i class="fas fa-users text-light">
                                @if($protocolo->investigadorestudiante->count() == 0 )
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                @endif
                            </i>
                        </a>
                        @php
                            $statusEdit = true;
                        @endphp
                    </div>
                    {{--Sección para modificar alumnos--}}
                    @include("investigacion.protocolos.investigadores")
                </div>
            </div>
            <div class="card mt-5">
                <h4 class="ml-5">Metas</h4>
                <div class="table-responsive">
                    @if($metas_all->isEmpty())
                        <div class="alert alert-info">
                            <span> No hay productos esperados en este periodo </span>
                        </div>
                    @else
                        <!--Validaciones-->
                        @if($errors->has('metas_obtenidas')||$errors->has('metas_obtenidas.*')||$errors->has('observacion_metas')||$errors->has('observacion_metas.*')||$errors->has('doc_metas')||$errors->has('doc_metas.*'))
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->get('metas_obtenidas') as $error)
                                        <li>El arreglo no se envía completo</li>
                                    @endforeach
                                </ul>
                                <ul>
                                    @foreach ($errors->get('metas_obtenidas.*') as $error)
                                        <li>Es necesario colocar la cantidad lograda</li>
                                    @endforeach
                                </ul>
                                <ul>
                                    @foreach ($errors->get('observacion_metas') as $error)
                                        <li>El arreglo no se envia completo</li>
                                    @endforeach
                                </ul>
                                <ul>
                                    @foreach ($errors->get('observacion_metas.*') as $error)
                                        <li>Es necesario colocar la observacion de metas</li>
                                    @endforeach
                                </ul>
                                <ul>
                                    @foreach ($errors->get('doc_metas') as $error)
                                        <li>Asegurate de subir los archivos necesarios</li>
                                    @endforeach
                                </ul>
                                <ul>
                                    @foreach ($errors->get('doc_metas.*') as $error)
                                        <li>Asegurate de subir los archivos en formato pdf</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <table id="tabla-metas" class="table table-striped hover" style="width: 100%"> <!-- 1800px -->
                            <thead>
                            <tr>
                                <th class="text-center align-middle" style="max-width: 4%; min-width: 4%;">#</th>
                                <th class="text-center align-middle" style="max-width: 40%; min-width: 40%;">Metas</th>
                                <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad programada</th>
                                <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad lograda</th>
                                <th class="text-center align-middle" style="max-width: 10%; min-width: 10%;">Observación</th>
                                <th class="text-center align-middle" style="max-width: 12%; min-width: 12%;">Documento de comprobación</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($metas_all as $meta)
                                    <tr>
                                        <input type="hidden" name="id_meta[]" value="{{$meta->id_protprod}}">
                                        <td class="text-center">{{$loop->iteration}}</td>
                                        <td class="text-center">{{$meta->descripcion_pe}}</td>  <!-- No hay metas programadas-->
                                        <td class="text-center">1</td>
                                        <td class="text-center">
                                            <input type="number" class="form-control text-center" name="metas_obtenidas[{{$meta->id_protprod}}]" id="metas_obtenidas" value="{{old('metas_obtenidas.'.$meta->id_protprod)}}">
                                        </td>
                                        <td class="text-center">
                                            {{--<textarea class="form-control" name="observacion_metas[{{$meta->id_protprod}}]" id="observacion_metas" rows="3"> {{old("observacion_metas.".$meta->id_protprod)}} </textarea>--}}
                                            <a href="#" data-toggle="modal" data-target="#modal-observacion_metas{{$loop->index}}"
                                               title="Realizar observación" class="btn btn-success mx-1"><i class="material-icons"><i
                                               class="fas fa-edit"></i></i></a>
                                        </td>
                                        <td class="text-center">
                                            <input class="form-control form-control-sm" name="doc_metas[{{$meta->id_protprod}}]" id="doc_metas" type="file" value="{{old('doc_metas.'.$meta->id_protprod)}}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            <div class="card mt-5">
                <h4 class="ml-5">Actividades</h4>
                <div class="table-responsive">
                    @if($actividades_all->isEmpty())
                        <div class="alert alert-info">
                            <span> No hay actividades en este periodo </span>
                        </div>
                    @else
                        @if($errors->has('act_obtenidas')||$errors->has('act_obtenidas.*')||$errors->has('observacion_act')||$errors->has('observacion_act.*')||$errors->has('doc_act')||$errors->has('doc_act.*'))
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->get('act_obtenidas') as $error)
                                        <li>El arreglo no se envía completo</li>
                                    @endforeach
                                </ul>
                                <ul>
                                    @foreach ($errors->get('act_obtenidas.*') as $error)
                                        <li>Es necesario colocar la cantidad lograda</li>
                                    @endforeach
                                </ul>
                                <ul>
                                    @foreach ($errors->get('observacion_act') as $error)
                                        <li>El arreglo no se envia completo</li>
                                    @endforeach
                                </ul>
                                <ul>
                                    @foreach ($errors->get('observacion_act.*') as $error)
                                        <li>Es necesario colocar la observacion de actividades</li>
                                    @endforeach
                                </ul>
                                <ul>
                                    @foreach ($errors->get('doc_act') as $error)
                                        <li>Asegurate de subir los archivos necesarios</li>
                                    @endforeach
                                </ul>
                                <ul>
                                    @foreach ($errors->get('doc_act.*') as $error)
                                        <li>Asegurate de subir los archivos en formato pdf</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <table id="tabla-actividades" class="table table-striped hover" style="width: 100%">
                            <thead>
                            <tr>
                                <th class="text-center align-middle" style="max-width: 4%; min-width: 4%;">#</th>
                                <th class="text-center align-middle" style="max-width: 40%; min-width: 40%;">Actividades programadas</th>
                                <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad programada</th>
                                <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad lograda</th>
                                <th class="text-center align-middle" style="max-width: 15%; min-width: 15%;">Comprobatorio</th>
                                <th class="text-center align-middle" style="max-width: 19%; min-width: 19%;">Observación</th>
                                <th class="text-center align-middle" style="max-width: 12%; min-width: 12%;">Documento de comprobación</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach ($actividades_all as $actividad)
                                    <tr>
                                        <input type="hidden" name="id_actividad[]" value="{{$actividad->id_actividad}}">
                                        <td class="text-center">{{$loop->iteration}}</td>
                                        <td class="text-center">{{$actividad->descripcion}}</td>
                                        <td class="text-center">1</td>
                                        <td><input type="number" class="form-control text-center" name="act_obtenidas[{{$actividad->id_actividad}}]" id="act_obtenidas" value="{{old('act_obtenidas.'.$actividad->id_actividad)}}">
                                        </td>
                                        <td class="text-center">{{$actividad->etiqueta}}</td>
                                        <td class="text-center">
                                            {{--<textarea class="form-control" name="observacion_act[{{$actividad->id_actividad}}]" id="observacion_act" rows="3"> {{old("observacion_act.".$actividad->id_actividad)}} </textarea>--}}
                                            <a href="#" data-toggle="modal" data-target="#modal-observacion_act{{$loop->index}}"
                                               title="Realizar observación" class="btn btn-success mx-1"><i class="material-icons"><i
                                                        class="fas fa-edit"></i></i></a>
                                        </td>
                                        <td class="text-center">
                                            <input type="file" class="form-control form-control-sm" name="doc_act[{{$actividad->id_actividad}}]" id="doc_act" value="{{old('doc_act.'.$actividad->id_actividad)}}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
            <div class="card mt-5">
                <h4 class="ml-5">Observaciones</h4>
                @if($errors->has('observacion_gnral'))
                    <div class="alert alert-danger">
                        @error('observacion_gnral')
                        <ul>
                            <li>Es necesario colocar una observacion general del informe</li>
                        </ul>
                        @enderror
                    </div>
                @endif
                <textarea class="form-control" rows="4" cols="12" name="observacion_gnral" id="observacion_gnral">{{old('observacion_gnral')}}</textarea>
            </div>

            <div class="row mt-5">
                <div class="d-grid gap-2 mx-auto">
                    <a href="{{ url("investigacion-g-protocolo") }}" class="btn btn-danger btn-lg" type="button">Cancelar</a>
                </div>
                <div class="d-grid gap-2 mx-auto">
                    <button class="btn btn-primary btn-lg" type="button" id="crear_informe">Enviar</button>
                </div>
            </div>

            {{--Modal metas--}}
            @foreach($metas_all as $index => $meta)
                <div class="modal fade" id="modal-observacion_metas{{$loop->index}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="row col-4">
                                    <h5 class="modal-title" id="exampleModalLongTitle">Añadir observación</h5>
                                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                            <div class="modal-body">
                                <textarea class="form-control" name="observacion_metas[{{$meta->id_protprod}}]" id="observacion_metas" rows="14"> {{old("observacion_metas.".$meta->id_protprod)}} </textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-facebook" data-dismiss="modal">Cargar</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{--Modal actividades--}}
            @foreach($actividades_all as $index => $actividad)
                <div class="modal fade" id="modal-observacion_act{{$loop->index}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="row col-4">
                                    <h5 class="modal-title" id="exampleModalLongTitle">Añadir observación</h5>
                                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                            <div class="modal-body">
                                <textarea class="form-control" name="observacion_act[{{$actividad->id_actividad}}]" id="observacion_act" rows="14"> {{old("observacion_act.".$actividad->id_actividad)}} </textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-facebook" data-dismiss="modal">Cargar</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        </form>
    {{--
        Ver informe. <div>
            <a href="{{ url("investigacion-jd-informe") }}" class="btn btn-danger btn-lg" type="button" title="ShowInforme">ver informe</a>
        </div>
        </div>--}}

    @push("scripts")
        <script type="text/javascript">
            $(document).ready(function(){
                // alert("ok")
                $("a[data-dismiss-modal=modal-investigador-create-{{$protocolo->id_protocolo}}").click(function(){
                    $("#modal-investigador-create-{{$protocolo->id_protocolo}}").modal("hide")
                })

                $("#institucion{{$protocolo->id_protocolo}}").change(function(){
                    var value=$(this).val()
                    //  alert(value)
                    if(value==0)
                        $("#contentInstitucion{{$protocolo->id_protocolo}}").show();
                    else
                        $("#contentInstitucion{{$protocolo->id_protocolo}}").hide();
                });
            })

            console.log(datasrcAlumno);

            const input_alumno{{$protocolo->id_protocolo}} = new Autocomplete(document.getElementById('inputIdAlumno{{$protocolo->id_protocolo}}'), {
                onSelectItem: ({label, value}) => {
                    $('.id_investigador').val(value);
                    //console.log("user selected:", label, value);
                },
                data: datasrcAlumno,
                //showValue: true,
            });

            console.log(datasrcDocente);

            const input_docente{{$protocolo->id_protocolo}} = new Autocomplete(document.getElementById('inputIdDocente{{$protocolo->id_protocolo}}'), {
                onSelectItem: ({label, value}) => {
                    $('.id_investigador').val(value);
                    //console.log("user selected:", label, value);
                },
                data: datasrcDocente,
                //showValue: true,
            });
            {{--
                </script>

                 <script type="text/javascript">
                      var datasrc = [
                              @foreach($usuarios_docentes as $docente)
                          {label: '{{$docente->informacionPersonal->nombre}}', value: '{{$docente->id}}'},
                          @endforeach
                      ]
                      console.log(datasrc);

                      const ac_inv{{$protocolo->id_investigador}} = new Autocomplete(document.getElementById('autocomplete-inv{{$protocolo->id_investigador}}'), {
                          data: datasrc
                      });
                      const ac = new Autocomplete(document.getElementById('autocomplete_one'), {
                          data: datasrc
                      });
                      function myFunction() {
                          document.getElementById("myForm").reset();
                      }
                      --}}
        </script>
    @endpush
    @push("scripts")
        <script>
            $('#crear_informe').click(function (){

                Swal.fire({
                    title: '¿Estás seguro?',
                    text: '¿Deseas registrar los datos del informe? Una vez hecho no se podrán realizar cambios',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, registrar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Si el usuario confirma, envía el formulario
                        document.getElementById('informe_create').submit();
                    }
                });
            })
        </script>
    @endpush
@endsection
