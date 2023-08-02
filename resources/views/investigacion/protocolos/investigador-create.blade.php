<div class="modal fade" id="modal-investigador-create-{{$protocolo->id_protocolo}}" role="dialog" >
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle" >Agregar Nuevo Investigador</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>

            <div class="modal-body p-5">
                <div id="accordion{{$protocolo->id_protocolo}}">
                    <div class="col-md-12 mb-4 btn-group btn-group-toggle" data-toggle="buttons">
                        <label class="btn btn-outline-primary active">
                            <input type="radio" autocomplete="off" data-toggle="collapse" data-target="#collapseDocente{{$protocolo->id_protocolo}}" aria-expanded="true" aria-controls="collapseDocente{{$protocolo->id_protocolo}}"> Docente
                        </label>
                        <label class="btn btn-outline-primary">
                            <input type="radio" autocomplete="off" data-toggle="collapse" data-target="#collapseAlumno{{$protocolo->id_protocolo}}" aria-expanded="false" aria-controls="collapseAlumno{{$protocolo->id_protocolo}}"> Alumno
                        </label>
                        <label class="btn btn-outline-primary">
                            <input type="radio" autocomplete="off" data-toggle="collapse" data-target="#collapseExterno{{$protocolo->id_protocolo}}" aria-expanded="false" aria-controls="collapseExterno{{$protocolo->id_protocolo}}"> Vinculación
                        </label>
                    </div>
                    {{--Docentes--}}
                    <div id="collapseDocente{{$protocolo->id_protocolo}}" class="collapse  col-md-12 mt-2" aria-labelledby="headingDocente" data-parent="#accordion{{$protocolo->id_protocolo}}">
                        <form method="POST" action="{{ route('investigacion-g-protocolo.investigadores', $protocolo->id_protocolo) }}"  role="form" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="5" name="id_rol">
                            <input type="hidden" class="id_investigador" name="id_investigador">

                            <div class="col-12 mt-1">
                                <label for="id_investigador">Buscar Docente <small class="text-danger">*</small> </label>
                                <input  id="inputIdDocente{{$protocolo->id_protocolo}}"  name="name_investigador" class="form-control" placeholder="Buscar" value="" type="text"></input>
                            </div>
                            @if(old("id_rol")=='5')
                                @error('id_investigador') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                            <div class="mt-2 justify-content-center row">
                                <a href="#" class="btn btn-default" data-dismiss-modal="modal-investigador-create-{{$protocolo->id_protocolo}}"  >Cancelar</a>

                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </div>
                        </form>
                    </div>
                    {{--Alumno--}}
                    <div id="collapseAlumno{{$protocolo->id_protocolo}}" class="collapse col-md-12 mt-2" aria-labelledby="headingAlumno" data-parent="#accordion{{$protocolo->id_protocolo}}">
                        <form method="POST" action="{{ route('investigacion-g-protocolo.investigadorestudiante', $protocolo->id_protocolo) }}"  role="form" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="4" name="id_rol">
                            <input type="hidden" class="id_investigador" name="id_usuario">

                            <label>Alumno Investigador<small class="text-danger">*</small></label>

                            @if(old("id_rol")=='4')
                                @error('id_investigador') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                            <div class="col-12 mt-1">
                                <label for="id_investigador">Buscar Alumno <small class="text-danger">*</small> </label>
 {{--
                                <select class="form-control" name="name_investigador" id="inputAlumno {{ $protocolo->id_protocolo }}" data-style="btn-primary">
                                    <option selected  disabled>Seleccione Alumno</option>
                                    @foreach($protocolos as $protocolo)
                                        <option value="{{$protocolo->id_protoolo}}"> {{$protocolo->id_protocolo ??'Sin datos'}} </option>
                                    @endforeach
                                </select>
--}}
                                <input  id="inputIdAlumno{{$protocolo->id_protocolo}}" name="name_investigador" class="form-control" placeholder="Buscar" type="text"></input>

                            </div>
                            <div class="mt-2 justify-content-center row">
                                <a href="#" class="btn btn-default" data-dismiss-modal="modal-investigador-create-{{$protocolo->id_protocolo}}">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </div>
                        </form>
                    </div>
                    {{--Externo--}}
                    <div id="collapseExterno{{$protocolo->id_protocolo}}" class="collapse col-md-12 mt-2" aria-labelledby="headingExterno" data-parent="#accordion{{$protocolo->id_protocolo}}">
                        <form method="POST" action="{{ route('investigacion-g-investigador-e.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="institucion" class="form-label">Institución</label>
                                <select name="institucion" class="form-control" id="institucion{{$protocolo->id_protocolo}}" >
                                    <option value="" selected disabled>Selecciona una opción</option>
                                    @foreach($instituciones as $institucion)
                                        <option value="{{$institucion->id_proyectov}}">{{$institucion->desc_institucion}}</option>
                                    @endforeach
                                        <option value="0">Solicitar Convenio</option>
                                </select>
                            </div>

                            <div id="contentInstitucion{{$protocolo->id_protocolo}}"  style="display: none">
                                <div class="mb-3">
                                    <label for="newInstitucion" class="form-label">Institución</label>
                                    <input type="text" name="newInstitucion" class="form-control" id="newInstitucion{{$protocolo->id_protocolo}}" placeholder="Nombre de la institución">
                                </div>
                                <div class="mb-3">
                                    <label for="terminosConvenio" class="form-label">Términos del convenio</label>
                                    <textarea class="form-control" name="terminosConvenio" id="terminosConvenio{{$protocolo->id_protocolo}}" rows="3"></textarea>
                                </div>
                            </div>

                            <input type="hidden" value="{{$protocolo->id_protocolo}}" name="id_protocolo">
                            <input type="hidden" value="investigador-externo" name="mode">

                            <label>Colaborador <small class="text-danger">*</small></label>
                            <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Nombre">
                            @if(old("mode")=='investigador-externo')
                                @error('nombre') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif

                            <div class="mt-2 justify-content-center row">
                                <a href="#" class="btn btn-default"  data-dismiss-modal="modal-investigador-create-{{$protocolo->id_protocolo}}">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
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


        var datasrcAlumno = [
                @foreach($usuarios_alumnos as $alumno)
            {label: '{{$alumno->informacionPersonal->nombreCompleto ?? 'Sin registro'}}', value: {{$alumno->id}}},
            @endforeach
        ];

        //console.log(datasrcAlumno);

        const input_alumno{{$protocolo->id_protocolo}} = new Autocomplete(document.getElementById('inputIdAlumno{{$protocolo->id_protocolo}}'), {
            onSelectItem: ({label, value}) => {
                $('.id_investigador').val(value);
                //console.log("user selected:", label, value);
            },
            data: datasrcAlumno,
            //showValue: true,

        });

        var datasrcDocente = [
                @foreach($usuarios_docentes as $docente)
            {label: '{{$docente->user->informacionPersonal->nombre ?? 'Sin registro'}}', value: {{$docente->id_investigador}}},
            @endforeach
        ];
        //console.log(datasrcDocente);

        const input_docente{{$protocolo->id_protocolo}} = new Autocomplete(document.getElementById('inputIdDocente{{$protocolo->id_protocolo}}'), {
            onSelectItem: ({label, value}) => {
                $('.id_investigador').val(value);
                //console.log("user selected:", label, value);
            },
            data: datasrcDocente,
            //showValue: true,

        });

    </script>

    {{--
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
      </script>--}}
@endpush



