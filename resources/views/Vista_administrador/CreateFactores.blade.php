@if(session("factor"))

@endif
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <form method="POST" action="{{ route('factores.store') }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header bg-navy">
                    <h4 class="modal-title text-white">Agregar Factor</h4>
                </div>
                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                @includeif('partials.errors')
                                @csrf
                                <div class="card">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="desc_factor">Factor</label>
                                            {!! Form::text('desc_factor', null, ['class' => 'form-control']) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </form>
    </div>
</div>
<style>
/* Estilos para el card */
.card {
border-radius: 10px;
box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
padding: 20px;
}

.modal-content {
    border-radius: 10px;
}

.modal-body td {
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 8px;
    font-weight: bold;
    font-style: italic;
}
.modal-header
{
    text-align: center;
}
</style>

