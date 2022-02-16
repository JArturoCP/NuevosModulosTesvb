@extends('layouts.template')

@section('template_title')
    Valores
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Valores') }}
                                </span>
                        </div>
                    </div>
                    
                    <!-- Cuerpo -->
                    <div class="card-body">
                         
                         <!-- formulario -->
                             <form>
     
                                 <!-- Descripcion varchar -->
                                 <div class="mb-3">
                                     <label for="formGroupExampleInput" class="form-label">Descripcion</label>
                                     <input type="text" class="form-control" id="formGroupExampleInput" placeholder="Describe los valores">
                                 </div>
     
     
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection