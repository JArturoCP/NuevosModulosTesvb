

    <div class="modal fade" id="modal_prot" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST" action="{{ route('protocolos.store') }}"  role="form" enctype="multipart/form-data">
            <div class="modal-content">

            <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Agregar Protocolo</h4>
                </div>
                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="row">
                            <div class="col-md-13">
                                @includeif('partials.errors')
                                <div class="card card-default">
                                    <div class="card-body">
                                            @csrf
                                            <div class="box box-info padding-1">
                                                <div class="box-body">
                                                    <div class="form-group">
                                                        <label for="titulo">Titulo del Proyecto</label>
                                                        <input type="text" name="titulo" class="form-control{{$errors->has('titulo') ? ' is-invalid' : ''}}" placeholder="Titulo del Proyecto">

                                                        @if ($errors->has('titulo'))
                                                            <span class="text-danger"> {{$errors->first('titulo')}}</span>
                                                        @endif
                                                    </div>

                                                    <div class="form-group">
                                                    <label for="resumen">Resumen</label>
                                                        <textarea  type="text" name="resumen" class="form-control{{$errors->has('resumen') ? ' is-invalid' : ''}}" placeholder="Resumen" rows="3"></textarea>


                                                    @if ($errors->has('resumen'))
                                                        <span class="text-danger"> {{$errors->first('resumen')}}</span>
                                                    @endif
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Linea') }}
                                                                <select class="form-select" name="id_linea" aria-label="Default select example">
                                                                    <option value="" selected disable>Selecciona un valor</option>
                                                                    @foreach($datosLineas as $lineas)
                                                                    <option value="{{$lineas->id_linea}}">{{$lineas->descripcion_l}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>


                                                            <div class="col">
                                                                {{ Form::label('Investigador') }}
                                                                <input type="text" name="id_investigador" class="form-control{{$errors->has('id_investigador') ? ' is-invalid' : ''}}" placeholder="id_investigador">

                                                                {!! $errors->first('Fecha Final', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="form-row mt-3">
                                                                <div class="col">

                                                                    {{ Form::label('Investigador') }}
                                                                    <select name="id_investigador" class="form-control{{$errors->has('id_investigador') ? ' is-invalid' : ''}}" placeholder="id_investigador"  readonly>
                                                                        <option value="{{$protocolo->id_investigador}}" >{{$protocolo->name}}</option>
                                                                    </select>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Fecha de Inicio') }}
                                                                <input type="date" min="2022-09-01" max="2023-02-28" name="f_inicio" class="form-control{{$errors->has('f_inicio') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">
                                                                @if($errors->has('f_inicio')) {{--creacion de un span en caso de existir error--}}
                                                                <span class="text-danger">{{ $errors->first('f_inicio') }}</span>
                                                                @endif
                                                            </div>
                                                            <div class="col">
                                                                {{ Form::label('Fecha Final') }}
                                                                <input type="date" min="2022-09-01" max="2023-02-28" name="f_fin" class="form-control{{$errors->has('f_fin') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">
                                                                @if($errors->has('f_fin')) {{--creacion de un span en caso de existir error--}}
                                                                <span class="text-danger">{{ $errors->first('f_fin') }}</span>
                                                                @endif

                                                            </div>
                                                        </div>

                                                    <div class="form-group">

                                                         <div class="col">

                                                            {{ Form::label('Archivo PDF') }}

                                                            <input type="file" name="archivo_pdf"  class="form-control{{$errors->has('archivo_pdf') ? ' is-invalid' : ''}}" placeholder="archivo_pdf">

                                                            {!! $errors->first('Archivo PDF', '<div class="invalid-feedback">:message</p>') !!}
                                                         </div>
                                                    </div>

                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>




