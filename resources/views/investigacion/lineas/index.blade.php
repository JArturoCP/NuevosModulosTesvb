@extends('layouts.template')

@section('template_title')
    Roles
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Roles') }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body">

                        <form>
                            <div class="form-row mt-3">

                            </div>

                            <div class="form-row mt-3">
                                <div class="col">
                                    <label for="descripcion_l">Descripcion</label>
                                    <textarea id="descripcion_l" name="descripcion_l" class="form-control">
                                        </textarea>

                                </div>
                                <div class="col">
                                    <label for="id_carrera">Carrera</label>
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle" type="button" id="id_carrera" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Elige la carrera
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenu2">
                                            <button class="dropdown-item" type="button">Action</button>
                                            <button class="dropdown-item" type="button">Another action</button>
                                            <button class="dropdown-item" type="button">Something else here</button>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
