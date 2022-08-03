<div class="modal fade" id="modal-investigador" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->        
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle">Agregar nuevo investigador</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>

            <div class="modal-body p-5">
                <div id="accordion">
                    <div class="col-md-12 mb-4 btn-group btn-group-toggle" data-toggle="buttons">
                        <label class="btn btn-outline-primary active">
                            <input type="radio" autocomplete="off" data-toggle="collapse" data-target="#collapseDocente" aria-expanded="true" aria-controls="collapseDocente"> Docente
                        </label>
                        <label class="btn btn-outline-primary">
                            <input type="radio" autocomplete="off" data-toggle="collapse" data-target="#collapseAlumno" aria-expanded="false" aria-controls="collapseAlumno"> Alumno
                        </label>
                        <label class="btn btn-outline-primary">
                            <input type="radio" autocomplete="off" data-toggle="collapse" data-target="#collapseExterno" aria-expanded="false" aria-controls="collapseExterno"> Externo
                        </label>
                    </div>

                    <div id="collapseDocente" class="collapse show col-md-12 mt-2" aria-labelledby="headingDocente" data-parent="#accordion">
                        <form method="POST" action="{{ route('investigacion-g-protocolo.investigadores', $protocolo->id_protocolo) }}"  role="form" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="5" name="id_rol">
                            <input type="hidden" value="{{$protocolo->id_protocolo}}" name="id_protocolo">

                            <label>Docente investigador<small class="text-danger">*</small></label>
                            <select class="form-control" name="id_investigador" aria-label="Default select example" value="{{old('id_investigador') ?? ''}}">
                                <option value="" selected disable>Seleccione un investigador</option>
                                @foreach($usuarios_docentes as $docente)
                                    <option value="{{$docente->id}}">{{$docente->informacionPersonal->nombre ?? 'Sin registro'}}</option>
                                @endforeach
                            </select>
                            @if(old("id_rol")=='5')
                                @error('id_investigador') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                            <div class="mt-2 justify-content-center row">
                                <button type="submit" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </div>
                        </form>
                    </div>
                    
                    <div id="collapseAlumno" class="collapse col-md-12 mt-2" aria-labelledby="headingAlumno" data-parent="#accordion">
                        <form method="POST" action="{{ route('investigacion-g-protocolo.investigadores', $protocolo->id_protocolo) }}"  role="form" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="4" name="id_rol">

                            <label>Alumno investigador<small class="text-danger">*</small></label>
                            <select class="form-control" name="id_investigador" aria-label="Default select example" value="{{old('id_investigador') ?? ''}}">
                                <option value="" selected disable>Seleccione un investigador</option>
                                @foreach($usuarios_alumnos as $alumno)
                                    <option value="{{$alumno->id}}">{{$alumno->informacionPersonal->nombreCompleto ?? 'Sin registro'}}</option>
                                @endforeach
                            </select>
                            @if(old("id_rol")=='4')
                                @error('id_investigador') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                            <div class="mt-2 justify-content-center row">
                                <button type="submit" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </div>
                        </form>
                    </div>
                    
                    <div id="collapseExterno" class="collapse col-md-12 mt-2" aria-labelledby="headingExterno" data-parent="#accordion">
                        <form method="POST" action="{{ route('investigacion-g-investigador-e.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" value="{{$protocolo->id_protocolo}}" name="id_protocolo">
                            <input type="hidden" value="investigador-externo" name="mode">

                            <label>Colaborador <small class="text-danger">*</small></label>
                            <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Nombre">
                            @if(old("mode")=='investigador-externo')
                                @error('nombre') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif

                            <div class="mt-2 justify-content-center row">
                                <button type="submit" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>  
        </div>
    </div>
</div>




