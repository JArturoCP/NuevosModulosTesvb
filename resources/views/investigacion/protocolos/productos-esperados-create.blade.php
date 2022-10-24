<div class="modal fade" id="modal-productos-esperados-create-{{$protocolo->id_protocolo}}" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle">Agregar nuevo producto esperado</h5>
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

                    <p class="text-primary">Fecha de inicio: {{date("j-m-Y",strtotime($protocolo->f_inicio))}}</p>
                    <p class="text-primary">Fecha de termino: {{date("j-m-Y",strtotime($protocolo->f_fin))}}</p>
                    <label>Producto esperado<small class="text-danger">*</small></label>
                    <select class="form-control" name="id_productoe" aria-label="Default select example" value="{{old('id_protprod') ?? ''}}">
                        <option value="" selected disable>Seleccione un producto</option>
                        @foreach($productos_esperados as $producto)
                            <option value="{{$producto->id_productose}}"{{old('id_protprod') == $producto->id_protprod? "selected":""}}>{{$producto->descripcion_pe}}</option>
                        @endforeach

                    </select>
                    @if(old("mode")=='productos-esperados-create')
                        @error('id_protprod') <span class="text-danger">{{ $message }}a</span> @enderror
                    @endif

                    <label class="mt-1" for="date">Fecha de entrega<small class="text-danger">*</small> </label>
                    <input type="date" name="fecha" class="form-control" placeholder="YYYY/MM/DD" value="{{old('fecha') ?? ''}}">
                    @if(old("mode")=='producto-esperado-create')
                        @error('fecha') <span class="text-danger">{{ $message }}</span> @enderror
                    @endif
                    <div class="mt-4 justify-content-center row">
                        <button type="submit" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




