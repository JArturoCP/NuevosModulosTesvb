

    <div class="modal fade" id="modal_prot" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-general-protocolo.store') }}"  role="form" enctype="multipart/form-data">
            <div class="modal-content">
            <div class="modal-header">
                     <h5 class="modal-title" id="exampleModalLongTitle">Agregar nuevo protocolo</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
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
                                                        <label for="titulo">Título del Proyecto</label>
                                                        <input type="text" name="titulo" class="form-control{{$errors->has('titulo') ? ' is-invalid' : ''}}" placeholder="Título del proyecto*">

                                                        @if ($errors->has('titulo'))
                                                            <span class="text-danger"> {{$errors->first('titulo')}}</span>
                                                        @endif
                                                    </div>

                                                    <div class="form-group">
                                                    <label for="resumen">Resumen</label>
                                                        <textarea  type="text" name="resumen" class="form-control{{$errors->has('resumen') ? ' is-invalid' : ''}}" placeholder="Resumen*" rows="3"></textarea>


                                                    @if ($errors->has('resumen'))
                                                        <span class="text-danger"> {{$errors->first('resumen')}}</span>
                                                    @endif
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Linea') }}
                                                                <select class="form-select" name="id_linea" aria-label="Default select example">
                                                                    <option value="" selected disable>Selecciona una línea</option>
                                                                    @foreach($datosLineas as $lineas)
                                                                    <option value="{{$lineas->id_linea}}">{{$lineas->descripcion_l}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>


                                                            <div class="col">
                                                                {{ Form::label('Investigador') }}
                                                                <select class="form-select" name="id_investigador" aria-label="Default select example">
                                                                    <option value="" selected disable>Seleccionar investigador</option>
                                                                    @foreach($datosLineas as $linea)
                                                                    <option value="{{$linea->id_investigador}}">{{$linea->investigador}}</option>
                                                                    @endforeach
                                                                </select>
                                                                {{-- <input type="text" name="id_investigador" class="form-control{{$errors->has('id_investigador') ? ' is-invalid' : ''}}" placeholder="id_investigador*">

                                                                {!! $errors->first('Fecha Final', '<div class="invalid-feedback">:message</p>') !!} --}}
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="form-row mt-3">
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
                                                                {{ Form::label('Fecha Final') }}loguear 
                                                                <input type="date" min="2022-09-01" max="2023-02-28" name="f_final" class="form-control{{$errors->has('f_final') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">
                                                                @if($errors->has('f_fin')) {{--creacion de un span en caso de existir error--}}
                                                                <span class="text-danger">{{ $errors->first('f_fin') }}</span>
                                                                @endif

                                                            </div>
                                                        </div>
                                                        

                                                    <div class="form-group">

                                                         <div class="col">

                                                            {{ Form::label('Archivo PDF') }}

                                                            <input type="file" name="archivo_pdf"  class="form-control{{$errors->has('archivo_pdf') ? ' is-invalid' : ''}}" placeholder="archivo_pdf*">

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
                    <button type="submit" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>




