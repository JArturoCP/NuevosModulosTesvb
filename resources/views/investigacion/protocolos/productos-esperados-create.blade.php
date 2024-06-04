<div class="modal fade" id="modal-productos-esperados-create-{{$protocolo->id_protocolo}}" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle">Agregar Nuevo Producto Esperado</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body p-5">
                <form method="POST" action="{{ route('investigacion-g-protprod.store') }}"  role="form" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="producto-esperado-create" name="mode">
                    <input type="hidden" value="{{$protocolo->id_protocolo}}" name="id_protocolo">

                    <p class="text-primary">Fecha de Inicio: {{date("j-m-Y",strtotime($protocolo->f_inicio))}}</p>
                    <p class="text-primary">Fecha de Termino: {{date("j-m-Y",strtotime($protocolo->f_fin))}}</p>
                    <label>Producto Esperado<small class="text-danger">*</small></label>
                    <select class="form-control" name="id_productose" id="id_productoe{{$protocolo->id_protocolo}}" aria-label="Default select example" value="{{old('id_protprod') ?? ''}}">
                        <option value="" selected disabled>Seleccione un Producto</option>
                        @foreach($productos_esperados as $producto)
                            <option value="{{$producto->id_productose}}" {{old('id_productose') == $producto->id_productose? "selected":""}}>{{$producto->descripcion_pe}}</option>
                        @endforeach
                        <option value="0">Solicitar aprobación para nuevo producto</option>
                    </select>

                    @if($errors->has('id_productose'))
                        <span class="text-danger">Seleccione un producto esperado</span>
                    @endif


                    <div id="contentActividad{{$protocolo->id_protocolo}}"  style="display: none">
                        <div class="mb-3">
                            <label for="newProducto{{$protocolo->id_protocolo}}" class="form-label">Nuevo producto</label>
                            <input type="text" name="newProducto" class="form-control" id="newProducto{{$protocolo->id_protocolo}}" placeholder="Nombre del producto propuesto">
                        </div>
                    </div>

                    <div class="input-group date datepicker" id="datepicker">
                        @if(old("mode")=='producto-esperado-create')
                            @error('fecha') <span class="text-danger">{{ $message }}</span> @enderror
                        @endif
                        <label class="mt-1" for="date">Fecha de Entrega<small class="text-danger">*</small> </label>
                        <input type="text"  name="fecha" class="form-control" placeholder="YYYY/MM/DD" value="{{old('fecha') ?? ''}}">

                        <span class="input-group-append">
                    <span class="input-group-text bg-light d-block">
                        <i class="fa fa-calendar"></i>
                    </span>
                    </span>
                    </div>

                    @if($errors->has('monto_solicitado'))
                        <span class="text-danger">Ingresa el monto y que sea numérico (en caso de no requerir monto, colocar 0)</span>
                    @endif

                    <div class="col-12 mt-1">
                        <label for="monto_solicitado">Monto Solicitado <small class="text-danger">*</small> </label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">$</span>
                            </div>
                            <input type="number" id ='monto_solicitado' name="monto_solicitado" class="form-control" value="{{ old('monto_solicitado') }}">
                            <div class="input-group-append">
                                <span class="input-group-text">.00</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 justify-content-center row">
                        <button type="submit" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push("scripts")

    <script type="text/javascript">

        $(document).ready(function(){
            $("#id_productoe{{$protocolo->id_protocolo}}").change(function(){
                var value=$(this).val()
                //  alert(value)
                if(value==0)
                    $("#contentActividad{{$protocolo->id_protocolo}}").show();
                else
                    $("#contentActividad{{$protocolo->id_protocolo}}").hide();

            });
        });
    </script>
@endpush




