<div class="col-md-4 mb-5 ">
    <div class="card card-user border-bottom-primary">
        <div class="card-body" title="{{$protocolo->titulo}}">
            <div class="row no-gutters align-items-center mt-2">
                <div class="col mr-2">
                    <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                    <div class="text-md text-primary mb-1">Clave Registro:
                        <span
                            class="text-md mb-0 mr-3 text-secondary">{{$protocolo->clave_registro}}</span>
                    </div>
                    <div class="text-md text-primary mb-1">Línea:
                        <span
                            class="text-md mb-0 mr-3 text-secondary">{{$protocolo->linea->descripcion_l}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Fecha Inicio:
                        <span
                            class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Fecha Término:
                        <span
                            class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_fin))}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Resumen:
                        <span
                            class="text-md mb-0 mr-3  text-secondary">{{$protocolo->resumen}}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            {{--botones


            --}}

        </div>
    </div>
</div>
