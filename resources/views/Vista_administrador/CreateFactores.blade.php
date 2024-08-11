@extends('layouts.template')

@section("libros")
    active
@endsection
@section("content")
<div class="w3-container" id="myModal" role="dialog">
    <div class="w3-card-4">
        <header class="w3-container" style="background-color: #1a386a">
            <div style="display: flex;justify-content: space-between; align-items: center">
                <h1 style="color: white;font-size: 1.75rem;">Nuevo Factor</h1>
            </div>
        </header>
        <!-- Modal content-->
        <form method="POST" action="{{ route('factores.store') }}" role="form" enctype="multipart/form-data">
            <div class="w3-container">
                <div class="card-body" style="justify-content: center">
                    <section class="content container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                @includeif('partials.errors')
                                @csrf
                                <div class="w3-container"style="justify-content: center">
                                    <div class="card-body" style="justify-content: center">
                                        <div class="form-group;"style="width: 300px">
                                            <label for="desc_factor">Factor</label>
                                            {!! Form::text('desc_factor', null, ['class' => 'form-control']) !!}
                                        </div>
                                        <div class="form-group" style="width: 300px">
                                            <label for="">Ejes</label>
                                            {!! Form::select('ejes', $ejes,[], ['class' => 'form-control',"placeholder"=>"seleccione un valor"]) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" id="closeModalButton">Cerrar</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    document.getElementById('closeModalButton').addEventListener('click', function() {
        $('#exampleModal').modal('hide'); // Cierra el modal
        window.location.href = "{{ route('factores.index') }}"; // Redirige a la vista de factores
    });
</script>
@endsection


